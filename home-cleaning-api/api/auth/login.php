<?php
require_once '../../config/db.php';
require_once '../../middleware/rateLimiter.php';
require_once '../../middleware/logger.php';

checkRateLimit($conn);

$data = json_decode(file_get_contents("php://input"), true);

$email = trim($data['email'] ?? '');
$password = trim($data['password'] ?? '');

if (!$email || !$password) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Email and password are required"
    ]);
    exit;
}

$hashedPassword = md5($password);

$stmt = $conn->prepare("SELECT id, name, email, role FROM users WHERE email = ? AND password = ?");
$stmt->bind_param("ss", $email, $hashedPassword);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(401);
    echo json_encode([
        "status" => "error",
        "message" => "Invalid email or password"
    ]);
    exit;
}

$user = $result->fetch_assoc();
$token = bin2hex(random_bytes(16));

$update = $conn->prepare("UPDATE users SET api_token = ? WHERE id = ?");
$update->bind_param("si", $token, $user['id']);
$update->execute();

logRequest($conn, $email);

echo json_encode([
    "status" => "success",
    "message" => "Login successful",
    "token" => $token,
    "role" => $user['role'],
    "user" => $user
]);
?>