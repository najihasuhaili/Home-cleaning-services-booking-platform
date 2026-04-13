<?php
header("Content-Type: application/json");

require_once '../../config/db.php';
require_once '../../middleware/authMiddleware.php';

// AUTH
$user = getAuthenticatedUser($conn);

// SUPPORT BOTH DELETE + GET
$id = null;

// Try ambil dari URL (?id=)
if (isset($_GET['id'])) {
    $id = $_GET['id'];
}

// Kalau takde, try ambil dari body (fallback)
if (!$id) {
    $data = json_decode(file_get_contents("php://input"), true);
    if (isset($data['id'])) {
        $id = $data['id'];
    }
}

// VALIDATION
if (!$id) {
    echo json_encode([
        "status" => "error",
        "message" => "Booking ID required"
    ]);
    exit;
}

// OPTIONAL: CHECK OWNER (SECURITY - OPTIONAL BUT NICE)
$check = $conn->prepare("SELECT id FROM bookings WHERE id = ? AND user_id = ?");
$check->bind_param("ii", $id, $user['id']);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Booking not found or not authorized"
    ]);
    exit;
}

// DELETE QUERY
$stmt = $conn->prepare("DELETE FROM bookings WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Booking deleted successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to delete booking"
    ]);
}
?>