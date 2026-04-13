<?php
require_once '../../config/db.php';
require_once '../../middleware/adminOnly.php';
require_once '../../middleware/logger.php';
require_once '../../middleware/rateLimiter.php';

$admin = requireAdmin($conn);
checkRateLimit($conn, $admin['email']);

$id = $_GET['id'] ?? '';
$data = json_decode(file_get_contents("php://input"), true);
$newStatus = trim($data['status'] ?? '');

$allowedStatuses = ['confirmed', 'rejected', 'completed'];

if (!$id || !$newStatus) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Booking ID and status are required"
    ]);
    exit;
}

if (!in_array($newStatus, $allowedStatuses)) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Invalid status"
    ]);
    exit;
}

$check = $conn->prepare("SELECT status FROM bookings WHERE id = ?");
$check->bind_param("i", $id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode([
        "status" => "error",
        "message" => "Booking not found"
    ]);
    exit;
}

$booking = $result->fetch_assoc();
$oldStatus = $booking['status'];

$update = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
$update->bind_param("si", $newStatus, $id);

if ($update->execute()) {
    $log = $conn->prepare("INSERT INTO booking_logs (booking_id, updated_by, old_status, new_status) VALUES (?, ?, ?, ?)");
    $log->bind_param("iiss", $id, $admin['id'], $oldStatus, $newStatus);
    $log->execute();

    logRequest($conn, $admin['email']);

    echo json_encode([
        "status" => "success",
        "message" => "Booking status updated successfully"
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Failed to update booking status"
    ]);
}
?>