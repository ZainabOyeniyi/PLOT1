<?php
// Clean output buffer and turn off HTML error reporting for JSON response
ob_clean();
ini_set('display_errors', 0);
ini_set('html_errors', 0);

// Set JSON headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Function to send JSON response and exit
function sendResponse($data)
{
    echo json_encode($data);
    exit;
}

// Function to send error response
function sendError($message)
{
    sendResponse(['error' => $message]);
}

try {
    // Include database connection
    include 'includes/db.php';

    // Check if connection exists
    if (!isset($conn) || !$conn instanceof PDO) {
        sendError('Database connection failed');
    }

    // Get raw input
    $raw_input = file_get_contents('php://input');

    if (empty($raw_input)) {
        sendError('No data received');
    }

    // Decode JSON
    $data = json_decode($raw_input, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        sendError('Invalid JSON format: ' . json_last_error_msg());
    }

    // Validate required fields
    $room_type = isset($data['room_type']) ? strtolower(trim($data['room_type'])) : '';
    $checkin = isset($data['checkin']) ? trim($data['checkin']) : '';
    $checkout = isset($data['checkout']) ? trim($data['checkout']) : '';

    if (empty($room_type) || empty($checkin) || empty($checkout)) {
        sendError('Missing required fields: room_type, checkin, checkout');
    }

    // Validate dates
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $checkin) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $checkout)) {
        sendError('Invalid date format. Use YYYY-MM-DD');
    }

    if (strtotime($checkin) >= strtotime($checkout)) {
        sendError('Check-out date must be after check-in date');
    }

    // Get all rooms of this type
    $room_sql = "SELECT room_number FROM rooms WHERE LOWER(room_type) = :room_type";
    $room_stmt = $conn->prepare($room_sql);

    if (!$room_stmt) {
        sendError('Database error: Unable to prepare room query');
    }

    $room_stmt->bindValue(':room_type', $room_type, PDO::PARAM_STR);
    $room_stmt->execute();
    $all_rooms = $room_stmt->fetchAll(PDO::FETCH_COLUMN);

    if (empty($all_rooms)) {
        sendError('No rooms available for room type: ' . $room_type);
    }

    // Find booked rooms for the date range
    $booking_sql = "
        SELECT DISTINCT room_number 
        FROM bookings 
        WHERE LOWER(room_type) = :room_type
        AND (
            (checkin < :checkout AND checkout > :checkin)
            OR (checkin
             = :checkin OR checkout = :checkout)
        )
        AND (status IS NULL OR status NOT IN ('cancelled', 'rejected'))
    ";

    $booking_stmt = $conn->prepare($booking_sql);

    if (!$booking_stmt) {
        sendError('Booking query preparation failed');
    }

    $booking_stmt->bindValue(':room_type', $room_type, PDO::PARAM_STR);
    $booking_stmt->bindValue(':checkin', $checkin, PDO::PARAM_STR);
    $booking_stmt->bindValue(':checkout', $checkout, PDO::PARAM_STR);
    $booking_stmt->execute();
    $booked_rooms = $booking_stmt->fetchAll(PDO::FETCH_COLUMN);

    // Calculate available rooms
    $available_rooms = array_diff($all_rooms, $booked_rooms);
    $available_rooms = array_values($available_rooms);

    // Sort rooms
    sort($available_rooms, SORT_NATURAL);

    // Send successful response
    sendResponse([
        'available_rooms' => $available_rooms,
        'success' => true,
        'debug' => [
            'total_rooms' => count($all_rooms),
            'booked_rooms' => count($booked_rooms),
            'available_count' => count($available_rooms)
        ]
    ]);

} catch (Exception $e) {
    sendError('Server error: ' . $e->getMessage());
} catch (Error $e) {
    sendError('Fatal error: ' . $e->getMessage());
}
?>