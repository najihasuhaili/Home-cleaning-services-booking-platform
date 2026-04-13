<?php
require_once '../../config/db.php';
require_once '../../middleware/adminOnly.php';
require_once '../../middleware/logger.php';
require_once '../../middleware/rateLimiter.php';

$admin = requireAdmin($conn);
checkRateLimit($conn, $admin['email']);
logRequest($conn, $admin['email']);

$query = "
    SELECT 
        b.id,
        u.name AS customer_name,
        u.email AS customer_email,
        s.service_name,
        b.booking_date,
        b.booking_time,
        b.address,
        b.special_note,
        b.status,
        b.created_at
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN services s ON b.service_id = s.id
    ORDER BY b.id DESC
";

$result = $conn->query($query);

$bookings = [];
while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}

echo json_encode([
    "status" => "success",
    "data" => $bookings
]);
?>