<?php
require_once '../../config/db.php';
require_once '../../middleware/authMiddleware.php';
require_once '../../middleware/logger.php';
require_once '../../middleware/rateLimiter.php';

$user = getAuthenticatedUser($conn);
checkRateLimit($conn, $user['email']);
logRequest($conn, $user['email']);

echo json_encode([
    "status" => "success",
    "data" => $user
]);
?>