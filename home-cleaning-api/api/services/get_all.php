<?php
require_once '../../config/db.php';
require_once '../../middleware/logger.php';
require_once '../../middleware/rateLimiter.php';

checkRateLimit($conn);
logRequest($conn, 'guest');

$result = $conn->query("SELECT * FROM services ORDER BY id DESC");

$services = [];
while ($row = $result->fetch_assoc()) {
    $services[] = $row;
}

echo json_encode([
    "status" => "success",
    "data" => $services
]);
?>