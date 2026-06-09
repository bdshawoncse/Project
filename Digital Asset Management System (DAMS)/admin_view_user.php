<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

$userId = intval($_GET['id'] ?? 0);
if (!$userId) {
    header('Location: admin_dashboard.php');
    exit;
}

$conn = getConnection();

// Get user data
$userSql = "SELECT * FROM users WHERE id = $userId";
$userResult = $conn->query($userSql);
$user = $userResult->fetch_assoc();

if (!$user) {
    header('Location: admin_dashboard.php');
    exit;
}

// Get assets
$assets = $conn->query("SELECT * FROM assets WHERE owner_id = $userId");
// Get beneficiaries
$beneficiaries = $conn->query("SELECT * FROM beneficiaries WHERE user_id = $userId");
// Get wills
$wills = $conn->query("SELECT * FROM will_documents WHERE owner_id = $userId");

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View User - <?php echo htmlspecialchars($user['name']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
        .header {
            background: rgba(17,20,31,0.6);
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(45,212,191,0.3);
        }
        .panel {
            background: rgba(17,20,31,0.6);
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.06);
            overflow: hidden;
            margin-bottom: 1.5rem;
        }
        .panel-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            background: rgba(45,212,191,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 0.75rem 1rem;
            text-align: left;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        th { color: #6a728f; font-size: 0.75rem; text-transform: uppercase; }
        .btn-back {
            background: linear-gradient(135deg, #2dd4bf, #3b82f6);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            display: inline-block;
        }
        .status-badge {
            display: inline-flex;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.7rem;
            background: rgba(16,185,129,0.15);
            color: #10b981;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2><i class="fas fa-user-circle"></i> User Details: <?php echo htmlspecialchars($user['name']); ?></h2>
            <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($user['email']); ?></p>
            <a href="admin_dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </div>

        <div class="panel">
            <div class="panel-header"><h3><i class="fas fa-coins"></i> Assets (<?php echo $assets->num_rows; ?>)</h3></div>
            <div class="table-container" style="overflow-x: auto;">
                <table>
                    <thead><tr><th>ID</th><th>Name</th><th>Type</th><th>Value</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php while($asset = $assets->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $asset['id']; ?></td>
                            <td><?php echo htmlspecialchars($asset['name']); ?></td>
                            <td><?php echo htmlspecialchars($asset['type']); ?></td>
                            <td>$<?php echo number_format($asset['value'], 2); ?></td>
                            <td><span class="status-badge"><?php echo $asset['status']; ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if($assets->num_rows == 0): ?>
                        <tr><td colspan="5" style="text-align:center;">No assets found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header"><h3><i class="fas fa-user-friends"></i> Beneficiaries (<?php echo $beneficiaries->num_rows; ?>)</h3></div>
            <div class="table-container" style="overflow-x: auto;">
                <table>
                    <thead><tr><th>ID</th><th>Name</th><th>Relationship</th><th>Allocation %</th><th>Email</th><th>Phone</th></tr></thead>
                    <tbody>
                        <?php while($ben = $beneficiaries->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $ben['beneficiary_id']; ?></td>
                            <td><?php echo htmlspecialchars($ben['name']); ?></td>
                            <td><?php echo htmlspecialchars($ben['relationship']); ?></td>
                            <td><?php echo $ben['allocation_percentage']; ?>%</td>
                            <td><?php echo htmlspecialchars($ben['email'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($ben['phone'] ?? '-'); ?></td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if($beneficiaries->num_rows == 0): ?>
                        <tr><td colspan="6" style="text-align:center;">No beneficiaries found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header"><h3><i class="fas fa-file-contract"></i> Will Documents (<?php echo $wills->num_rows; ?>)</h3></div>
            <div class="table-container" style="overflow-x: auto;">
                <table>
                    <thead><tr><th>ID</th><th>Title</th><th>Type</th><th>Status</th><th>Updated</th></tr></thead>
                    <tbody>
                        <?php while($will = $wills->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $will['will_id']; ?></td>
                            <td><?php echo htmlspecialchars($will['title']); ?></td>
                            <td><?php echo htmlspecialchars($will['type']); ?></td>
                            <td><span class="status-badge"><?php echo $will['verification_status']; ?></span></td>
                            <td><?php echo $will['updated_at']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if($wills->num_rows == 0): ?>
                        <tr><td colspan="5" style="text-align:center;">No will documents found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>