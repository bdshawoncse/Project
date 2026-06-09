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

$name = trim($input['name'] ?? '');
$type = trim($input['type'] ?? '');
$info = trim($input['info'] ?? '');
$value = $input['value'] ?? 0;
$status = trim($input['status'] ?? 'Verified');
$owner_id = $_SESSION['user_id'];

if (empty($name)) {
    echo json_encode([
        'success' => false,
        'message' => 'Asset name is required'
    ]);
    exit;
}

if (!is_numeric($value) || $value < 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid asset value'
    ]);
    exit;
}

$sql = "INSERT INTO assets (owner_id, name, type, info, value, status) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        'success' => false,
        'message' => 'Prepare failed: ' . $conn->error
    ]);
    exit;
}

$stmt->bind_param("isssds", $owner_id, $name, $type, $info, $value, $status);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Asset added successfully',
        'asset_id' => $conn->insert_id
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