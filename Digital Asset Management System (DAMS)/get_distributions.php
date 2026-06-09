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

// Get all assets for this user
$assetsSql = "SELECT id, name, type, info, value, status FROM assets WHERE owner_id = ?";
$assetsStmt = $conn->prepare($assetsSql);
$assetsStmt->bind_param("i", $user_id);
$assetsStmt->execute();
$assetsResult = $assetsStmt->get_result();

$assets = [];
while ($row = $assetsResult->fetch_assoc()) {
    $assets[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'type' => $row['type'],
        'value' => floatval($row['value']),
        'status' => $row['status']
    ];
}
$assetsStmt->close();

// Get all beneficiaries for this user
$beneficiariesSql = "SELECT beneficiary_id, name, relationship, email, allocation_percentage, assets_assigned 
                     FROM beneficiaries 
                     WHERE user_id = ?";
$beneficiariesStmt = $conn->prepare($beneficiariesSql);
$beneficiariesStmt->bind_param("i", $user_id);
$beneficiariesStmt->execute();
$beneficiariesResult = $beneficiariesStmt->get_result();

$beneficiaries = [];
while ($row = $beneficiariesResult->fetch_assoc()) {
    $beneficiaries[] = [
        'id' => $row['beneficiary_id'],
        'name' => $row['name'],
        'relationship' => $row['relationship'],
        'email' => $row['email'],
        'allocation' => floatval($row['allocation_percentage']),
        'assets_assigned' => $row['assets_assigned']
    ];
}
$beneficiariesStmt->close();
$conn->close();

// Calculate distributions
$distributions = [];
$totalAssetValue = array_sum(array_column($assets, 'value'));

foreach ($beneficiaries as $beneficiary) {
    $beneficiaryAllocation = $beneficiary['allocation'];
    $allocatedValue = ($totalAssetValue * $beneficiaryAllocation) / 100;
    
    $assignedAssetsList = [];
    
    if (!empty($beneficiary['assets_assigned'])) {
        $assignedAssetNames = array_map('trim', explode(',', $beneficiary['assets_assigned']));
        foreach ($assets as $asset) {
            foreach ($assignedAssetNames as $assignedName) {
                if (stripos($asset['name'], $assignedName) !== false || stripos($assignedName, $asset['name']) !== false) {
                    $assignedAssetsList[] = $asset['name'];
                    break;
                }
            }
        }
    }
    
    if (empty($assignedAssetsList)) {
        foreach ($assets as $asset) {
            $assetShare = ($asset['value'] * $beneficiaryAllocation) / 100;
            if ($assetShare > 0) {
                $assignedAssetsList[] = $asset['name'] . " ($" . number_format($assetShare, 2) . ")";
            }
        }
    }
    
    $distributions[] = [
        'beneficiary_id' => $beneficiary['id'],
        'beneficiary_name' => $beneficiary['name'],
        'relationship' => $beneficiary['relationship'],
        'allocation_percentage' => $beneficiaryAllocation,
        'allocated_amount' => $allocatedValue,
        'assets' => $assignedAssetsList,
        'email' => $beneficiary['email']
    ];
}

$summary = [
    'total_assets' => count($assets),
    'total_asset_value' => $totalAssetValue,
    'total_beneficiaries' => count($beneficiaries),
    'total_allocated_percentage' => array_sum(array_column($beneficiaries, 'allocation')),
    'assets_list' => $assets
];

echo json_encode([
    'success' => true,
    'distributions' => $distributions,
    'summary' => $summary
]);
?>