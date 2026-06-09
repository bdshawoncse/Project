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

$sql = "SELECT will_id, title, type, description, updated_at as last_updated, verification_status as status 
        FROM will_documents 
        WHERE owner_id = ? 
        ORDER BY updated_at DESC";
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

$wills = [];

while ($row = $result->fetch_assoc()) {
    $wills[] = [
        'id' => $row['will_id'],
        'title' => $row['title'],
        'type' => $row['type'] ?? 'Last Will',
        'description' => $row['description'] ?? '',
        'last_updated' => $row['last_updated'],
        'status' => $row['status'] ?? 'Pending'
    ];
}

echo json_encode([
    'success' => true,
    'wills' => $wills
]);

$stmt->close();
$conn->close();
?>