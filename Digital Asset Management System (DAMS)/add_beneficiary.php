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
$relationship = trim($input['relationship'] ?? '');
$email = trim($input['email'] ?? '');
$phone = trim($input['phone'] ?? '');
$allocation = floatval($input['allocation'] ?? 0);
$assets = trim($input['assets'] ?? '');
$user_id = $_SESSION['user_id'];

// Validation
if (empty($name)) {
    echo json_encode([
        'success' => false,
        'message' => 'Beneficiary name is required'
    ]);
    exit;
}

if (empty($relationship)) {
    echo json_encode([
        'success' => false,
        'message' => 'Relationship is required'
    ]);
    exit;
}

if ($allocation < 0 || $allocation > 100) {
    echo json_encode([
        'success' => false,
        'message' => 'Allocation must be between 0 and 100'
    ]);
    exit;
}

// Check total allocation for this user
$checkSql = "SELECT SUM(allocation_percentage) as total FROM beneficiaries WHERE user_id = ?";
$checkStmt = $conn->prepare($checkSql);
$checkStmt->bind_param("i", $user_id);
$checkStmt->execute();
$checkResult = $checkStmt->get_result();
$totalRow = $checkResult->fetch_assoc();
$currentTotal = floatval($totalRow['total'] ?? 0);

if ($currentTotal + $allocation > 100) {
    echo json_encode([
        'success' => false,
        'message' => "Total allocation would exceed 100%. Current total: {$currentTotal}%"
    ]);
    $checkStmt->close();
    $conn->close();
    exit;
}
$checkStmt->close();

$sql = "INSERT INTO beneficiaries (user_id, name, relationship, email, phone, allocation_percentage, assets_assigned) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        'success' => false,
        'message' => 'Prepare failed: ' . $conn->error
    ]);
    exit;
}

$stmt->bind_param("issssds", $user_id, $name, $relationship, $email, $phone, $allocation, $assets);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Beneficiary added successfully',
        'beneficiary_id' => $conn->insert_id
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