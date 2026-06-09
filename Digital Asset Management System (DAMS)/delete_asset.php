<?php
session_start();
require_once 'config.php'; // Use config.php instead of db_connect.php

header('Content-Type: application/json');

// Security check: user must be logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$conn = getConnection(); // Get database connection

// Get JSON input from JS
$input = json_decode(file_get_contents('php://input'), true);
if (!isset($input['id'])) {
    echo json_encode(['success' => false, 'message' => 'Asset ID missing']);
    exit;
}

$assetId = intval($input['id']);
$userId = $_SESSION['user_id'];

// Use 'owner_id' instead of 'user_id'
$stmt = $conn->prepare("DELETE FROM assets WHERE id = ? AND owner_id = ?");
$stmt->bind_param("ii", $assetId, $userId);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Asset deleted']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>