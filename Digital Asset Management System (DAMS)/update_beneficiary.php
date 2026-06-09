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
$name = trim($input['name'] ?? '');
$relationship = trim($input['relationship'] ?? '');
$email = trim($input['email'] ?? '');
$phone = trim($input['phone'] ?? '');
$allocation = floatval($input['allocation'] ?? 0);
$assets = trim($input['assets'] ?? '');
$user_id = $_SESSION['user_id'];

// Validation
if ($beneficiary_id <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid beneficiary ID'
    ]);
    exit;
}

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

// Verify beneficiary belongs to this user
$verifySql = "SELECT beneficiary_id, allocation_percentage FROM beneficiaries WHERE beneficiary_id = ? AND user_id = ?";
$verifyStmt = $conn->prepare($verifySql);
$verifyStmt->bind_param("ii", $beneficiary_id, $user_id);
$verifyStmt->execute();
$verifyResult = $verifyStmt->get_result();

if ($verifyResult->num_rows === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Beneficiary not found or unauthorized'
    ]);
    $verifyStmt->close();
    $conn->close();
    exit;
}

$oldAllocation = floatval($verifyResult->fetch_assoc()['allocation_percentage']);
$verifyStmt->close();

// Check total allocation (excluding current beneficiary)
$checkSql = "SELECT SUM(allocation_percentage) as total FROM beneficiaries WHERE user_id = ? AND beneficiary_id != ?";
$checkStmt = $conn->prepare($checkSql);
$checkStmt->bind_param("ii", $user_id, $beneficiary_id);
$checkStmt->execute();
$checkResult = $checkStmt->get_result();
$totalRow = $checkResult->fetch_assoc();
$currentTotal = floatval($totalRow['total'] ?? 0);

if ($currentTotal + $allocation > 100) {
    echo json_encode([
        'success' => false,
        'message' => "Total allocation would exceed 100%. Current total (excluding this beneficiary): {$currentTotal}%"
    ]);
    $checkStmt->close();
    $conn->close();
    exit;
}
$checkStmt->close();

$sql = "UPDATE beneficiaries 
        SET name = ?, relationship = ?, email = ?, phone = ?, allocation_percentage = ?, assets_assigned = ? 
        WHERE beneficiary_id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        'success' => false,
        'message' => 'Prepare failed: ' . $conn->error
    ]);
    exit;
}

$stmt->bind_param("ssssdsii", $name, $relationship, $email, $phone, $allocation, $assets, $beneficiary_id, $user_id);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Beneficiary updated successfully'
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