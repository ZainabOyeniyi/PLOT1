<?php
include 'includes/db.php';

$booking_id = $_GET['booking_id'] ?? null;
$warning = $_GET['warning'] ?? null;
$booking_details = null;

if ($booking_id) {
    try {
        $stmt = $conn->prepare("SELECT * FROM bookings WHERE id = :booking_id");
        $stmt->bindValue(':booking_id', $booking_id, PDO::PARAM_INT);
        $stmt->execute();
        $booking_details = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching success page details: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Booking Confirmed</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .btn-gold {
            background: linear-gradient(135deg, #d4af37 0%, #f2d06b 100%);
            border: none;
            color: #000;
            font-weight: 600;
        }

        .btn-gold:hover {
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.4);
        }
    </style>
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow-lg mx-auto" style="max-width: 600px;">
            <div class="card-body p-5 text-center">
                <?php if ($warning): ?>
                    <div class="alert alert-warning mb-4">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Important Warning:</strong> <?php echo htmlspecialchars($warning); ?>
                    </div>
                <?php endif; ?>

                <i class="fas fa-check-circle text-success mb-4" style="font-size: 4rem;"></i>
                <h1 class="card-title text-success">Booking Confirmed!</h1>

                <p class="card-text lead mt-3">
                    Thank you for your payment. Your reservation is **secure**.
                </p>

                <div class="alert alert-info mt-4">
                    <i class="fas fa-envelope me-2"></i>
                    A full confirmation email with all details has been sent to
                    **<?php echo htmlspecialchars($booking_details['email'] ?? 'your email address'); ?>**.
                </div>

                <?php if ($booking_details): ?>
                    <div class="bg-light p-4 rounded mb-4 text-start border-top border-bottom">
                        <h4 class="mb-3"><i class="fas fa-receipt me-2 text-primary"></i>Your Details</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Booking ID:</strong>
                                    #<?php echo htmlspecialchars($booking_details['id']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Room:</strong>
                                    <?php echo htmlspecialchars($booking_details['room_type']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Check-in:</strong>
                                    <?php echo date('M d, Y', strtotime($booking_details['checkin'])); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Check-out:</strong>
                                    <?php echo date('M d, Y', strtotime($booking_details['checkout'])); ?></p>
                            </div>
                            <div class="col-md-12">
                                <p class="mb-0"><strong>Total Paid:</strong> <span
                                        class="text-success fw-bold">₦<?php echo number_format($booking_details['total_amount'], 2); ?></span>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <a href="index.php" class="btn btn-gold mt-3 px-5 py-2">Return to Home</a>
            </div>
        </div>
    </div>
</body>

</html>