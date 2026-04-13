<?php
require_once __DIR__ . '/authMiddleware.php';

function requireAdmin($conn) {
    $user = getAuthenticatedUser($conn);

    if ($user['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode([
            "status" => "error",
            "message" => "Admin access only"
        ]);
        exit;
    }

    return $user;
}
?>