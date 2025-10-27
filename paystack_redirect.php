<?php
include 'includes/db.php';

// Enable error display for debugging (remove in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Function to handle redirects and errors
function handleFatalError($message, $log_message)
{
    error_log("Paystack redirect error: $log_message");
    header('Location: bookings.php?error=' . urlencode($message));
    exit;
}

// 1. Get Booking ID from URL
$booking_id = $_GET['booking_id'] ?? null;

if (empty($booking_id) || !is_numeric($booking_id)) {
    handleFatalError('Invalid booking identifier. Please start a new booking.', 'Missing or invalid booking_id in URL.');
}

// Load environment variables using parse_ini_file
$env_file = __DIR__ . '/.env';
$env_vars = file_exists($env_file) ? parse_ini_file($env_file) : [];

$paystack_public_key = $env_vars['PAYSTACK_PUBLIC_KEY'] ?? null;

if (!$paystack_public_key) {
    handleFatalError('Payment configuration error. Please contact support.', 'Paystack public key is missing.');
}

// 2. Fetch Booking Data from Database
try {
    $stmt = $conn->prepare("
        SELECT * FROM bookings 
        WHERE id = :booking_id AND status = 'pending'
    ");
    $stmt->bindValue(':booking_id', $booking_id, PDO::PARAM_INT);
    $stmt->execute();
    $booking_data_db = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$booking_data_db) {
        handleFatalError('This booking is not available for payment or has already been processed.', 'Booking ID not found or status is not pending: ' . $booking_id);
    }

} catch (PDOException $e) {
    handleFatalError('Failed to retrieve booking details.', 'Database error on fetch: ' . $e->getMessage());
}

// 3. Validate and Prepare Payment Variables
$amount_naira = (float) $booking_data_db['total_amount'];
$amount_kobo = $amount_naira * 100; // Convert to kobo
$email = $booking_data_db['email'];

if ($amount_naira <= 0 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    handleFatalError('Invalid payment details. Please contact support.', 'Invalid amount or email from DB: ' . $amount_naira . ' / ' . $email);
}

$reference = 'plot1_' . $booking_id . '_' . time();

// 4. Update booking with payment reference (for tracking)
try {
    $stmt = $conn->prepare("UPDATE bookings SET reference = :reference WHERE id = :booking_id");
    $stmt->bindValue(':reference', $reference, PDO::PARAM_STR);
    $stmt->bindValue(':booking_id', $booking_id, PDO::PARAM_INT);
    $stmt->execute();
    error_log("Payment reference updated for booking ID: $booking_id. Reference: $reference");
} catch (PDOException $e) {
    error_log("Failed to update booking with payment reference: " . $e->getMessage());
    // This is not a fatal error, payment can still proceed.
}

// 5. Format booking details for display
// Use full datetime columns (from DB) to be safe
$checkin_dt = new DateTime($booking_data_db['checkin'], new DateTimeZone('Africa/Lagos'));
$checkout_dt = new DateTime($booking_data_db['checkout'], new DateTimeZone('Africa/Lagos'));

$checkin = $checkin_dt->format('M d, Y, g:i A');
$checkout = $checkout_dt->format('M d, Y, g:i A');

// Get total amount for display
$total_amount_display = $booking_data_db['total_amount'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Complete your payment for Plot 1 Suites, Ibadan. Secure payment processing via Paystack.">
    <meta name="keywords" content="Plot 1 Suites payment, hotel payment Ibadan, Paystack payment">
    <title>Payment - Plot 1 Suites</title>
    <script src="https://js.paystack.co/v1/inline.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ... Your CSS styles remain the same ... */
        body {
            background: #f8f9fa;
            font-family: Arial, sans-serif;
        }

        .payment-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            margin: 50px auto;
            max-width: 600px;
        }

        .btn-gold {
            background: linear-gradient(135deg, #d4af37 0%, #f2d06b 100%);
            border: none;
            color: #000;
            font-weight: 600;
            padding: 15px 30px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-gold:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(212, 175, 55, 0.4);
            color: #000;
        }

        .loading-spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #d4af37;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-left: 10px;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .error-message {
            color: #dc3545;
            font-size: 14px;
            margin-top: 8px;
            display: none;
            padding: 10px;
            background: #f8d7da;
            border-radius: 5px;
            border-left: 3px solid #dc3545;
        }

        .booking-details {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .payment-container {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="payment-container">
            <h2 class="text-center mb-4">Confirm Payment</h2>
            <div class="booking-details">
                <h5 class="mb-3"><i class="fas fa-receipt me-2"></i>Booking Details</h5>
                <p><strong>Booking ID:</strong> #<?php echo htmlspecialchars($booking_id); ?></p>
                <p><strong>Room:</strong> <?php echo htmlspecialchars($booking_data_db['room_type']); ?> (Room
                    <?php echo htmlspecialchars($booking_data_db['room_number']); ?>)
                </p>
                <p><strong>Check-in:</strong> <?php echo htmlspecialchars($checkin); ?></p>
                <p><strong>Check-out:</strong> <?php echo htmlspecialchars($checkout); ?></p>
                <p><strong>Duration:</strong> <?php echo htmlspecialchars($booking_data_db['duration']); ?> night(s)</p>
                <p><strong>Total Amount:</strong> ₦<?php echo number_format($total_amount_display, 2); ?></p>
                <p><strong>Payment Method:</strong> Paystack</p>
            </div>
            <div class="d-grid gap-2">
                <button class="btn btn-gold" id="payNowBtn">
                    <i class="fas fa-credit-card me-2"></i>Pay Now
                    <span class="loading-spinner" id="paySpinner"></span>
                </button>
            </div>
            <div class="error-message" id="payment-error"></div>
            <p class="text-muted mt-3 text-center">
                <i class="fas fa-shield-alt me-1"></i>Secure payment via Paystack
            </p>
        </div>
    </div>

    <script>
        const paySpinner = document.getElementById('paySpinner');
        const payNowBtn = document.getElementById('payNowBtn');
        const paymentError = document.getElementById('payment-error');

        function showError(message) {
            paymentError.textContent = message;
            paymentError.style.display = 'block';
            paySpinner.style.display = 'none';
            payNowBtn.disabled = false;
        }

        payNowBtn.addEventListener('click', function () {
            paySpinner.style.display = 'inline-block';
            payNowBtn.disabled = true;

            try {
                const handler = PaystackPop.setup({
                    key: '<?php echo htmlspecialchars($paystack_public_key); ?>',
                    email: '<?php echo htmlspecialchars($email); ?>',
                    amount: <?php echo $amount_kobo; ?>,
                    currency: 'NGN',
                    ref: '<?php echo htmlspecialchars($reference); ?>',
                    callback: function (response) {
                        console.log('Paystack callback:', response);
                        // IMPORTANT: Redirect to verify_payment.php with the payment reference
                        window.location.href = 'verify_payment.php?reference=' + encodeURIComponent(response.reference);
                    },
                    onClose: function () {
                        console.log('Paystack payment window closed.');
                        showError('Payment was cancelled.');
                    }
                });
                handler.openIframe();
            } catch (error) {
                console.error('Paystack initialization error:', error);
                showError('Failed to initialize payment. Please try again.');
            }
        });
    </script>
</body>

</html>