<?php
session_start();
require_once 'config.php';

// Check if admin is logged in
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

// Get recent users (no created_at column)
$recentUsers = $conn->query("SELECT id, name, email FROM users ORDER BY id DESC LIMIT 5");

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
        }
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100%;
            background: rgba(17, 20, 31, 0.95);
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(255, 255, 255, 0.06);
            padding: 1.5rem;
            overflow-y: auto;
        }
        .main-content {
            margin-left: 280px;
            padding: 1.5rem;
        }
        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #2dd4bf, #3b82f6);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 2rem;
            text-align: center;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            padding: 0.875rem 1rem;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 0.5rem;
            color: #9aa4bf;
        }
        .nav-item:hover, .nav-item.active {
            background: linear-gradient(135deg, rgba(45,212,191,0.15), rgba(59,130,246,0.1));
            color: #2dd4bf;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: rgba(17, 20, 31, 0.6);
            border-radius: 20px;
            padding: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.06);
        }
        .stat-card h3 {
            font-size: 0.85rem;
            color: #6a728f;
            margin-bottom: 0.5rem;
        }
        .stat-card .value {
            font-size: 2rem;
            font-weight: 700;
            color: #2dd4bf;
        }
        .panel {
            background: rgba(17, 20, 31, 0.6);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.06);
            overflow: hidden;
            margin-bottom: 1.5rem;
        }
        .panel-header {
            padding: 1.2rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }
        th {
            color: #6a728f;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
        }
        .btn-icon {
            background: none;
            border: none;
            color: #6a728f;
            cursor: pointer;
            padding: 0.25rem 0.5rem;
            font-size: 1rem;
            transition: color 0.3s;
        }
        .btn-icon:hover { color: #2dd4bf; }
        .btn-danger:hover { color: #ef4444; }
        .user-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: rgba(45,212,191,0.1);
            border-radius: 12px;
        }
        .logout-btn {
            background: rgba(239,68,68,0.2);
            color: #ef4444;
            border: 1px solid rgba(239,68,68,0.3);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.85rem;
        }
        .content-section {
            display: none;
        }
        .content-section.active-section {
            display: block;
        }
        .btn-save {
            background: linear-gradient(135deg, #2dd4bf, #3b82f6);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            color: white;
            cursor: pointer;
        }
        @media (max-width: 768px) {
            .sidebar { width: 80px; padding: 1rem; }
            .sidebar .nav-item span { display: none; }
            .main-content { margin-left: 80px; }
            .logo { font-size: 0; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">DAIS Admin</div>
        <nav>
            <div class="nav-item active" data-section="dashboard">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </div>
            <div class="nav-item" data-section="users">
                <i class="fas fa-users"></i> <span>Users</span>
            </div>
            <div class="nav-item" data-section="assets">
                <i class="fas fa-coins"></i> <span>Assets</span>
            </div>
            <div class="nav-item" data-section="beneficiaries">
                <i class="fas fa-user-friends"></i> <span>Beneficiaries</span>
            </div>
            <div class="nav-item" data-section="wills">
                <i class="fas fa-file-contract"></i> <span>Wills</span>
            </div>
        </nav>
    </div>

    <div class="main-content">
        <div class="user-info">
            <div>
                <i class="fas fa-user-shield"></i> 
                <strong><?php echo htmlspecialchars($_SESSION['admin_name'] ?? $_SESSION['admin_username']); ?></strong>
                <span style="color:#6a728f; font-size:0.8rem;"> (<?php echo $_SESSION['admin_role']; ?>)</span>
            </div>
            <a href="admin_logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>

        <!-- Dashboard Section -->
        <div id="dashboardSection" class="content-section active-section">
            <div class="stats-grid">
                <div class="stat-card">
                    <h3><i class="fas fa-users"></i> Total Users</h3>
                    <div class="value"><?php echo $stats['total_users']; ?></div>
                </div>
                <div class="stat-card">
                    <h3><i class="fas fa-coins"></i> Total Assets</h3>
                    <div class="value"><?php echo $stats['total_assets']; ?></div>
                </div>
                <div class="stat-card">
                    <h3><i class="fas fa-user-friends"></i> Beneficiaries</h3>
                    <div class="value"><?php echo $stats['total_beneficiaries']; ?></div>
                </div>
                <div class="stat-card">
                    <h3><i class="fas fa-file-contract"></i> Will Documents</h3>
                    <div class="value"><?php echo $stats['total_wills']; ?></div>
                </div>
                <div class="stat-card">
                    <h3><i class="fas fa-dollar-sign"></i> Total Asset Value</h3>
                    <div class="value">$<?php echo number_format($stats['total_value'], 2); ?></div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <h3><i class="fas fa-clock"></i> Recent Users</h3>
                    <button class="btn-save" onclick="loadUsers()"><i class="fas fa-sync-alt"></i> Refresh</button>
                </div>
                <div class="table-container" style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr><th>ID</th><th>Name</th><th>Email</th></tr>
                        </thead>
                        <tbody>
                            <?php while($user = $recentUsers->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Users Section -->
        <div id="usersSection" class="content-section">
            <div class="panel">
                <div class="panel-header">
                    <h3><i class="fas fa-users"></i> All Users</h3>
                    <button class="btn-save" onclick="loadUsers()"><i class="fas fa-sync-alt"></i> Refresh</button>
                </div>
                <div class="table-container" style="overflow-x: auto;">
                    <table id="usersTable">
                        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr></thead>
                        <tbody id="usersTableBody"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Assets Section -->
        <div id="assetsSection" class="content-section">
            <div class="panel">
                <div class="panel-header">
                    <h3><i class="fas fa-coins"></i> All Assets</h3>
                    <button class="btn-save" onclick="loadAssets()"><i class="fas fa-sync-alt"></i> Refresh</button>
                </div>
                <div class="table-container" style="overflow-x: auto;">
                    <table id="assetsTable">
                        <thead><tr><th>ID</th><th>Owner</th><th>Asset Name</th><th>Type</th><th>Value</th><th>Status</th><th>Actions</th></tr></thead>
                        <tbody id="assetsTableBody"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Beneficiaries Section -->
        <div id="beneficiariesSection" class="content-section">
            <div class="panel">
                <div class="panel-header">
                    <h3><i class="fas fa-user-friends"></i> All Beneficiaries</h3>
                    <button class="btn-save" onclick="loadBeneficiaries()"><i class="fas fa-sync-alt"></i> Refresh</button>
                </div>
                <div class="table-container" style="overflow-x: auto;">
                    <table id="beneficiariesTable">
                        <thead><tr><th>ID</th><th>Owner</th><th>Beneficiary</th><th>Relationship</th><th>Allocation %</th><th>Actions</th></tr></thead>
                        <tbody id="beneficiariesTableBody"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Wills Section -->
        <div id="willsSection" class="content-section">
            <div class="panel">
                <div class="panel-header">
                    <h3><i class="fas fa-file-contract"></i> All Will Documents</h3>
                    <button class="btn-save" onclick="loadWills()"><i class="fas fa-sync-alt"></i> Refresh</button>
                </div>
                <div class="table-container" style="overflow-x: auto;">
                    <table id="willsTable">
                        <thead><tr><th>ID</th><th>Owner</th><th>Title</th><th>Type</th><th>Status</th><th>Actions</th></tr></thead>
                        <tbody id="willsTableBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }

        function showSection(sectionId) {
            document.querySelectorAll('.content-section').forEach(s => s.classList.remove('active-section'));
            document.getElementById(sectionId + 'Section').classList.add('active-section');
            document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
            event.target.closest('.nav-item').classList.add('active');
        }

        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', (e) => {
                const section = item.dataset.section;
                document.querySelectorAll('.content-section').forEach(s => s.classList.remove('active-section'));
                document.getElementById(section + 'Section').classList.add('active-section');
                document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
                item.classList.add('active');
                
                if (section === 'users') loadUsers();
                if (section === 'assets') loadAssets();
                if (section === 'beneficiaries') loadBeneficiaries();
                if (section === 'wills') loadWills();
            });
        });

        async function loadUsers() {
            const response = await fetch('admin_api.php?action=getUsers');
            const data = await response.json();
            if (data.success) {
                const tbody = document.getElementById('usersTableBody');
                tbody.innerHTML = data.users.map(user => `
                    <tr>
                        <td>${user.id}</td>
                        <td>${escapeHtml(user.name)}</td>
                        <td>${escapeHtml(user.email)}</td>
                        <td>
                            <button class="btn-icon btn-danger" onclick="deleteUser(${user.id}, '${escapeHtml(user.name)}')"><i class="fas fa-trash"></i> Delete</button>
                        </td>
                    </tr>
                `).join('');
            }
        }

        async function loadAssets() {
            const response = await fetch('admin_api.php?action=getAssets');
            const data = await response.json();
            if (data.success) {
                const tbody = document.getElementById('assetsTableBody');
                tbody.innerHTML = data.assets.map(asset => `
                    <tr>
                        <td>${asset.id}</td>
                        <td>${escapeHtml(asset.owner_name || 'Unknown')}</td>
                        <td>${escapeHtml(asset.name)}</td>
                        <td>${escapeHtml(asset.type)}</td>
                        <td>$${parseFloat(asset.value).toLocaleString()}</td>
                        <td>${asset.status}</td>
                        <td>
                            <button class="btn-icon btn-danger" onclick="deleteAsset(${asset.id}, '${escapeHtml(asset.name)}')"><i class="fas fa-trash"></i> Delete</button>
                        </td>
                    </tr>
                `).join('');
            }
        }

        async function loadBeneficiaries() {
            const response = await fetch('admin_api.php?action=getBeneficiaries');
            const data = await response.json();
            if (data.success) {
                const tbody = document.getElementById('beneficiariesTableBody');
                tbody.innerHTML = data.beneficiaries.map(b => `
                    <tr>
                        <td>${b.id}</td>
                        <td>${escapeHtml(b.owner_name || 'Unknown')}</td>
                        <td>${escapeHtml(b.name)}</td>
                        <td>${escapeHtml(b.relationship)}</td>
                        <td>${b.allocation_percentage}%</td>
                        <td>
                            <button class="btn-icon btn-danger" onclick="deleteBeneficiary(${b.id}, '${escapeHtml(b.name)}')"><i class="fas fa-trash"></i> Delete</button>
                        </td>
                    </tr>
                `).join('');
            }
        }

        async function loadWills() {
            const response = await fetch('admin_api.php?action=getWills');
            const data = await response.json();
            if (data.success) {
                const tbody = document.getElementById('willsTableBody');
                tbody.innerHTML = data.wills.map(w => `
                    <tr>
                        <td>${w.id}</td>
                        <td>${escapeHtml(w.owner_name || 'Unknown')}</td>
                        <td>${escapeHtml(w.title)}</td>
                        <td>${escapeHtml(w.type)}</td>
                        <td>${w.verification_status}</td>
                        <td>
                            <button class="btn-icon btn-danger" onclick="deleteWill(${w.id}, '${escapeHtml(w.title)}')"><i class="fas fa-trash"></i> Delete</button>
                        </td>
                    </tr>
                `).join('');
            }
        }

        async function deleteUser(id, name) {
            if (confirm(`Delete user "${name}" and ALL their data? This cannot be undone!`)) {
                const response = await fetch('admin_api.php?action=deleteUser&id=' + id);
                const result = await response.json();
                if (result.success) {
                    alert('User deleted successfully');
                    loadUsers();
                    location.reload();
                } else {
                    alert('Error: ' + result.message);
                }
            }
        }

        async function deleteAsset(id, name) {
            if (confirm(`Delete asset "${name}"?`)) {
                const response = await fetch('admin_api.php?action=deleteAsset&id=' + id);
                const result = await response.json();
                if (result.success) {
                    alert('Asset deleted successfully');
                    loadAssets();
                } else {
                    alert('Error: ' + result.message);
                }
            }
        }

        async function deleteBeneficiary(id, name) {
            if (confirm(`Delete beneficiary "${name}"?`)) {
                const response = await fetch('admin_api.php?action=deleteBeneficiary&id=' + id);
                const result = await response.json();
                if (result.success) {
                    alert('Beneficiary deleted successfully');
                    loadBeneficiaries();
                } else {
                    alert('Error: ' + result.message);
                }
            }
        }

        async function deleteWill(id, title) {
            if (confirm(`Delete will document "${title}"?`)) {
                const response = await fetch('admin_api.php?action=deleteWill&id=' + id);
                const result = await response.json();
                if (result.success) {
                    alert('Will document deleted successfully');
                    loadWills();
                } else {
                    alert('Error: ' + result.message);
                }
            }
        }

        // Initial loads
        loadUsers();
        loadAssets();
        loadBeneficiaries();
        loadWills();
    </script>
</body>
</html>