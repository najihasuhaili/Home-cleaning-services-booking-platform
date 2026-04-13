<?php
require_once '../../config/db.php';
require_once '../../middleware/authMiddleware.php';
require_once '../../middleware/logger.php';
require_once '../../middleware/rateLimiter.php';

$user = getAuthenticatedUser($conn);
checkRateLimit($conn, $user['email']);

$id = $_GET['id'] ?? '';
$data = json_decode(file_get_contents("php://input"), true);

$booking_date = trim($data['booking_date'] ?? '');
$booking_time = trim($data['booking_time'] ?? '');
$address = trim($data['address'] ?? '');
$special_note = trim($data['special_note'] ?? '');

if (!$id) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Booking ID is required"
    ]);
    exit;
}

$check = $conn->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ?");
$check->bind_param("ii", $id, $user['id']);
$check->execute();
$booking = $check->get_result()->fetch_assoc();

if (!$booking) {
    http_response_code(404);
    echo json_encode([
        "status" => "error",
        "message" => "Booking not found"
    ]);
    exit;
}

if ($booking['status'] !== 'pending') {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Only pending bookings can be updated"
    ]);
    exit;
}

$stmt = $conn->prepare("UPDATE bookings SET booking_date = ?, booking_time = ?, address = ?, special_note = ? WHERE id = ?");
$stmt->bind_param("ssssi", $booking_date, $booking_time, $address, $special_note, $id);

if ($stmt->execute()) {
    logRequest($conn, $user['email']);
    echo json_encode([
        "status" => "success",
        "message" => "Booking updated successfully"
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Failed to update booking"
    ]);
}
?>