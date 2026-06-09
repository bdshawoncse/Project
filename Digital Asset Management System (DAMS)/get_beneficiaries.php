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

$sql = "SELECT beneficiary_id, name, relationship, email, phone, allocation_percentage, assets_assigned 
        FROM beneficiaries 
        WHERE user_id = ? 
        ORDER BY beneficiary_id DESC";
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

$beneficiaries = [];

while ($row = $result->fetch_assoc()) {
    $beneficiaries[] = [
        'id' => $row['beneficiary_id'],
        'name' => $row['name'],
        'relationship' => $row['relationship'] ?? '',
        'email' => $row['email'] ?? '',
        'phone' => $row['phone'] ?? '',
        'allocation' => floatval($row['allocation_percentage']),
        'assets' => $row['assets_assigned'] ?? ''
    ];
}

echo json_encode([
    'success' => true,
    'beneficiaries' => $beneficiaries
]);

$stmt->close();
$conn->close();
?>