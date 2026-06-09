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

$title = trim($input['title'] ?? '');
$type = trim($input['type'] ?? '');
$description = trim($input['description'] ?? '');
$status = trim($input['status'] ?? 'Verified');
$owner_id = $_SESSION['user_id'];

if (empty($title)) {
    echo json_encode([
        'success' => false,
        'message' => 'Will title is required'
    ]);
    exit;
}

$sql = "INSERT INTO will_documents (owner_id, title, type, description, verification_status) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        'success' => false,
        'message' => 'Prepare failed: ' . $conn->error
    ]);
    exit;
}

$stmt->bind_param("issss", $owner_id, $title, $type, $description, $status);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Will document added successfully',
        'will_id' => $conn->insert_id
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Insert failed: ' . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>