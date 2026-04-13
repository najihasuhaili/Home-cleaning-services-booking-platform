<?php
require_once '../../config/db.php';
require_once '../../middleware/logger.php';
require_once '../../middleware/rateLimiter.php';

checkRateLimit($conn);
logRequest($conn, 'guest');

$id = $_GET['id'] ?? '';

if (!$id) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Service ID is required"
    ]);
    exit;
}

$stmt = $conn->prepare("SELECT * FROM services WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode([
        "status" => "error",
        "message" => "Service not found"
    ]);
    exit;
}

echo json_encode([
    "status" => "success",
    "data" => $result->fetch_assoc()
]);
?>