<?php
require_once '../../config/db.php';
require_once '../../middleware/authMiddleware.php';
require_once '../../middleware/logger.php';
require_once '../../middleware/rateLimiter.php';

$user = getAuthenticatedUser($conn);
checkRateLimit($conn, $user['email']);

$data = json_decode(file_get_contents("php://input"), true);

$service_id = $data['service_id'] ?? '';
$booking_date = trim($data['booking_date'] ?? '');
$booking_time = trim($data['booking_time'] ?? '');
$address = trim($data['address'] ?? '');
$special_note = trim($data['special_note'] ?? '');

if (!$service_id || !$booking_date || !$booking_time || !$address) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "service_id, booking_date, booking_time, and address are required"
    ]);
    exit;
}

if (strtotime($booking_date) < strtotime(date('Y-m-d'))) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Booking date cannot be in the past"
    ]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO bookings (user_id, service_id, booking_date, booking_time, address, special_note, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
$stmt->bind_param("iissss", $user['id'], $service_id, $booking_date, $booking_time, $address, $special_note);

if ($stmt->execute()) {
    logRequest($conn, $user['email']);

    echo json_encode([
        "status" => "success",
        "message" => "Booking created successfully",
        "booking_id" => $conn->insert_id,
        "email_notification" => "Simulated: Booking confirmation sent to " . $user['email']
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Failed to create booking"
    ]);
}
?>