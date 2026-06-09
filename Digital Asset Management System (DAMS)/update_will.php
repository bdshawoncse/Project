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
$title = trim($input['title'] ?? '');
$type = trim($input['type'] ?? '');
$description = trim($input['description'] ?? '');
$status = trim($input['status'] ?? 'Verified');
$user_id = $_SESSION['user_id'];

// Validation
if ($will_id <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid will ID'
    ]);
    exit;
}

if (empty($title)) {
    echo json_encode([
        'success' => false,
        'message' => 'Will title is required'
    ]);
    exit;
}

// Verify will belongs to this user
$verifySql = "SELECT will_id FROM will_documents WHERE will_id = ? AND owner_id = ?";
$verifyStmt = $conn->prepare($verifySql);
$verifyStmt->bind_param("ii", $will_id, $user_id);
$verifyStmt->execute();
$verifyResult = $verifyStmt->get_result();

if ($verifyResult->num_rows === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Will document not found or unauthorized'
    ]);
    $verifyStmt->close();
    $conn->close();
    exit;
}
$verifyStmt->close();

$sql = "UPDATE will_documents 
        SET title = ?, type = ?, description = ?, verification_status = ?, updated_at = CURRENT_TIMESTAMP
        WHERE will_id = ? AND owner_id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        'success' => false,
        'message' => 'Prepare failed: ' . $conn->error
    ]);
    exit;
}

$stmt->bind_param("ssssii", $title, $type, $description, $status, $will_id, $user_id);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Will document updated successfully'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Update failed: ' . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>