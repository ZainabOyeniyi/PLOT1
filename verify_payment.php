<?php
include 'includes/db.php';
require 'includes/email_handler.php';

// error display for debugging (remove in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);


// Load environment variables using parse_ini_file
$env_file = __DIR__ . '/.env';
$env_vars = file_exists($env_file) ? parse_ini_file($env_file) : [];

$paystack_secret_key = $env_vars['PAYSTACK_SECRET_KEY'] ?? null;
$paystack_url = "https://api.paystack.co/transaction/verify/";

// Function to handle redirects and errors
function handleVerificationError($message, $log_message)
{
    error_log("Paystack verification error: $log_message");
    // Redirect the user back to the booking page with a friendly error message
    header('Location: bookings.php?error=' . urlencode($message));
    exit;
}

if (!$paystack_secret_key) {
    handleVerificationError('Payment verification configuration is missing. Contact support.', 'Paystack secret key is missing.');
}


$reference = $_GET['reference'] ?? null;

if (empty($reference)) {
    handleVerificationError('Missing payment reference. Cannot verify transaction.', 'No reference provided in URL.');
}

// Fetch booking data based on the reference
try {
    $stmt = $conn->prepare("
        SELECT * FROM bookings 
        WHERE reference = :reference 
    ");
    $stmt->bindValue(':reference', $reference, PDO::PARAM_STR);
    $stmt->execute();
    $booking_data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$booking_data) {
        handleVerificationError('Booking not found for this transaction reference.', 'Booking not found for reference: ' . $reference);
    }

} catch (PDOException $e) {
    handleVerificationError('Database error during booking lookup.', 'DB lookup error: ' . $e->getMessage());
}

$booking_id = $booking_data['id'];
$expected_amount_naira = (float) $booking_data['total_amount'];

// Check if the booking has already been confirmed
if ($booking_data['status'] === 'confirmed') {
    // Redirect to success page, no need to resend email unless you want to
    header('Location: success.php?booking_id=' . $booking_id . '&message=' . urlencode('Booking already confirmed.'));
    exit;
}

// --- 3. VERIFY TRANSACTION WITH PAYSTACK API ---

$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => $paystack_url . rawurlencode($reference),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Bearer $paystack_secret_key",
        "Cache-Control: no-cache"
    ],
]);

$response = curl_exec($ch);
$http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if ($response === false) {
    curl_close($ch);
    handleVerificationError('Network error during payment verification. Please contact support.', 'cURL error: ' . curl_error($ch));
}

curl_close($ch);
$result = json_decode($response, true);

error_log("Paystack API response for $reference (Status $http_status): " . print_r($result, true));


// --- 4. VALIDATE PAYSTACK RESPONSE ---

if ($http_status !== 200 || !isset($result['status']) || $result['status'] !== true) {
    handleVerificationError('Payment verification failed. Please try again or contact support.', 'Paystack API failure. Response status: ' . $http_status);
}

$paystack_data = $result['data'];
$payment_status = $paystack_data['status'];
$paid_amount_kobo = (int) $paystack_data['amount'];
$paid_amount_naira = $paid_amount_kobo / 100;
$currency = $paystack_data['currency'];
$gateway_response = $paystack_data['gateway_response'];


// Check for successful status
if ($payment_status !== 'success') {
    handleVerificationError('Payment was not successful. Gateway response: ' . $gateway_response, 'Paystack status not success: ' . $payment_status);
}

// Check currency
if ($currency !== 'NGN') {
    handleVerificationError('Invalid payment currency received.', 'Currency mismatch: ' . $currency);
}

// Check amount paid (CRITICAL SECURITY CHECK)
if ($paid_amount_naira < $expected_amount_naira) {
    handleVerificationError('Amount paid is less than the required amount. Please contact support.', 'Amount mismatch: Paid ' . $paid_amount_naira . ' vs Expected ' . $expected_amount_naira);
}


// --- 5. UPDATE BOOKING STATUS (Success) ---

try {
    $stmt = $conn->prepare("
        UPDATE bookings 
        SET status = 'confirmed', 
            transaction_id = :transaction_id,
            payment_date = NOW()
        WHERE id = :booking_id AND status = 'pending'
    ");
    $stmt->bindValue(':transaction_id', $paystack_data['id'], PDO::PARAM_INT);
    $stmt->bindValue(':booking_id', $booking_id, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() === 0) {
        error_log("WARNING: Confirmed booking ID $booking_id already updated or not found as pending.");
    }

    // --- 6. SEND EMAIL AND REDIRECT TO SUCCESS PAGE ---

    // Fetch the updated data (important for the success page to show the confirmed status)
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE id = :booking_id");
    $stmt->bindValue(':booking_id', $booking_id, PDO::PARAM_INT);
    $stmt->execute();
    $updated_booking_data = $stmt->fetch(PDO::FETCH_ASSOC);

    // CRITICAL: Call the email function here!
    if ($updated_booking_data) {
        sendConfirmationEmail($updated_booking_data);
    }

    header('Location: success.php?booking_id=' . $booking_id);
    exit;

} catch (PDOException $e) {
    // Log the error but redirect to a generic success page since payment was made
    error_log("FATAL DB ERROR: Could not update booking status for ID $booking_id after successful Paystack verification: " . $e->getMessage());

    // Redirect to success page anyway, but flag for manual review
    header('Location: success.php?booking_id=' . $booking_id . '&warning=' . urlencode('Payment confirmed, but there was an issue updating your status. Please contact support with your Booking ID for confirmation.'));
    exit;
}