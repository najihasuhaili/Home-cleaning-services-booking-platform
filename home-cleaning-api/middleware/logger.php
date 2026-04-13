<?php
require_once __DIR__ . '/../config/db.php';

function logRequest($conn, $userEmail = 'guest') {
    $endpoint = $_SERVER['REQUEST_URI'] ?? '';
    $method = $_SERVER['REQUEST_METHOD'] ?? '';
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    $stmt = $conn->prepare("INSERT INTO api_logs (endpoint, method, user_email, ip_address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $endpoint, $method, $userEmail, $ip);
    $stmt->execute();
}
?>