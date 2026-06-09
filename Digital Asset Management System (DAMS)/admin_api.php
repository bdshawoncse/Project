<?php
session_start();
header('Content-Type: application/json');
require_once 'config.php';

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$conn = getConnection();
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Get all users
if ($action == 'getUsers') {
    $sql = "SELECT u.*, (SELECT COUNT(*) FROM assets WHERE owner_id = u.id) as asset_count FROM users u ORDER BY u.id DESC";
    $result = $conn->query($sql);
    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    echo json_encode(['success' => true, 'users' => $users]);
    exit;
}

// Get all assets with owner names
if ($action == 'getAssets') {
    $sql = "SELECT a.*, u.name as owner_name FROM assets a LEFT JOIN users u ON a.owner_id = u.id ORDER BY a.id DESC";
    $result = $conn->query($sql);
    $assets = [];
    while ($row = $result->fetch_assoc()) {
        $assets[] = $row;
    }
    echo json_encode(['success' => true, 'assets' => $assets]);
    exit;
}

// Get single asset
if ($action == 'getAsset') {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM assets WHERE id = $id";
    $result = $conn->query($sql);
    $asset = $result->fetch_assoc();
    echo json_encode(['success' => true, 'asset' => $asset]);
    exit;
}

// Update asset
if ($action == 'updateAsset') {
    $id = intval($_POST['id']);
    $name = $conn->real_escape_string($_POST['name']);
    $type = $conn->real_escape_string($_POST['type']);
    $value = floatval($_POST['value']);
    $status = $conn->real_escape_string($_POST['status']);
    
    $sql = "UPDATE assets SET name='$name', type='$type', value=$value, status='$status' WHERE id=$id";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Asset updated']);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error]);
    }
    exit;
}

// Delete asset
if ($action == 'deleteAsset') {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM assets WHERE id = $id";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Asset deleted']);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error]);
    }
    exit;
}

// Get all beneficiaries with owner names
if ($action == 'getBeneficiaries') {
    $sql = "SELECT b.*, u.name as owner_name 
            FROM beneficiaries b 
            LEFT JOIN users u ON b.user_id = u.id 
            ORDER BY b.beneficiary_id DESC";
    $result = $conn->query($sql);
    $beneficiaries = [];
    while ($row = $result->fetch_assoc()) {
        $beneficiaries[] = [
            'id' => $row['beneficiary_id'],
            'owner_name' => $row['owner_name'] ?? 'Unknown',
            'name' => $row['name'],
            'relationship' => $row['relationship'],
            'allocation_percentage' => $row['allocation_percentage'],
            'user_id' => $row['user_id']
        ];
    }
    echo json_encode(['success' => true, 'beneficiaries' => $beneficiaries]);
    exit;
}

// Get single beneficiary
if ($action == 'getBeneficiary') {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM beneficiaries WHERE beneficiary_id = $id";
    $result = $conn->query($sql);
    $beneficiary = $result->fetch_assoc();
    echo json_encode(['success' => true, 'beneficiary' => $beneficiary]);
    exit;
}

// Update beneficiary
if ($action == 'updateBeneficiary') {
    $id = intval($_POST['id']);
    $name = $conn->real_escape_string($_POST['name']);
    $relationship = $conn->real_escape_string($_POST['relationship']);
    $allocation = floatval($_POST['allocation_percentage']);
    
    $sql = "UPDATE beneficiaries SET name='$name', relationship='$relationship', allocation_percentage=$allocation WHERE beneficiary_id=$id";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Beneficiary updated']);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error]);
    }
    exit;
}

// Delete beneficiary
if ($action == 'deleteBeneficiary') {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM beneficiaries WHERE beneficiary_id = $id";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Beneficiary deleted']);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error]);
    }
    exit;
}

// Get all wills with owner names
if ($action == 'getWills') {
    $sql = "SELECT w.*, u.name as owner_name 
            FROM will_documents w 
            LEFT JOIN users u ON w.owner_id = u.id 
            ORDER BY w.will_id DESC";
    $result = $conn->query($sql);
    $wills = [];
    while ($row = $result->fetch_assoc()) {
        $wills[] = [
            'id' => $row['will_id'],
            'owner_name' => $row['owner_name'] ?? 'Unknown',
            'title' => $row['title'],
            'type' => $row['type'],
            'verification_status' => $row['verification_status'],
            'owner_id' => $row['owner_id']
        ];
    }
    echo json_encode(['success' => true, 'wills' => $wills]);
    exit;
}

// Get single will
if ($action == 'getWill') {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM will_documents WHERE will_id = $id";
    $result = $conn->query($sql);
    $will = $result->fetch_assoc();
    echo json_encode(['success' => true, 'will' => $will]);
    exit;
}

// Update will
if ($action == 'updateWill') {
    $id = intval($_POST['id']);
    $title = $conn->real_escape_string($_POST['title']);
    $type = $conn->real_escape_string($_POST['type']);
    $status = $conn->real_escape_string($_POST['verification_status']);
    
    $sql = "UPDATE will_documents SET title='$title', type='$type', verification_status='$status' WHERE will_id=$id";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Will updated']);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error]);
    }
    exit;
}

// Delete will
if ($action == 'deleteWill') {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM will_documents WHERE will_id = $id";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Will deleted']);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error]);
    }
    exit;
}

// Delete user and all associated data
if ($action == 'deleteUser') {
    $id = intval($_GET['id']);
    
    $conn->begin_transaction();
    try {
        $conn->query("DELETE FROM assets WHERE owner_id = $id");
        $conn->query("DELETE FROM beneficiaries WHERE user_id = $id");
        $conn->query("DELETE FROM will_documents WHERE owner_id = $id");
        $conn->query("DELETE FROM users WHERE id = $id");
        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'User and all data deleted']);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// Get user dashboard data for admin view
if ($action == 'getUserData') {
    $userId = intval($_GET['user_id']);
    
    // Get user info
    $userSql = "SELECT * FROM users WHERE id = $userId";
    $userResult = $conn->query($userSql);
    $user = $userResult->fetch_assoc();
    
    // Get assets
    $assetsSql = "SELECT * FROM assets WHERE owner_id = $userId";
    $assetsResult = $conn->query($assetsSql);
    $assets = [];
    while ($row = $assetsResult->fetch_assoc()) {
        $assets[] = $row;
    }
    
    // Get beneficiaries
    $benSql = "SELECT * FROM beneficiaries WHERE user_id = $userId";
    $benResult = $conn->query($benSql);
    $beneficiaries = [];
    while ($row = $benResult->fetch_assoc()) {
        $beneficiaries[] = $row;
    }
    
    // Get wills
    $willsSql = "SELECT * FROM will_documents WHERE owner_id = $userId";
    $willsResult = $conn->query($willsSql);
    $wills = [];
    while ($row = $willsResult->fetch_assoc()) {
        $wills[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'user' => $user,
        'assets' => $assets,
        'beneficiaries' => $beneficiaries,
        'wills' => $wills
    ]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid action']);
$conn->close();
?>