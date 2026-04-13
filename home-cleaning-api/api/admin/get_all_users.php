<?php
require_once '../../config/db.php';
require_once '../../middleware/adminOnly.php';
require_once '../../middleware/logger.php';
require_once '../../middleware/rateLimiter.php';

$admin = requireAdmin($conn);
checkRateLimit($conn, $admin['email']);
logRequest($conn, $admin['email']);

$result = $conn->query("SELECT id, name, email, phone, role, created_at FROM users ORDER BY id DESC");

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

echo json_encode([
    "status" => "success",
    "data" => $users
]);
?>