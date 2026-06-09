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
$user_id = $_SESSION['user_id'];

$sql = "SELECT id, name, type, info, value, status FROM assets WHERE owner_id = ? ORDER BY id DESC";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        'success' => false,
        'message' => 'Prepare failed: ' . $conn->error
    ]);
    exit;
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$assets = [];

while ($row = $result->fetch_assoc()) {
    $assets[] = $row;
}

echo json_encode([
    'success' => true,
    'assets' => $assets
]);

$stmt->close();
$conn->close();
?>