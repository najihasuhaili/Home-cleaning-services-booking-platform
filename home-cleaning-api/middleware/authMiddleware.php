<?php
require_once __DIR__ . '/../config/db.php';

function getAuthenticatedUser($conn) {
    $headers = getallheaders();
    $token = $headers['Authorization'] ?? '';

    if (empty($token)) {
        http_response_code(401);
        echo json_encode([
            "status" => "error",
            "message" => "Authorization token required"
        ]);
        exit;
    }

    $stmt = $conn->prepare("SELECT id, name, email, role FROM users WHERE api_token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        http_response_code(401);
        echo json_encode([
            "status" => "error",
            "message" => "Invalid or expired token"
        ]);
        exit;
    }

    return $result->fetch_assoc();
}
?>