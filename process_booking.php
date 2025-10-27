<?php
// REMOVED: session_start();
include 'includes/db.php';

// Enable error logging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Function to send JSON response
function sendResponse($data)
{
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Function to send error response
function sendError($message)
{
    error_log("Process booking error: $message");
    sendResponse(['success' => false, 'error' => $message]);
}

// REMOVED: Session status check, as we are not using sessions

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    sendError("Invalid request method.");
}

// Sanitize and collect form inputs
$full_name = trim($_POST['full_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$occupation = trim($_POST['occupation'] ?? '');
$room_type = trim($_POST['room_type'] ?? '');
$room_number = isset($_POST['room_number']) ? (int) $_POST['room_number'] : 0;
$checkin_date = trim($_POST['checkin'] ?? '');
$checkout_date = trim($_POST['checkout'] ?? '');
$payment_method = trim($_POST['payment_method'] ?? '');
$special_request = trim($_POST['special_requests'] ?? '');
$duration = isset($_POST['duration']) ? (int) $_POST['duration'] : 0;
$total_amount = isset($_POST['total_amount_value']) ? (float) $_POST['total_amount_value'] : 0;
$price_per_night = isset($_POST['price_per_night']) ? (float) $_POST['price_per_night'] : 0;

// Log received data for debugging
error_log('Received POST data: ' . print_r($_POST, true));

// Validate inputs
if (empty($full_name))
    sendError("Full name is required.");
if (!$email)
    sendError("Invalid email format.");
if (!preg_match("/^\+?\d{10,15}$/", $phone))
    sendError("Invalid phone number (10-15 digits required).");
if (empty($room_type) || !in_array($room_type, ['super', 'royal', 'suite']))
    sendError("Invalid room type selected.");
if ($room_number <= 0)
    sendError("Invalid room number.");
if ($payment_method !== 'paystack')
    sendError("Invalid payment method. Only Paystack is supported.");
if (empty($checkin_date) || empty($checkout_date))
    sendError("Check-in and check-out dates are required.");
if ($price_per_night <= 0)
    sendError("Invalid price per night.");
if ($duration <= 0)
    sendError("Invalid booking duration: Duration must be greater than 0.");
if ($total_amount <= 0)
    sendError("Invalid total amount.");

// Validate dates and times
$now = new DateTime('now', new DateTimeZone('Africa/Lagos'));
$today = new DateTime($now->format('Y-m-d 13:00:00'));
$checkin_datetime = new DateTime($checkin_date . ' 13:00:00', new DateTimeZone('Africa/Lagos'));
$checkout_datetime = new DateTime($checkout_date . ' 12:00:00', new DateTimeZone('Africa/Lagos'));

if ($checkin_datetime < $today && $checkin_datetime->format('Y-m-d') === $today->format('Y-m-d')) {
    sendError("Check-in at 1:00 PM is not available for today after 1:00 PM.");
}
if ($checkin_datetime < $today) {
    sendError("Check-in date cannot be in the past.");
}
if ($checkout_datetime <= $checkin_datetime) {
    sendError("Check-out date at 12:00 PM must be after check-in date at 1:00 PM.");
}

// Map room_type to price and display name
$room_prices = [
    'super' => ['price' => 25000, 'display' => 'Super Deluxe'],
    'royal' => ['price' => 30000, 'display' => 'Royal Deluxe Plus'],
    'suite' => ['price' => 40000, 'display' => 'Executive Suite']
];
if ($price_per_night != $room_prices[$room_type]['price']) {
    error_log("Price mismatch: received=$price_per_night, expected={$room_prices[$room_type]['price']}");
    sendError("Invalid price per night for selected room type.");
}
$display_room_type = $room_prices[$room_type]['display'];

// Validate total amount
$expected_total = $price_per_night * $duration;
if (abs($total_amount - $expected_total) > 0.01) {
    error_log("Total amount mismatch: expected=$expected_total, received=$total_amount");
    sendError("Invalid total amount: Expected $expected_total, got $total_amount.");
}

// Check room availability (logic remains the same)
try {
    $stmt = $conn->prepare("
        SELECT id FROM bookings 
        WHERE room_number = :room_number 
        AND room_type = :room_type 
        AND status = 'confirmed' 
        AND (
            (checkin <= :checkout AND checkout >= :checkin) 
            OR (checkin <= :checkin AND checkout >= :checkin) 
            OR (checkin >= :checkin AND checkout <= :checkout)
        )
    ");
    $stmt->bindValue(':room_number', $room_number, PDO::PARAM_INT);
    $stmt->bindValue(':room_type', $room_type, PDO::PARAM_STR);
    $stmt->bindValue(':checkin', $checkin_datetime->format('Y-m-d H:i:s'), PDO::PARAM_STR);
    $stmt->bindValue(':checkout', $checkout_datetime->format('Y-m-d H:i:s'), PDO::PARAM_STR);
    $stmt->execute();
    if ($stmt->fetchAll(PDO::FETCH_ASSOC)) {
        sendError("Selected room is already booked for the specified dates and times.");
    }
} catch (PDOException $e) {
    error_log("Availability check failed: " . $e->getMessage());
    sendError("Failed to check room availability.");
}

// Detect who is booking (default to customer since we removed session)
// If you implement a separate login/session later, you would add that check here.
$user_type = 'customer';
$booked_by = 'customer';

// Insert booking (status is 'pending' before successful payment)
try {
    $stmt = $conn->prepare("
        INSERT INTO bookings (
            full_name, phone, email, occupation, room_type, room_number, 
            checkin, checkout, price_per_night, payment_method, user_type, 
            booked_by, special_request, status, duration, total_amount
        ) VALUES (
            :full_name, :phone, :email, :occupation, :room_type, :room_number, 
            :checkin, :checkout, :price_per_night, :payment_method, :user_type, 
            :booked_by, :special_request, 'pending', :duration, :total_amount
        )
    ");
    $stmt->bindValue(':full_name', $full_name, PDO::PARAM_STR);
    $stmt->bindValue(':phone', $phone, PDO::PARAM_STR);
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->bindValue(':occupation', $occupation, PDO::PARAM_STR);
    $stmt->bindValue(':room_type', $room_type, PDO::PARAM_STR);
    $stmt->bindValue(':room_number', $room_number, PDO::PARAM_INT);
    $stmt->bindValue(':checkin', $checkin_datetime->format('Y-m-d H:i:s'), PDO::PARAM_STR);
    $stmt->bindValue(':checkout', $checkout_datetime->format('Y-m-d H:i:s'), PDO::PARAM_STR);
    $stmt->bindValue(':price_per_night', $price_per_night, PDO::PARAM_STR);
    $stmt->bindValue(':payment_method', $payment_method, PDO::PARAM_STR);
    $stmt->bindValue(':user_type', $user_type, PDO::PARAM_STR);
    $stmt->bindValue(':booked_by', $booked_by, PDO::PARAM_STR);
    $stmt->bindValue(':special_request', $special_request, PDO::PARAM_STR);
    $stmt->bindValue(':duration', $duration, PDO::PARAM_INT);
    $stmt->bindValue(':total_amount', $total_amount, PDO::PARAM_STR);
    $stmt->execute();

    // Get the newly created booking ID
    $booking_id = $conn->lastInsertId();

    error_log("Booking ID created: " . $booking_id);

} catch (PDOException $e) {
    error_log("Booking insert failed: " . $e->getMessage());
    sendError("Booking failed: " . $e->getMessage());
}

// Handle Paystack payment - Pass the ID and amount via query string
$redirect_url = "paystack_redirect.php?booking_id=" . urlencode($booking_id) . "&amount=" . urlencode($total_amount);

sendResponse(['success' => true, 'redirect' => $redirect_url]);
?>