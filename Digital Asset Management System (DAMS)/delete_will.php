<?php
session_start();
header('Content-Type: application/json');
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'User not logged in'
    ]);
    exit;
}

$conn = getConnection();

$input = json_decode(file_get_contents("php://input"), true);

$will_id = intval($input['id'] ?? 0);
$user_id = $_SESSION['user_id'];

if ($will_id <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid will ID'
    ]);
    exit;
}

$sql = "DELETE FROM will_documents WHERE will_id = ? AND owner_id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        'success' => false,
        'message' => 'Prepare failed: ' . $conn->error
    ]);
    exit;
}

$stmt->bind_param("ii", $will_id, $user_id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Will document deleted successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Will document not found or unauthorized'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Delete failed: ' . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>