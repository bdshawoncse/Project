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

$beneficiary_id = intval($input['id'] ?? 0);
$user_id = $_SESSION['user_id'];

if ($beneficiary_id <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid beneficiary ID'
    ]);
    exit;
}

$sql = "DELETE FROM beneficiaries WHERE beneficiary_id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        'success' => false,
        'message' => 'Prepare failed: ' . $conn->error
    ]);
    exit;
}

$stmt->bind_param("ii", $beneficiary_id, $user_id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Beneficiary deleted successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Beneficiary not found or unauthorized'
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