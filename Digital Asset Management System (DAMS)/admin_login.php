<?php
session_start();
require_once 'config.php';

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

$conn = getConnection();

// Get statistics
$stats = [];

$result = $conn->query("SELECT COUNT(*) as count FROM users");
$stats['total_users'] = $result->fetch_assoc()['count'];

$result = $conn->query("SELECT COUNT(*) as count FROM assets");
$stats['total_assets'] = $result->fetch_assoc()['count'];

$result = $conn->query("SELECT COUNT(*) as count FROM beneficiaries");
$stats['total_beneficiaries'] = $result->fetch_assoc()['count'];

$result = $conn->query("SELECT COUNT(*) as count FROM will_documents");
$stats['total_wills'] = $result->fetch_assoc()['count'];

$result = $conn->query("SELECT SUM(value) as total FROM assets");
$stats['total_value'] = $result->fetch_assoc()['total'] ?? 0;

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAIS | Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #05070c;
            color: #f0f3fa;
            padding: 2rem;
        }
        .container { max-width: 1400px; margin: 0 auto; }
        h1 { margin-bottom: 2rem; }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: rgba(17,20,31,0.6);
            border-radius: 20px;
            padding: 1.5rem;
            border: 1px solid rgba(45,212,191,0.3);
            text-align: center;
        }
        .stat-card .value {
            font-size: 2rem;
            font-weight: 700;
            color: #2dd4bf;
        }
        .btn-logout {
            background: rgba(239,68,68,0.2);
            color: #ef4444;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-shield-alt"></i> DAIS Admin Dashboard</h1>
            <a href="admin_logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Users</h3>
                <div class="value"><?php echo $stats['total_users']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Assets</h3>
                <div class="value"><?php echo $stats['total_assets']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Beneficiaries</h3>
                <div class="value"><?php echo $stats['total_beneficiaries']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Will Documents</h3>
                <div class="value"><?php echo $stats['total_wills']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Asset Value</h3>
                <div class="value">$<?php echo number_format($stats['total_value'], 2); ?></div>
            </div>
        </div>
        
        <div style="background: rgba(17,20,31,0.6); border-radius: 20px; padding: 1.5rem;">
            <h3>Welcome to Admin Panel</h3>
            <p>Use the links below to manage:</p>
            <ul style="margin-top: 1rem; list-style: none;">
                <li><a href="admin_dashboard_full.php?section=users" style="color: #2dd4bf;">Manage Users</a></li>
                <li><a href="admin_dashboard_full.php?section=assets" style="color: #2dd4bf;">Manage Assets</a></li>
                <li><a href="admin_dashboard_full.php?section=beneficiaries" style="color: #2dd4bf;">Manage Beneficiaries</a></li>
                <li><a href="admin_dashboard_full.php?section=wills" style="color: #2dd4bf;">Manage Wills</a></li>
            </ul>
        </div>
    </div>
</body>
</html>