// File: callback.php

<?php
session_start();
include 'includes/db.php';

// Validate reference from Paystack
if (!isset($_GET['reference']) || !$_GET['reference']) {
    die('Invalid payment reference.');
}

$reference = $_GET['reference'];
$secret_key = $_ENV['PAYSTACK_SECRET_KEY'] ?? 'sk_test_your_key_here';

// Verify transaction with Paystack API
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => "https://api.paystack.co/transaction/verify/" . rawurlencode($reference),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Bearer $secret_key",
        "Cache-Control: no-cache"
    ]
]);
$response = curl_exec($curl);
curl_close($curl);
$result = json_decode($response, true);

if (!$result['status'] || $result['data']['status'] !== 'success') {
    die('Payment verification failed.');
}

// Save booking after successful payment
if (!isset($_SESSION['booking_data'])) {
    die('No booking session data found.');
}

$data = $_SESSION['booking_data'];
$booking_sql = "INSERT INTO bookings (
    full_name, phone, email, occupation, room_type, room_number,
    checkin, checkout, price_per_night, payment_method, user_type,
    booked_by, special_request, payment_status, reference
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'completed', ?)";

$stmt = $conn->prepare($booking_sql);
$stmt->bind_param(
    "sssssisssissss",
    $data['full_name'],
    $data['phone'],
    $data['email'],
    $data['occupation'],
    $data['room_type'],
    $data['room_number'],
    $data['checkin_date'],
    $data['checkout_date'],
    $data['price_per_night'],
    $data['payment_method'],
    $data['user_type'],
    $data['booked_by'],
    $data['special_request'],
    $reference
);
$stmt->execute();
$stmt->close();

// Clean up session
unset(
    $_SESSION['booking_data'],
    $_SESSION['booking_amount'],
    $_SESSION['customer_email'],
    $_SESSION['payment_reference']
);

// Redirect to success page
echo '<script>alert("Booking confirmed! Your room has been reserved."); window.location.href="receipt.php";</script>';
