<?php
require_once __DIR__ . '/../config/db.php';

function checkRateLimit($conn, $identifier = null) {
    if (!$identifier) {
        $identifier = $_SERVER['REMOTE_ADDR'] ?? 'guest';
    }

    $endpoint = $_SERVER['REQUEST_URI'] ?? 'unknown';
    $limit = 20;

    $stmt = $conn->prepare("SELECT id, request_count, last_request FROM rate_limits WHERE identifier = ? AND endpoint = ?");
    $stmt->bind_param("ss", $identifier, $endpoint);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        $insert = $conn->prepare("INSERT INTO rate_limits (identifier, endpoint, request_count) VALUES (?, ?, 1)");
        $insert->bind_param("ss", $identifier, $endpoint);
        $insert->execute();
        return;
    }

    $row = $result->fetch_assoc();
    $lastRequest = strtotime($row['last_request']);
    $now = time();

    if (($now - $lastRequest) > 60) {
        $update = $conn->prepare("UPDATE rate_limits SET request_count = 1, last_request = CURRENT_TIMESTAMP WHERE id = ?");
        $update->bind_param("i", $row['id']);
        $update->execute();
        return;
    }

    if ((int)$row['request_count'] >= $limit) {
        http_response_code(429);
        echo json_encode([
            "status" => "error",
            "message" => "Rate limit exceeded. Please try again later."
        ]);
        exit;
    }

    $update = $conn->prepare("UPDATE rate_limits SET request_count = request_count + 1, last_request = CURRENT_TIMESTAMP WHERE id = ?");
    $update->bind_param("i", $row['id']);
    $update->execute();
}
?>