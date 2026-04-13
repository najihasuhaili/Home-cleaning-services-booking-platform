<?php
require_once '../../config/db.php';
require_once '../../middleware/authMiddleware.php';
require_once '../../middleware/logger.php';
require_once '../../middleware/rateLimiter.php';

$user = getAuthenticatedUser($conn);
checkRateLimit($conn, $user['email']);
logRequest($conn, $user['email']);

$stmt = $conn->prepare("
    SELECT 
        b.id,
        s.service_name,
        s.category,
        b.booking_date,
        b.booking_time,
        b.address,
        b.special_note,
        b.status,
        b.created_at
    FROM bookings b
    JOIN services s ON b.service_id = s.id
    WHERE b.user_id = ?
    ORDER BY b.id DESC
");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$result = $stmt->get_result();

$bookings = [];
while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}

echo json_encode([
    "status" => "success",
    "data" => $bookings
]);
?>