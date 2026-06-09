<?php
// user-dashboard.php - Protected Dashboard with Timer & Inheritance Features
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

require_once 'config.php';

// Get user data from database
$user = getUserById($_SESSION['user_id']);
if (!$user) {
    session_destroy();
    header('Location: index.php');
    exit;
}
$userName = $user['name'];
$userEmail = $user['email'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>DAIS | Digital Legacy Vault - Timer & Inheritance</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --bg-primary: #05070c;
            --bg-elevated: #0c0f1a;
            --bg-card: #11141f;
            --border-subtle: rgba(255, 255, 255, 0.06);
            --border-medium: rgba(255, 255, 255, 0.12);
            --text-primary: #f0f3fa;
            --text-secondary: #9aa4bf;
            --text-muted: #6a728f;
            --accent-cyan: #2dd4bf;
            --accent-blue: #3b82f6;
            --accent-violet: #8b5cf6;
            --accent-gradient: linear-gradient(135deg, #2dd4bf 0%, #3b82f6 50%, #8b5cf6 100%);
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --radius-xl: 28px;
            --radius-lg: 20px;
            --radius-md: 16px;
        }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            line-height: 1.5;
            min-height: 100vh;
        }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--bg-elevated); border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: var(--accent-cyan); border-radius: 10px; }

        .container { max-width: 1600px; margin: 0 auto; padding: 1.5rem; }

        /* Header */
        .header {
            background: rgba(5, 7, 12, 0.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-subtle);
            padding: 1rem 0;
            margin-bottom: 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1600px;
            margin: 0 auto;
            padding: 0 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: var(--accent-gradient);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 8px 20px rgba(45, 212, 191, 0.25);
        }

        .logo span {
            background: linear-gradient(120deg, #fff, var(--accent-cyan));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem 1.2rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 2rem;
            cursor: pointer;
            border: 1px solid var(--border-subtle);
            transition: all 0.3s ease;
        }
        .user-profile:hover { background: rgba(45, 212, 191, 0.1); border-color: var(--accent-cyan); }

        /* Layout */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 2rem;
            min-height: calc(100vh - 120px);
        }

        /* Sidebar */
        .sidebar {
            background: rgba(17, 20, 31, 0.7);
            backdrop-filter: blur(12px);
            border-radius: var(--radius-xl);
            padding: 1.5rem;
            border: 1px solid var(--border-subtle);
            position: sticky;
            top: 5rem;
        }

        .sidebar-title {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 1.5rem;
            color: var(--text-muted);
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-subtle);
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            padding: 0.875rem 1rem;
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin-bottom: 0.5rem;
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
        }

        .nav-item:hover, .nav-item.active {
            background: linear-gradient(135deg, rgba(45, 212, 191, 0.15), rgba(59, 130, 246, 0.1));
            color: var(--accent-cyan);
            transform: translateX(4px);
            border-left: 2px solid var(--accent-cyan);
        }

        .notification-badge {
            background: var(--danger);
            color: white;
            font-size: 0.7rem;
            padding: 0.2rem 0.5rem;
            border-radius: 1rem;
            margin-left: auto;
        }

        .content-section {
            display: none;
            animation: fadeIn 0.3s ease;
        }
        .content-section.active-section { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        /* Timer Card */
        .timer-card {
            background: linear-gradient(135deg, rgba(45,212,191,0.08), rgba(59,130,246,0.05));
            border-radius: var(--radius-xl);
            padding: 1.8rem;
            border: 1px solid var(--border-medium);
            margin-bottom: 2rem;
            backdrop-filter: blur(4px);
        }

        .timer-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .timer-display {
            font-family: 'Inter', monospace;
            font-size: 3rem;
            font-weight: 800;
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: 4px;
        }

        .timer-controls {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            align-items: center;
            margin-bottom: 1rem;
        }

        .input-group {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background: rgba(0,0,0,0.4);
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            border: 1px solid var(--border-subtle);
        }

        .input-group label { font-size: 0.8rem; font-weight: 500; color: var(--text-secondary); }
        .input-group input {
            background: transparent;
            border: none;
            color: var(--accent-cyan);
            font-weight: 600;
            font-size: 1rem;
            width: 70px;
            outline: none;
            text-align: center;
        }
        .email-group { flex: 1; min-width: 240px; }
        .email-group input {
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border-subtle);
            border-radius: 2rem;
            padding: 0.6rem 1rem;
            color: white;
        }

        .btn {
            padding: 0.625rem 1.25rem;
            border-radius: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.625rem;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        .btn-primary { background: var(--accent-gradient); color: white; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); }
        .btn-primary:hover { transform: translateY(-2px); }
        .btn-secondary { background: rgba(255, 255, 255, 0.05); color: var(--text-secondary); border: 1px solid var(--border-subtle); }
        .btn-secondary:hover { background: rgba(45, 212, 191, 0.1); border-color: var(--accent-cyan); color: var(--accent-cyan); }
        .btn-danger { background: linear-gradient(135deg, var(--danger), #dc2626); color: white; }
        .btn-success { background: var(--success); color: white; }

        .warning-badge {
            background: rgba(239,68,68,0.2);
            border-left: 4px solid var(--danger);
            padding: 0.8rem;
            border-radius: 1rem;
            margin-top: 1rem;
            font-size: 0.85rem;
        }

        /* Panels */
        .panel {
            background: rgba(17, 20, 31, 0.6);
            backdrop-filter: blur(8px);
            border-radius: var(--radius-xl);
            border: 1px solid var(--border-subtle);
            overflow: hidden;
            margin-bottom: 1.5rem;
        }
        .panel-header {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .panel-title { font-size: 1.25rem; font-weight: 700; display: flex; align-items: center; gap: 0.75rem; }
        .panel-title i { color: var(--accent-cyan); }
        .panel-actions { display: flex; gap: 0.75rem; }

        .table-container { overflow-x: auto; padding: 0 0.5rem; }
        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        th {
            background: rgba(0, 0, 0, 0.3);
            color: var(--text-secondary);
            padding: 1rem 1.25rem;
            font-weight: 600;
            text-align: left;
            font-size: 0.75rem;
            text-transform: uppercase;
            border-bottom: 1px solid var(--border-subtle);
        }
        td {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border-subtle);
            vertical-align: middle;
            color: var(--text-secondary);
            transition: background 0.2s ease;
        }
        tr:hover td { background: rgba(45, 212, 191, 0.05); }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.375rem 0.875rem;
            border-radius: 2rem;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-active { background: rgba(16, 185, 129, 0.15); color: var(--success); border: 1px solid rgba(16, 185, 129, 0.3); }
        .status-pending { background: rgba(245, 158, 11, 0.15); color: var(--warning); border: 1px solid rgba(245, 158, 11, 0.3); }
        .status-read { background: rgba(107, 114, 128, 0.15); color: var(--text-muted); border: 1px solid rgba(107, 114, 128, 0.3); }
        .status-unread { background: rgba(59, 130, 246, 0.15); color: var(--info); border: 1px solid rgba(59, 130, 246, 0.3); }
        .value-highlight { font-weight: 700; color: var(--accent-cyan); }

        .action-buttons { display: flex; gap: 0.5rem; flex-wrap: wrap; }
        .action-btn {
            padding: 0.5rem 0.875rem;
            border-radius: 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
        }
        .action-delete { background: rgba(239, 68, 68, 0.15); color: var(--danger); border: 1px solid rgba(239, 68, 68, 0.3); }
        .action-delete:hover { background: var(--danger); color: white; transform: translateY(-1px); }
        .action-read { background: rgba(16, 185, 129, 0.15); color: var(--success); border: 1px solid rgba(16, 185, 129, 0.3); }
        .action-read:hover { background: var(--success); color: white; }

        .progress-bar { width: 100%; height: 6px; background: rgba(255, 255, 255, 0.1); border-radius: 3px; overflow: hidden; margin-top: 0.5rem; }
        .progress-fill { height: 100%; background: var(--accent-gradient); border-radius: 3px; transition: width 0.5s ease; }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(12px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        .modal.active { display: flex; }
        .modal-content {
            background: var(--bg-elevated);
            border-radius: var(--radius-xl);
            padding: 2rem;
            max-width: 550px;
            width: 90%;
            border: 1px solid var(--accent-cyan);
            text-align: center;
        }
        .modal-actions { display: flex; gap: 1rem; justify-content: center; margin-top: 1.5rem; }

        .form-group {
            margin-bottom: 1.5rem;
            text-align: left;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-secondary);
            font-size: 0.85rem;
            font-weight: 500;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid var(--border-subtle);
            border-radius: 0.75rem;
            color: var(--text-primary);
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            border-color: var(--accent-cyan);
        }

        .asset-info-text {
            max-width: 250px;
            font-size: 0.8rem;
            color: var(--text-secondary);
            line-height: 1.4;
            white-space: normal;
            word-break: break-word;
        }

        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--border-subtle);
        }
        .summary-card {
            background: rgba(45,212,191,0.1);
            border-radius: 1rem;
            padding: 1rem;
            text-align: center;
        }
        .summary-card i {
            font-size: 1.5rem;
            color: var(--accent-cyan);
        }
        .summary-card p:first-of-type {
            font-size: 0.7rem;
            color: var(--text-muted);
            margin-top: 0.5rem;
        }
        .summary-card .summary-value {
            font-size: 1.5rem;
            font-weight: 700;
        }
        .assets-breakdown {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            padding: 1.5rem 2rem;
        }
        .asset-card {
            background: rgba(255,255,255,0.05);
            border-radius: 1rem;
            padding: 1rem;
            min-width: 200px;
            flex: 1;
        }
        .asset-card strong {
            color: var(--accent-cyan);
        }

        @media (max-width: 1024px) { .dashboard-grid { grid-template-columns: 1fr; } }
        @media (max-width: 768px) { .timer-controls { flex-direction: column; align-items: stretch; } .input-group { justify-content: space-between; } }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo"><div class="logo-icon"><i class="fas fa-hourglass-half"></i></div><span>DAIS | Legacy Vault</span></div>
            <div class="header-actions">
                <div class="user-profile" id="userProfile">
                    <i class="fas fa-user-circle" style="font-size: 2rem; color: var(--accent-cyan);"></i>
                    <div>
                        <strong><?php echo htmlspecialchars($userName); ?></strong>
                        <p style="font-size: 0.7rem; color: var(--text-muted); margin: 0;"><?php echo htmlspecialchars($userEmail); ?></p>
                    </div>
                </div>
                <button class="btn btn-danger" id="logoutBtn"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="dashboard-grid">
            <aside class="sidebar">
                <h3 class="sidebar-title"><i class="fas fa-compass"></i> My Dashboard</h3>
                <a href="#" class="nav-item active" data-section="timer"><i class="fas fa-hourglass-start"></i> Legacy Timer</a>
                <a href="#" class="nav-item" data-section="assets"><i class="fas fa-coins"></i> My Assets</a>
                <a href="#" class="nav-item" data-section="beneficiaries"><i class="fas fa-user-friends"></i> Beneficiaries</a>
                <a href="#" class="nav-item" data-section="will"><i class="fas fa-file-contract"></i> My Will</a>
                <a href="#" class="nav-item" data-section="distributions"><i class="fas fa-exchange-alt"></i> Distributions</a>
                <a href="#" class="nav-item" data-section="notifications">
                    <i class="fas fa-bell"></i> Notifications 
                    <span class="notification-badge" id="notificationBadge">0</span>
                </a>
            </aside>

            <main class="content">
                <!-- TIMER SECTION -->
                <div id="timerSection" class="content-section active-section">
                    <div class="timer-card">
                        <div class="timer-header"><h2><i class="fas fa-shield-alt"></i> Digital Inheritance Timer</h2><div class="timer-display" id="liveTimerDisplay">00:00:00</div></div>
                        <div class="timer-controls">
                            <div class="input-group"><label>Hours</label><input type="number" id="hoursInput" min="0" max="720" value="0" step="1"></div>
                            <div class="input-group"><label>Minutes</label><input type="number" id="minutesInput" min="0" max="59" value="5" step="1"></div>
                            <div class="input-group"><label>Seconds</label><input type="number" id="secondsInput" min="0" max="59" value="0" step="1"></div>
                            <div class="input-group email-group"><label><i class="fas fa-envelope"></i> Emergency Email</label><input type="email" id="alertEmailInput" placeholder="guardian@example.com" value="emergency@legacy-alert.com"></div>
                            <button class="btn btn-primary" id="startTimerBtn"><i class="fas fa-play"></i> Set & Start</button>
                            <button class="btn btn-secondary" id="resetTimerBtn"><i class="fas fa-redo-alt"></i> Reset</button>
                        </div>
                        <div class="warning-badge" id="timerStatusMsg"><i class="fas fa-info-circle"></i> No active timer. Set duration + emergency email, then START. If you do NOT login before timer expires, your full profile + assets will be sent to that email.</div>
                    </div>
                    <div class="panel"><div class="panel-header"><div class="panel-title"><i class="fas fa-history"></i> Active Protection Status</div></div>
                    <div class="table-container">
                        </table>
                            <thead>
                                <tr><th>Timer Target</th><th>Emergency Email</th><th>Status</th><th>Last Activity</th></tr>
                            </thead>
                            <tbody id="timerStatusRow">
                                <tr><td colspan="4" style="text-align:center;">No active timer</span></span></td></tr>
                            </tbody>
                        </table>
                    </div></div>
                </div>

                <!-- Assets Section -->
                <div id="assetsSection" class="content-section">
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-coins"></i> My Digital Assets <span class="status-badge status-active" id="assetCountBadge">0 Total</span></div>
                            <div class="panel-actions">
                                <button class="btn btn-primary" id="addAssetBtn"><i class="fas fa-plus"></i> Update Asset</button>
                                <button class="btn btn-secondary" id="refreshAssetsBtn"><i class="fas fa-sync-alt"></i> Refresh</button>
                            </div>
                        </div>
                        <div class="table-container">
                            <table id="assetsTable">
                                <thead><tr><th>Asset Name</th><th>Type</th><th>Information</th><th>Value (USD)</th><th>Status</th><th>Actions</th></tr></thead>
                                <tbody id="assetsTableBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Beneficiaries Section -->
                <div id="beneficiariesSection" class="content-section">
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-user-friends"></i> My Beneficiaries</div>
                            <div class="panel-actions"><button class="btn btn-primary" id="addBeneficiaryBtn"><i class="fas fa-plus"></i> Update Beneficiary</button></div>
                        </div>
                        <div class="table-container">
                            <table id="beneficiariesTable">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Relationship</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Allocation %</th>
                                        <th>Assets Assigned</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="beneficiariesTableBody"></tbody>
                            </table>
                            <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--border-subtle);">
                                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                                    <span style="color: var(--text-muted); font-size: 0.8rem;"><i class="fas fa-chart-pie"></i> Total Allocation: <span id="totalAllocation">0</span>%</span>
                                    <div class="progress-bar" style="width: 200px;"><div class="progress-fill" id="allocationFill" style="width: 0%"></div></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Will Section -->
                <div id="willSection" class="content-section">
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-file-contract"></i> My Will Documents <span class="status-badge status-active" id="willCountBadge">0 Total</span></div>
                            <div class="panel-actions">
                                <button class="btn btn-primary" id="addWillBtn"><i class="fas fa-plus"></i> Update Will</button>
                                <button class="btn btn-secondary" id="refreshWillsBtn"><i class="fas fa-sync-alt"></i> Refresh</button>
                            </div>
                        </div>
                        <div class="table-container">
                            <table id="willsTable">
                                <thead><tr><th>Title</th><th>Type</th><th>Description</th><th>Last Updated</th><th>Status</th><th>Actions</th></tr></thead>
                                <tbody id="willsTableBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Distributions Section -->
                <div id="distributionsSection" class="content-section">
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-exchange-alt"></i> Inheritance Distributions <span class="status-badge status-active" id="distributionCountBadge">0 Beneficiaries</span></div>
                            <div class="panel-actions">
                                <button class="btn btn-secondary" id="refreshDistributionsBtn"><i class="fas fa-sync-alt"></i> Refresh</button>
                                <button class="btn btn-primary" id="exportDistributionsBtn"><i class="fas fa-download"></i> Export Report</button>
                            </div>
                        </div>
                        
                        <div class="summary-cards">
                            <div class="summary-card">
                                <i class="fas fa-coins"></i>
                                <p>Total Assets Value</p>
                                <p class="summary-value" id="summaryTotalValue">$0</p>
                            </div>
                            <div class="summary-card">
                                <i class="fas fa-chart-pie"></i>
                                <p>Total Beneficiaries</p>
                                <p class="summary-value" id="summaryBeneficiaryCount">0</p>
                            </div>
                            <div class="summary-card">
                                <i class="fas fa-percent"></i>
                                <p>Allocation Complete</p>
                                <p class="summary-value" id="summaryAllocationPercent">0%</p>
                            </div>
                            <div class="summary-card">
                                <i class="fas fa-file-contract"></i>
                                <p>Total Assets Count</p>
                                <p class="summary-value" id="summaryAssetCount">0</p>
                            </div>
                        </div>
                        
                        <div class="table-container">
                            <table id="distributionsTable">
                                <thead>
                                    <tr>
                                        <th>Beneficiary</th>
                                        <th>Relationship</th>
                                        <th>Allocation %</th>
                                        <th>Allocated Amount</th>
                                        <th>Assets Assigned</th>
                                        <th>Contact</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="distributionsTableBody"></tbody>
                            </table>
                        </div>
                        
                        <div style="padding: 1.5rem 2rem; border-top: 1px solid var(--border-subtle);">
                            <h4 style="margin-bottom: 1rem; color: var(--accent-cyan);">
                                <i class="fas fa-list-ul"></i> Assets Breakdown
                            </h4>
                            <div id="assetsBreakdownContainer" class="assets-breakdown"></div>
                        </div>
                    </div>
                </div>

                <!-- Notifications Section -->
                <div id="notificationsSection" class="content-section">
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-bell"></i> Notifications</div>
                            <div class="panel-actions">
                                <button class="btn btn-success" id="markAllReadBtn"><i class="fas fa-check-double"></i> Mark All Read</button>
                                <button class="btn btn-secondary" id="refreshNotificationsBtn"><i class="fas fa-sync-alt"></i> Refresh</button>
                            </div>
                        </div>
                        <div class="table-container">
                            <table id="notificationsTable">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Message</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="notificationsTableBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modals -->
    <div id="addAssetModal" class="modal">
        <div class="modal-content" style="max-width: 550px;">
            <i class="fas fa-plus-circle" style="font-size: 2.5rem; color: var(--accent-cyan); margin-bottom: 0.5rem;"></i>
            <h3>Add New Asset</h3>
            <div style="margin: 1.5rem 0;">
                <div class="form-group">
                    <label>Asset Name</label>
                    <input type="text" id="assetNameInput" placeholder="e.g., Bitcoin Wallet, Real Estate Property">
                </div>
                <div class="form-group">
                    <label>Asset Type</label>
                    <select id="assetTypeSelect">
                        <option value="Cryptocurrency">Cryptocurrency</option>
                        <option value="Real Estate">Real Estate</option>
                        <option value="Securities">Securities</option>
                        <option value="Intellectual Property">Intellectual Property</option>
                        <option value="Precious Metals">Precious Metals</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Information</label>
                    <textarea id="assetInfoInput" placeholder="e.g., Wallet address, Property location, etc." rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>Value (USD)</label>
                    <input type="number" id="assetValueInput" placeholder="0.00" step="any">
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select id="assetStatusSelect">
                        <option value="Verified">Verified</option>
                        <option value="Pending">Pending</option>
                    </select>
                </div>
            </div>
            <div class="modal-actions">
                <button class="btn btn-secondary" id="cancelAddAssetBtn">Cancel</button>
                <button class="btn btn-primary" id="saveAssetBtn"><i class="fas fa-save"></i> Save Asset</button>
            </div>
        </div>
    </div>

    <div id="willModal" class="modal">
        <div class="modal-content" style="max-width: 550px;">
            <i class="fas fa-file-contract" style="font-size: 2.5rem; color: var(--accent-cyan); margin-bottom: 0.5rem;"></i>
            <h3 id="willModalTitle">Add Will Document</h3>
            <div style="margin: 1.5rem 0;">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" id="willTitleInput" placeholder="e.g., Last Will and Testament">
                </div>
                <div class="form-group">
                    <label>Type</label>
                    <select id="willTypeSelect">
                        <option value="Last Will">Last Will</option>
                        <option value="Living Will">Living Will</option>
                        <option value="Testament">Testament</option>
                        <option value="Codicil">Codicil</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="willDescriptionInput" placeholder="Details of the will document, provisions, etc." rows="4"></textarea>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select id="willStatusSelect">
                        <option value="Verified">Verified</option>
                        <option value="Pending">Pending</option>
                    </select>
                </div>
            </div>
            <div class="modal-actions">
                <button class="btn btn-secondary" id="cancelWillBtn">Cancel</button>
                <button class="btn btn-primary" id="saveWillBtn"><i class="fas fa-save"></i> Save Will</button>
            </div>
        </div>
    </div>

    <div id="infoModal" class="modal"><div class="modal-content"><i class="fas fa-paper-plane" style="font-size: 3rem; color: var(--accent-cyan);"></i><h3 id="modalTitle">Legacy Alert</h3><p id="modalMessage" style="margin: 1rem 0;"></p><button class="btn btn-primary" id="closeModalBtn">OK</button></div></div>
    
    <div id="deleteModal" class="modal"><div class="modal-content"><i class="fas fa-exclamation-triangle" style="font-size: 3rem; color: var(--warning);"></i><h3>Confirm Deletion</h3><p id="deleteMessage"></p><div class="modal-actions"><button class="btn btn-secondary" id="cancelDeleteBtn">Cancel</button><button class="btn btn-danger" id="confirmDeleteBtn">Delete</button></div></div></div>

    <div id="beneficiaryModal" class="modal">
        <div class="modal-content" style="max-width: 550px;">
            <i class="fas fa-user-plus" style="font-size: 2.5rem; color: var(--accent-cyan); margin-bottom: 0.5rem;"></i>
            <h3 id="beneficiaryModalTitle">Add Beneficiary</h3>
            <div style="margin: 1.5rem 0;">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" id="beneficiaryNameInput" placeholder="Full name">
                </div>
                <div class="form-group">
                    <label>Relationship</label>
                    <input type="text" id="beneficiaryRelationshipInput" placeholder="e.g., Spouse, Son, Daughter">
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" id="beneficiaryEmailInput" placeholder="beneficiary@example.com">
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" id="beneficiaryPhoneInput" placeholder="+1 234 567 8900">
                </div>
                <div class="form-group">
                    <label>Allocation Percentage</label>
                    <input type="number" id="beneficiaryAllocationInput" placeholder="0-100" min="0" max="100" step="1">
                </div>
                <div class="form-group">
                    <label>Assigned Assets</label>
                    <input type="text" id="beneficiaryAssetsInput" placeholder="e.g., Bitcoin Wallet, Property">
                </div>
            </div>
            <div class="modal-actions">
                <button class="btn btn-secondary" id="cancelBeneficiaryBtn">Cancel</button>
                <button class="btn btn-primary" id="saveBeneficiaryBtn"><i class="fas fa-save"></i> Save Beneficiary</button>
            </div>
        </div>
    </div>

    <script>
        let assets = [];
        let beneficiaries = [];
        let wills = [];
        let distributions = [];
        let distributionSummary = {};
        let notifications = [];
        let editingBeneficiaryId = null;
        let pendingDeleteBeneficiary = null;
        let pendingDeleteAsset = null;
        let editingWillId = null;
        let pendingDeleteWill = null;
        let pendingDeleteNotification = null;
        
        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }

        function showNotification(msg, type='info') {
            const colors = { success:'#10b981', error:'#ef4444', info:'#3b82f6', warning:'#f59e0b' };
            const icons = { success:'fa-check-circle', error:'fa-exclamation-circle', info:'fa-info-circle', warning:'fa-exclamation-triangle' };
            const n = document.createElement('div');
            n.style.cssText = `position:fixed; bottom:2rem; right:2rem; background:#0c0f1a; color:white; padding:1rem 1.5rem; border-radius:1rem; box-shadow:0 10px 25px -5px rgba(0,0,0,0.3); z-index:1000; display:flex; align-items:center; gap:0.75rem; border-left:4px solid ${colors[type]}; backdrop-filter:blur(8px);`;
            n.innerHTML = `<i class="fas ${icons[type]}" style="color:${colors[type]};"></i> ${msg}`;
            document.body.appendChild(n);
            setTimeout(() => { n.remove(); }, 3000);
        }

        // NOTIFICATION FUNCTIONS
        function addNotification(type, title, message, icon = 'fa-info-circle') {
            const newNotification = {
                id: Date.now(),
                type: type,
                title: title,
                message: message,
                icon: icon,
                date: new Date().toISOString(),
                read: false
            };
            notifications.unshift(newNotification);
            if (notifications.length > 50) notifications.pop();
            saveNotificationsToLocal();
            renderNotifications();
            updateNotificationBadge();
            return newNotification;
        }

        function saveNotificationsToLocal() {
            localStorage.setItem('dais_notifications', JSON.stringify(notifications));
        }

        function loadNotificationsFromLocal() {
            const saved = localStorage.getItem('dais_notifications');
            if (saved) {
                notifications = JSON.parse(saved);
            } else {
                notifications = [
                    {
                        id: Date.now() - 86400000,
                        type: 'welcome',
                        title: 'Welcome to DAIS',
                        message: 'Welcome to Digital Asset Inheritance System! Start by adding your assets and beneficiaries.',
                        icon: 'fa-hand-peace',
                        date: new Date(Date.now() - 86400000).toISOString(),
                        read: false
                    }
                ];
                saveNotificationsToLocal();
            }
            renderNotifications();
            updateNotificationBadge();
        }

        function renderNotifications() {
            const tbody = document.getElementById('notificationsTableBody');
            if (!tbody) return;
            
            if (notifications.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;">No notifications yet. Your activities will appear here.NonNullAttribute';
            } else {
                tbody.innerHTML = notifications.map(n => `
                    <tr style="${!n.read ? 'background: rgba(59, 130, 246, 0.05);' : ''}">
                        <td><i class="fas ${n.icon}" style="color: var(--accent-cyan);"></i> ${escapeHtml(n.title)}</span>
                        <td>${escapeHtml(n.message)}</span>
                        <td>${new Date(n.date).toLocaleString()}</span>
                        <td><span class="status-badge ${n.read ? 'status-read' : 'status-unread'}">${n.read ? 'Read' : 'Unread'}</span></span>
                        <td>
                            <div class="action-buttons">
                                ${!n.read ? `<button class="action-btn action-read" onclick="markNotificationRead(${n.id})"><i class="fas fa-check"></i> Mark Read</button>` : ''}
                                <button class="action-btn action-delete" onclick="deleteNotification(${n.id})"><i class="fas fa-trash"></i> Delete</button>
                            </div>
                        </span>
                    </tr>
                `).join('');
            }
        }

        function updateNotificationBadge() {
            const badge = document.getElementById('notificationBadge');
            const unreadCount = notifications.filter(n => !n.read).length;
            if (badge) {
                badge.textContent = unreadCount;
                badge.style.display = unreadCount > 0 ? 'inline-block' : 'none';
            }
        }

        function markNotificationRead(id) {
            const notification = notifications.find(n => n.id === id);
            if (notification) {
                notification.read = true;
                saveNotificationsToLocal();
                renderNotifications();
                updateNotificationBadge();
                showNotification('Notification marked as read', 'success');
            }
        }

        function markAllNotificationsRead() {
            notifications.forEach(n => n.read = true);
            saveNotificationsToLocal();
            renderNotifications();
            updateNotificationBadge();
            addNotification('info', 'Notifications', 'All notifications marked as read', 'fa-bell');
            showNotification('All notifications marked as read', 'success');
        }

        function deleteNotification(id) {
            pendingDeleteNotification = id;
            document.getElementById('deleteMessage').innerHTML = 'Delete this notification?';
            document.getElementById('deleteModal').classList.add('active');
        }

        function confirmDeleteNotification() {
            if (pendingDeleteNotification) {
                notifications = notifications.filter(n => n.id !== pendingDeleteNotification);
                saveNotificationsToLocal();
                renderNotifications();
                updateNotificationBadge();
                showNotification('Notification deleted', 'success');
                pendingDeleteNotification = null;
            }
            closeDeleteModal();
        }

        // Auto-add notifications for user activities
        function notifyAssetAdded(assetName) {
            addNotification('asset', 'Asset Added', `New asset "${assetName}" has been added to your portfolio.`, 'fa-coins');
        }

        function notifyAssetDeleted(assetName) {
            addNotification('asset', 'Asset Deleted', `Asset "${assetName}" has been removed from your portfolio.`, 'fa-trash');
        }

        function notifyBeneficiaryAdded(beneficiaryName) {
            addNotification('beneficiary', 'Beneficiary Added', `${beneficiaryName} has been added as a beneficiary.`, 'fa-user-plus');
        }

        function notifyBeneficiaryUpdated(beneficiaryName) {
            addNotification('beneficiary', 'Beneficiary Updated', `${beneficiaryName}'s information has been updated.`, 'fa-user-edit');
        }

        function notifyBeneficiaryDeleted(beneficiaryName) {
            addNotification('beneficiary', 'Beneficiary Removed', `${beneficiaryName} has been removed as a beneficiary.`, 'fa-user-minus');
        }

        function notifyWillAdded(willTitle) {
            addNotification('will', 'Will Document Added', `Will document "${willTitle}" has been added.`, 'fa-file-contract');
        }

        function notifyWillUpdated(willTitle) {
            addNotification('will', 'Will Document Updated', `Will document "${willTitle}" has been updated.`, 'fa-file-alt');
        }

        function notifyWillDeleted(willTitle) {
            addNotification('will', 'Will Document Deleted', `Will document "${willTitle}" has been deleted.`, 'fa-trash');
        }

        function notifyTimerStarted(duration, email) {
            addNotification('timer', 'Timer Started', `Inheritance timer started for ${duration}. Emergency email: ${email}`, 'fa-hourglass-start');
        }

        function notifyTimerCancelled() {
            addNotification('timer', 'Timer Cancelled', `Inheritance timer was cancelled due to user activity.`, 'fa-hourglass-half');
        }

        function notifyDistributionUpdated() {
            addNotification('distribution', 'Distribution Updated', `Your inheritance distribution plan has been updated.`, 'fa-exchange-alt');
        }

        // ASSET FUNCTIONS
        async function loadAssetsFromDatabase() {
            try {
                const response = await fetch('get_assets.php');
                const data = await response.json();
                if (data.success) {
                    assets = data.assets.map(asset => ({
                        id: parseInt(asset.id),
                        name: asset.name,
                        type: asset.type,
                        info: asset.info || '',
                        value: parseFloat(asset.value),
                        status: asset.status
                    }));
                    renderAssets();
                    await loadDistributionsFromDatabase();
                } else {
                    showNotification(data.message || 'Failed to load assets', 'error');
                }
            } catch (error) {
                console.error('Error loading assets:', error);
                showNotification('Server error while loading assets', 'error');
            }
        }

        function renderAssets() {
            const tbody = document.getElementById('assetsTableBody');
            if (!tbody) return;
            if (assets.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;">No assets found. Click "Update Asset" to get started.NonNullAttribute';
            } else {
                tbody.innerHTML = assets.map(a => `
                    <tr>
                        <td><strong>${escapeHtml(a.name)}</strong></span>
                        <td>${escapeHtml(a.type)}</span>
                        <td class="asset-info-text">${escapeHtml(a.info || '—')}</span>
                        <td class="value-highlight">$${a.value.toLocaleString()}</span>
                        <td><span class="status-badge ${a.status === 'Verified' ? 'status-active' : 'status-pending'}">${a.status}</span></span>
                        <td><div class="action-buttons"><button class="action-btn action-delete" onclick="openDeleteAssetModal(${a.id}, '${escapeHtml(a.name)}')"><i class="fas fa-trash"></i> Delete</button></div></span>
                    </tr>
                `).join('');
            }
            const badge = document.getElementById('assetCountBadge');
            if (badge) badge.innerHTML = `${assets.length} Total`;
        }

        function openAddAssetModal() {
            registerUserActivity();
            document.getElementById('assetNameInput').value = '';
            document.getElementById('assetTypeSelect').value = 'Cryptocurrency';
            document.getElementById('assetInfoInput').value = '';
            document.getElementById('assetValueInput').value = '';
            document.getElementById('assetStatusSelect').value = 'Verified';
            document.getElementById('addAssetModal').classList.add('active');
        }

        function closeAddAssetModal() {
            document.getElementById('addAssetModal').classList.remove('active');
        }

        async function saveNewAsset() {
            const name = document.getElementById('assetNameInput').value.trim();
            const type = document.getElementById('assetTypeSelect').value;
            const info = document.getElementById('assetInfoInput').value.trim();
            const valueRaw = document.getElementById('assetValueInput').value.trim();
            const status = document.getElementById('assetStatusSelect').value;
            if (!name) {
                showNotification('Please enter an asset name', 'error');
                return;
            }
            if (!valueRaw || isNaN(parseFloat(valueRaw)) || parseFloat(valueRaw) < 0) {
                showNotification('Please enter a valid value (USD)', 'error');
                return;
            }
            const value = parseFloat(valueRaw);
            try {
                const response = await fetch('add_asset.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ name, type, info, value, status })
                });
                const data = await response.json();
                if (data.success) {
                    await loadAssetsFromDatabase();
                    closeAddAssetModal();
                    notifyAssetAdded(name);
                    showNotification(`Added new asset: ${name}`, 'success');
                } else {
                    showNotification(data.message || 'Failed to save asset', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Server error while saving asset', 'error');
            }
        }

        function openDeleteAssetModal(id, name) {
            pendingDeleteAsset = { id, name };
            document.getElementById('deleteMessage').innerHTML = `Delete asset "${escapeHtml(name)}"? This cannot be undone.`;
            document.getElementById('deleteModal').classList.add('active');
        }

        async function confirmDeleteAsset() {
            if (!pendingDeleteAsset) return;
            try {
                const response = await fetch('delete_asset.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: pendingDeleteAsset.id })
                });
                const result = await response.json();
                if (result.success) {
                    await loadAssetsFromDatabase();
                    notifyAssetDeleted(pendingDeleteAsset.name);
                    showNotification(`Deleted "${pendingDeleteAsset.name}" successfully`, 'success');
                } else {
                    showNotification(result.message || 'Failed to delete asset', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Server error while deleting asset', 'error');
            }
            closeDeleteModal();
        }

        // BENEFICIARY FUNCTIONS
        async function loadBeneficiariesFromDatabase() {
            try {
                const response = await fetch('get_beneficiaries.php');
                const data = await response.json();
                if (data.success) {
                    beneficiaries = data.beneficiaries;
                    renderBeneficiaries();
                    await loadDistributionsFromDatabase();
                } else {
                    showNotification(data.message || 'Failed to load beneficiaries', 'error');
                }
            } catch (error) {
                console.error('Error loading beneficiaries:', error);
                showNotification('Server error while loading beneficiaries', 'error');
            }
        }

        function renderBeneficiaries() {
            const totalAlloc = beneficiaries.reduce((s, b) => s + b.allocation, 0);
            const tbody = document.getElementById('beneficiariesTableBody');
            if (!tbody) return;
            if (beneficiaries.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;">No beneficiaries added yet. Click "Update Beneficiary" to get started.NonNullAttribute';
            } else {
                tbody.innerHTML = beneficiaries.map(b => `
                    <tr>
                        <td><strong>${escapeHtml(b.name)}</strong></span>
                        <td>${escapeHtml(b.relationship)}</span>
                        <td>${escapeHtml(b.email || '—')}</span>
                        <td>${escapeHtml(b.phone || '—')}</span>
                        <td class="value-highlight">${b.allocation}%</span>
                        <td>${escapeHtml(b.assets || '—')}</span>
                        <td>
                            <div class="action-buttons">
                                <button class="action-btn" style="background: rgba(45,212,191,0.15); color: var(--accent-cyan);" onclick="openEditBeneficiaryModal(${b.id})">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="action-btn action-delete" onclick="openDeleteBeneficiaryModal(${b.id}, '${escapeHtml(b.name)}')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        </span>
                    </tr>
                `).join('');
            }
            const totalSpan = document.getElementById('totalAllocation');
            const fillBar = document.getElementById('allocationFill');
            if (totalSpan) totalSpan.innerText = totalAlloc;
            if (fillBar) fillBar.style.width = `${Math.min(totalAlloc, 100)}%`;
        }

        function openAddBeneficiaryModal() {
            registerUserActivity();
            editingBeneficiaryId = null;
            document.getElementById('beneficiaryNameInput').value = '';
            document.getElementById('beneficiaryRelationshipInput').value = '';
            document.getElementById('beneficiaryEmailInput').value = '';
            document.getElementById('beneficiaryPhoneInput').value = '';
            document.getElementById('beneficiaryAllocationInput').value = '';
            document.getElementById('beneficiaryAssetsInput').value = '';
            document.getElementById('beneficiaryModalTitle').innerHTML = '<i class="fas fa-user-plus"></i> Add Beneficiary';
            document.getElementById('saveBeneficiaryBtn').innerHTML = '<i class="fas fa-save"></i> Save Beneficiary';
            document.getElementById('beneficiaryModal').classList.add('active');
        }

        async function openEditBeneficiaryModal(beneficiaryId) {
            registerUserActivity();
            const beneficiary = beneficiaries.find(b => b.id === beneficiaryId);
            if (!beneficiary) {
                showNotification('Beneficiary not found', 'error');
                return;
            }
            editingBeneficiaryId = beneficiaryId;
            document.getElementById('beneficiaryNameInput').value = beneficiary.name;
            document.getElementById('beneficiaryRelationshipInput').value = beneficiary.relationship || '';
            document.getElementById('beneficiaryEmailInput').value = beneficiary.email || '';
            document.getElementById('beneficiaryPhoneInput').value = beneficiary.phone || '';
            document.getElementById('beneficiaryAllocationInput').value = beneficiary.allocation;
            document.getElementById('beneficiaryAssetsInput').value = beneficiary.assets || '';
            document.getElementById('beneficiaryModalTitle').innerHTML = '<i class="fas fa-user-edit"></i> Edit Beneficiary';
            document.getElementById('saveBeneficiaryBtn').innerHTML = '<i class="fas fa-save"></i> Update Beneficiary';
            document.getElementById('beneficiaryModal').classList.add('active');
        }

        async function saveBeneficiary() {
            const name = document.getElementById('beneficiaryNameInput').value.trim();
            const relationship = document.getElementById('beneficiaryRelationshipInput').value.trim();
            const email = document.getElementById('beneficiaryEmailInput').value.trim();
            const phone = document.getElementById('beneficiaryPhoneInput').value.trim();
            const allocation = parseFloat(document.getElementById('beneficiaryAllocationInput').value);
            const assetsAssigned = document.getElementById('beneficiaryAssetsInput').value.trim();
            if (!name) {
                showNotification('Please enter beneficiary name', 'error');
                return;
            }
            if (!relationship) {
                showNotification('Please enter relationship', 'error');
                return;
            }
            if (email && !email.includes('@')) {
                showNotification('Please enter a valid email address', 'error');
                return;
            }
            if (isNaN(allocation) || allocation < 0 || allocation > 100) {
                showNotification('Allocation must be between 0 and 100', 'error');
                return;
            }
            const beneficiaryData = { name, relationship, email, phone, allocation, assets: assetsAssigned };
            try {
                let response;
                if (editingBeneficiaryId) {
                    beneficiaryData.id = editingBeneficiaryId;
                    response = await fetch('update_beneficiary.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(beneficiaryData)
                    });
                } else {
                    response = await fetch('add_beneficiary.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(beneficiaryData)
                    });
                }
                const data = await response.json();
                if (data.success) {
                    await loadBeneficiariesFromDatabase();
                    closeBeneficiaryModal();
                    if (editingBeneficiaryId) {
                        notifyBeneficiaryUpdated(name);
                        showNotification('Beneficiary updated successfully', 'success');
                    } else {
                        notifyBeneficiaryAdded(name);
                        showNotification('Beneficiary added successfully', 'success');
                    }
                } else {
                    showNotification(data.message || 'Failed to save beneficiary', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Server error while saving beneficiary', 'error');
            }
        }

        function openDeleteBeneficiaryModal(beneficiaryId, beneficiaryName) {
            pendingDeleteBeneficiary = { id: beneficiaryId, name: beneficiaryName };
            document.getElementById('deleteMessage').innerHTML = `Delete beneficiary "${escapeHtml(beneficiaryName)}"? This cannot be undone.`;
            document.getElementById('deleteModal').classList.add('active');
        }

        async function confirmDeleteBeneficiary() {
            if (!pendingDeleteBeneficiary) return;
            try {
                const response = await fetch('delete_beneficiary.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: pendingDeleteBeneficiary.id })
                });
                const result = await response.json();
                if (result.success) {
                    await loadBeneficiariesFromDatabase();
                    notifyBeneficiaryDeleted(pendingDeleteBeneficiary.name);
                    showNotification(`Deleted beneficiary "${pendingDeleteBeneficiary.name}" successfully`, 'success');
                } else {
                    showNotification(result.message || 'Failed to delete beneficiary', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Server error while deleting beneficiary', 'error');
            }
            closeDeleteModal();
        }

        function closeBeneficiaryModal() {
            document.getElementById('beneficiaryModal').classList.remove('active');
            editingBeneficiaryId = null;
        }

        // WILL FUNCTIONS
        async function loadWillsFromDatabase() {
            try {
                const response = await fetch('get_wills.php');
                const data = await response.json();
                if (data.success) {
                    wills = data.wills.map(will => ({
                        id: parseInt(will.id),
                        title: will.title,
                        type: will.type,
                        description: will.description || '',
                        last_updated: will.last_updated,
                        status: will.status
                    }));
                    renderWills();
                } else {
                    showNotification(data.message || 'Failed to load wills', 'error');
                }
            } catch (error) {
                console.error('Error loading wills:', error);
                showNotification('Server error while loading wills', 'error');
            }
        }

        function renderWills() {
            const tbody = document.getElementById('willsTableBody');
            if (!tbody) return;
            if (wills.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;">No will documents found. Click "Update Will" to get started.NonNullAttribute';
            } else {
                tbody.innerHTML = wills.map(w => `
                    <tr>
                        <td><strong>${escapeHtml(w.title)}</strong></span>
                        <td>${escapeHtml(w.type)}</span>
                        <td class="asset-info-text">${escapeHtml(w.description || '—')}</span>
                        <td>${escapeHtml(w.last_updated)}</span>
                        <td><span class="status-badge ${w.status === 'Verified' ? 'status-active' : 'status-pending'}">${w.status}</span></span>
                        <td>
                            <div class="action-buttons">
                                <button class="action-btn" style="background: rgba(45,212,191,0.15); color: var(--accent-cyan);" onclick="openEditWillModal(${w.id})">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="action-btn action-delete" onclick="openDeleteWillModal(${w.id}, '${escapeHtml(w.title)}')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        </span>
                    </tr>
                `).join('');
            }
            const badge = document.getElementById('willCountBadge');
            if (badge) badge.innerHTML = `${wills.length} Total`;
        }

        function openAddWillModal() {
            registerUserActivity();
            editingWillId = null;
            document.getElementById('willTitleInput').value = '';
            document.getElementById('willTypeSelect').value = 'Last Will';
            document.getElementById('willDescriptionInput').value = '';
            document.getElementById('willStatusSelect').value = 'Verified';
            document.getElementById('willModalTitle').innerHTML = '<i class="fas fa-plus-circle"></i> Add Will Document';
            document.getElementById('saveWillBtn').innerHTML = '<i class="fas fa-save"></i> Save Will';
            document.getElementById('willModal').classList.add('active');
        }

        async function openEditWillModal(willId) {
            registerUserActivity();
            const will = wills.find(w => w.id === willId);
            if (!will) {
                showNotification('Will document not found', 'error');
                return;
            }
            editingWillId = willId;
            document.getElementById('willTitleInput').value = will.title;
            document.getElementById('willTypeSelect').value = will.type;
            document.getElementById('willDescriptionInput').value = will.description || '';
            document.getElementById('willStatusSelect').value = will.status;
            document.getElementById('willModalTitle').innerHTML = '<i class="fas fa-edit"></i> Edit Will Document';
            document.getElementById('saveWillBtn').innerHTML = '<i class="fas fa-save"></i> Update Will';
            document.getElementById('willModal').classList.add('active');
        }

        async function saveWill() {
            const title = document.getElementById('willTitleInput').value.trim();
            const type = document.getElementById('willTypeSelect').value;
            const description = document.getElementById('willDescriptionInput').value.trim();
            const status = document.getElementById('willStatusSelect').value;
            if (!title) {
                showNotification('Please enter a will title', 'error');
                return;
            }
            const willData = { title, type, description, status };
            try {
                let response;
                if (editingWillId) {
                    willData.id = editingWillId;
                    response = await fetch('update_will.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(willData)
                    });
                } else {
                    response = await fetch('add_will.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(willData)
                    });
                }
                const data = await response.json();
                if (data.success) {
                    await loadWillsFromDatabase();
                    closeWillModal();
                    if (editingWillId) {
                        notifyWillUpdated(title);
                        showNotification('Will document updated successfully', 'success');
                    } else {
                        notifyWillAdded(title);
                        showNotification('Will document added successfully', 'success');
                    }
                } else {
                    showNotification(data.message || 'Failed to save will document', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Server error while saving will document', 'error');
            }
        }

        function openDeleteWillModal(willId, willTitle) {
            pendingDeleteWill = { id: willId, title: willTitle };
            document.getElementById('deleteMessage').innerHTML = `Delete will document "${escapeHtml(willTitle)}"? This cannot be undone.`;
            document.getElementById('deleteModal').classList.add('active');
        }

        async function confirmDeleteWill() {
            if (!pendingDeleteWill) return;
            try {
                const response = await fetch('delete_will.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: pendingDeleteWill.id })
                });
                const result = await response.json();
                if (result.success) {
                    await loadWillsFromDatabase();
                    notifyWillDeleted(pendingDeleteWill.title);
                    showNotification(`Deleted will document "${pendingDeleteWill.title}" successfully`, 'success');
                } else {
                    showNotification(result.message || 'Failed to delete will document', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Server error while deleting will document', 'error');
            }
            closeDeleteModal();
        }

        function closeWillModal() {
            document.getElementById('willModal').classList.remove('active');
            editingWillId = null;
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('active');
            pendingDeleteBeneficiary = null;
            pendingDeleteAsset = null;
            pendingDeleteWill = null;
            pendingDeleteNotification = null;
        }

        async function confirmDelete() {
            if (pendingDeleteBeneficiary) {
                await confirmDeleteBeneficiary();
            } else if (pendingDeleteAsset) {
                await confirmDeleteAsset();
            } else if (pendingDeleteWill) {
                await confirmDeleteWill();
            } else if (pendingDeleteNotification) {
                confirmDeleteNotification();
            }
        }

        // DISTRIBUTIONS FUNCTIONS
        async function loadDistributionsFromDatabase() {
            try {
                const response = await fetch('get_distributions.php');
                const data = await response.json();
                if (data.success) {
                    distributions = data.distributions;
                    distributionSummary = data.summary;
                    renderDistributions();
                    renderAssetsBreakdown();
                    updateDistributionSummary();
                } else {
                    showNotification(data.message || 'Failed to load distributions', 'error');
                }
            } catch (error) {
                console.error('Error loading distributions:', error);
                showNotification('Server error while loading distributions', 'error');
            }
        }

        function renderDistributions() {
            const tbody = document.getElementById('distributionsTableBody');
            if (!tbody) return;
            if (distributions.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;">No distributions available. Add assets and beneficiaries to see distribution plan.NonNullAttribute';
            } else {
                tbody.innerHTML = distributions.map(d => `
                    <tr>
                        <td><strong>${escapeHtml(d.beneficiary_name)}</strong></span>
                        <td>${escapeHtml(d.relationship || '—')}</span>
                        <td class="value-highlight">${d.allocation_percentage}%</span>
                        <td class="value-highlight">$${d.allocated_amount.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span>
                        <td class="asset-info-text">
                            ${d.assets.length > 0 ? d.assets.map(a => `<span style="display: inline-block; background: rgba(45,212,191,0.1); padding: 0.2rem 0.5rem; border-radius: 0.5rem; margin: 0.2rem;">${escapeHtml(a)}</span>`).join('') : '—'}
                        </span>
                        <td>${escapeHtml(d.email || '—')}</span>
                        <td><span class="status-badge status-active"><i class="fas fa-check-circle"></i> Ready</span></span>
                    </tr>
                `).join('');
            }
            const badge = document.getElementById('distributionCountBadge');
            if (badge) badge.innerHTML = `${distributions.length} Beneficiaries`;
        }

        function renderAssetsBreakdown() {
            const container = document.getElementById('assetsBreakdownContainer');
            if (!container) return;
            const assetsList = distributionSummary.assets_list || [];
            if (assetsList.length === 0) {
                container.innerHTML = '<p style="color: var(--text-muted);">No assets added yet.</p>';
                return;
            }
            container.innerHTML = assetsList.map(asset => `
                <div class="asset-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                        <strong>${escapeHtml(asset.name)}</strong>
                        <span class="status-badge ${asset.status === 'Verified' ? 'status-active' : 'status-pending'}">${asset.status}</span>
                    </div>
                    <p style="font-size: 0.8rem; color: var(--text-muted);">${escapeHtml(asset.type || '—')}</p>
                    <p style="font-size: 1.2rem; font-weight: 700; margin-top: 0.5rem;">$${parseFloat(asset.value).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
                </div>
            `).join('');
        }

        function updateDistributionSummary() {
            const totalValueElem = document.getElementById('summaryTotalValue');
            const beneficiaryCountElem = document.getElementById('summaryBeneficiaryCount');
            const allocationPercentElem = document.getElementById('summaryAllocationPercent');
            const assetCountElem = document.getElementById('summaryAssetCount');
            if (totalValueElem) {
                totalValueElem.innerHTML = `$${distributionSummary.total_asset_value.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
            }
            if (beneficiaryCountElem) {
                beneficiaryCountElem.innerHTML = distributionSummary.total_beneficiaries;
            }
            if (allocationPercentElem) {
                const allocPercent = distributionSummary.total_allocated_percentage || 0;
                allocationPercentElem.innerHTML = `${allocPercent}%`;
                if (allocPercent === 100) {
                    allocationPercentElem.style.color = 'var(--success)';
                } else if (allocPercent > 100) {
                    allocationPercentElem.style.color = 'var(--danger)';
                } else {
                    allocationPercentElem.style.color = 'var(--warning)';
                }
            }
            if (assetCountElem) {
                assetCountElem.innerHTML = distributionSummary.total_assets;
            }
        }

        function exportDistributionsReport() {
            if (distributions.length === 0) {
                showNotification('No distribution data to export', 'warning');
                return;
            }
            let report = `=== INHERITANCE DISTRIBUTION REPORT ===\n`;
            report += `Generated: ${new Date().toLocaleString()}\n`;
            report += `Total Asset Value: $${distributionSummary.total_asset_value.toLocaleString()}\n`;
            report += `Total Beneficiaries: ${distributionSummary.total_beneficiaries}\n`;
            report += `Total Assets: ${distributionSummary.total_assets}\n`;
            report += `Allocation Complete: ${distributionSummary.total_allocated_percentage}%\n`;
            report += `\n--- ASSETS ---\n`;
            (distributionSummary.assets_list || []).forEach(asset => {
                report += `- ${asset.name}: $${parseFloat(asset.value).toLocaleString()} (${asset.type})\n`;
            });
            report += `\n--- DISTRIBUTIONS ---\n`;
            distributions.forEach(d => {
                report += `\nBeneficiary: ${d.beneficiary_name}\n`;
                report += `  Relationship: ${d.relationship || '—'}\n`;
                report += `  Allocation: ${d.allocation_percentage}%\n`;
                report += `  Amount: $${d.allocated_amount.toLocaleString()}\n`;
                report += `  Assets: ${d.assets.join(', ') || '—'}\n`;
                report += `  Contact: ${d.email || '—'}\n`;
            });
            const blob = new Blob([report], { type: 'text/plain' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `inheritance_report_${new Date().toISOString().slice(0,19)}.txt`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
            addNotification('export', 'Report Exported', 'Inheritance distribution report has been exported.', 'fa-download');
            showNotification('Distribution report exported successfully', 'success');
        }

        // ========== TIMER FUNCTIONS ==========
        
        let activeTimerInterval = null;
        let timerRemainingSeconds = 0;
        let isTimerRunning = false;
        let currentEmergencyEmail = "";

        function updateDisplayFromSeconds(seconds) {
            if(seconds < 0) seconds = 0;
            const hrs = Math.floor(seconds / 3600);
            const mins = Math.floor((seconds % 3600) / 60);
            const secs = seconds % 60;
            const display = document.getElementById('liveTimerDisplay');
            if (display) display.innerText = `${hrs.toString().padStart(2,'0')}:${mins.toString().padStart(2,'0')}:${secs.toString().padStart(2,'0')}`;
        }

        function stopTimer() {
            if(activeTimerInterval) { clearInterval(activeTimerInterval); activeTimerInterval = null; }
            isTimerRunning = false;
        }

        async function sendLegacyDataOnExpiry(email) {
            try {
                const response = await fetch('send_legacy_data.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email: email })
                });
                const result = await response.json();
                return result;
            } catch (error) {
                console.error('Error sending legacy data:', error);
                return { success: false, message: 'Network error - Could not connect to server' };
            }
        }

        function startTimerTick() {
            if(activeTimerInterval) clearInterval(activeTimerInterval);
            activeTimerInterval = setInterval(async () => {
                if(!isTimerRunning) return;
                if(timerRemainingSeconds <= 0) {
                    stopTimer();
                    
                    const modal = document.getElementById('infoModal');
                    const modalTitle = document.getElementById('modalTitle');
                    const modalMessage = document.getElementById('modalMessage');
                    
                    if (modalTitle) modalTitle.innerHTML = `<i class="fas fa-hourglass-half"></i> SENDING LEGACY DATA...`;
                    if (modalMessage) modalMessage.innerHTML = `⏰ Timer expired!<br><br>Sending your digital legacy data to <strong>${currentEmergencyEmail}</strong>...<br><br>Please wait.`;
                    if (modal) modal.classList.add('active');
                    
                    const result = await sendLegacyDataOnExpiry(currentEmergencyEmail);
                    
                    if (result.success) {
                        if (modalTitle) modalTitle.innerHTML = `<i class="fas fa-paper-plane"></i> ✅ LEGACY DATA SENT`;
                        if (modalMessage) modalMessage.innerHTML = `<strong>Emergency email: ${currentEmergencyEmail}</strong><br><br>⏰ Timer expired without login.<br><br>✅ All your digital legacy data has been securely dispatched to the emergency contact.<br><br>A log entry has been created for security purposes.`;
                        
                        addNotification('timer', 'Legacy Data Sent', `Your digital legacy data was sent to ${currentEmergencyEmail} due to timer expiry.`, 'fa-envelope');
                        showNotification(`Legacy data sent to ${currentEmergencyEmail}`, 'success');
                    } else {
                        if (modalTitle) modalTitle.innerHTML = `<i class="fas fa-exclamation-triangle"></i> ⚠️ SENDING FAILED`;
                        if (modalMessage) modalMessage.innerHTML = `<strong>Emergency email: ${currentEmergencyEmail}</strong><br><br>⚠️ Failed to send legacy data.<br><br>Error: ${result.message}<br><br>Please check your email configuration or contact support.`;
                        
                        addNotification('error', 'Legacy Data Failed', `Failed to send legacy data to ${currentEmergencyEmail}. Error: ${result.message}`, 'fa-exclamation-triangle');
                        showNotification(`Failed to send email: ${result.message}`, 'error');
                    }
                    
                    updateDisplayFromSeconds(0);
                    const statusRow = document.getElementById('timerStatusRow');
                    if (statusRow) statusRow.innerHTML = `<tr><td colspan="4" style="color:var(--danger);">⚠️ LEGACY DATA DISPATCHED ⚠️</span></span>`;
                    isTimerRunning = false;
                    if(activeTimerInterval) clearInterval(activeTimerInterval);
                    activeTimerInterval = null;
                    return;
                }
                timerRemainingSeconds--;
                updateDisplayFromSeconds(timerRemainingSeconds);
                if(isTimerRunning){
                    const hrsLeft = Math.floor(timerRemainingSeconds / 3600);
                    const minsLeft = Math.floor((timerRemainingSeconds % 3600)/60);
                    const secsLeft = timerRemainingSeconds % 60;
                    const statusRow = document.getElementById('timerStatusRow');
                    if (statusRow) statusRow.innerHTML = `<tr><td class="value-highlight">${hrsLeft}h ${minsLeft}m ${secsLeft}s</span><span>${currentEmergencyEmail}</span><span><span class="status-badge status-pending"><i class="fas fa-hourglass-half"></i> Active</span></span><span>--:--</span></span>`;
                }
            }, 1000);
        }

        function setAndStartTimer() {
            if(isTimerRunning) { showNotification("Timer already running! Reset first.", "warning"); return; }
            const hours = parseInt(document.getElementById('hoursInput').value) || 0;
            const minutes = parseInt(document.getElementById('minutesInput').value) || 0;
            const seconds = parseInt(document.getElementById('secondsInput').value) || 0;
            let totalSecs = (hours * 3600) + (minutes * 60) + seconds;
            if(totalSecs <= 0) { showNotification("Set time > 0 seconds", "error"); return; }
            let email = document.getElementById('alertEmailInput').value.trim();
            if(!email || !email.includes('@')) { showNotification("Valid emergency email required", "error"); return; }
            if(activeTimerInterval) clearInterval(activeTimerInterval);
            isTimerRunning = false;
            timerRemainingSeconds = totalSecs;
            currentEmergencyEmail = email;
            updateDisplayFromSeconds(timerRemainingSeconds);
            isTimerRunning = true;
            startTimerTick();
            const statusMsg = document.getElementById('timerStatusMsg');
            if (statusMsg) statusMsg.innerHTML = `<i class="fas fa-shield-alt"></i> ✅ Timer ACTIVE until ${new Date(Date.now()+totalSecs*1000).toLocaleTimeString()}. If you do NOT perform any action before expiry, ALL your digital legacy data will be sent to ${email}.`;
            const durationText = `${hours}h ${minutes}m ${seconds}s`;
            notifyTimerStarted(durationText, email);
            showNotification(`Timer started: ${durationText}`, "success");
        }

        function resetTimer() {
            if(activeTimerInterval) { clearInterval(activeTimerInterval); activeTimerInterval = null; }
            if(isTimerRunning) {
                notifyTimerCancelled();
            }
            isTimerRunning = false;
            timerRemainingSeconds = 0;
            currentEmergencyEmail = "";
            updateDisplayFromSeconds(0);
            document.getElementById('hoursInput').value = 0;
            document.getElementById('minutesInput').value = 5;
            document.getElementById('secondsInput').value = 0;
            document.getElementById('alertEmailInput').value = "emergency@legacy-alert.com";
            const statusMsg = document.getElementById('timerStatusMsg');
            if (statusMsg) statusMsg.innerHTML = `<i class="fas fa-info-circle"></i> Timer reset. Set duration + email, then START. If you don't login before expiry, data will be sent.`;
            const statusRow = document.getElementById('timerStatusRow');
            if (statusRow) statusRow.innerHTML = `<tr><td colspan="4" style="text-align:center;">No active timer</span></span>`;
            showNotification("Timer reset. No data will be sent.", "info");
        }

        function registerUserActivity() {
            if(isTimerRunning) {
                stopTimer();
                isTimerRunning = false;
                timerRemainingSeconds = 0;
                updateDisplayFromSeconds(0);
                const statusMsg = document.getElementById('timerStatusMsg');
                if (statusMsg) statusMsg.innerHTML = `<i class="fas fa-check-circle" style="color:var(--success);"></i> ✅ User activity detected! Timer deactivated. No data was sent.`;
                const statusRow = document.getElementById('timerStatusRow');
                if (statusRow) statusRow.innerHTML = `<tr><td colspan="4">Timer cancelled due to recent activity</span></span>`;
                notifyTimerCancelled();
                showNotification("Activity detected: Timer cancelled. Your legacy data remains safe.", "success");
                if(activeTimerInterval) clearInterval(activeTimerInterval);
                activeTimerInterval = null;
            }
        }

        // ========== END OF TIMER FUNCTIONS ==========

        function showSection(sectionId) {
            document.querySelectorAll('.content-section').forEach(s => s.classList.remove('active-section'));
            const targetSection = document.getElementById(`${sectionId}Section`);
            if (targetSection) targetSection.classList.add('active-section');
            document.querySelectorAll('.nav-item').forEach(nav => nav.classList.remove('active'));
            const activeNav = document.querySelector(`.nav-item[data-section="${sectionId}"]`);
            if (activeNav) activeNav.classList.add('active');
            registerUserActivity();
            if(sectionId === 'beneficiaries') loadBeneficiariesFromDatabase();
            if(sectionId === 'assets') loadAssetsFromDatabase();
            if(sectionId === 'will') loadWillsFromDatabase();
            if(sectionId === 'distributions') loadDistributionsFromDatabase();
            if(sectionId === 'notifications') renderNotifications();
        }

        async function logout() {
            const response = await fetch('logout.php');
            const data = await response.json();
            if(data.success) window.location.href = 'index.php';
        }

        // EVENT LISTENERS
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                showSection(item.dataset.section);
            });
        });

        document.getElementById('startTimerBtn')?.addEventListener('click', setAndStartTimer);
        document.getElementById('resetTimerBtn')?.addEventListener('click', resetTimer);
        document.getElementById('addAssetBtn')?.addEventListener('click', openAddAssetModal);
        document.getElementById('refreshAssetsBtn')?.addEventListener('click', () => { loadAssetsFromDatabase(); registerUserActivity(); showNotification("Assets refreshed", "success"); });
        document.getElementById('addBeneficiaryBtn')?.addEventListener('click', openAddBeneficiaryModal);
        document.getElementById('markAllReadBtn')?.addEventListener('click', () => { markAllNotificationsRead(); registerUserActivity(); });
        document.getElementById('refreshNotificationsBtn')?.addEventListener('click', () => { renderNotifications(); registerUserActivity(); showNotification("Notifications refreshed", "success"); });
        document.getElementById('logoutBtn')?.addEventListener('click', logout);
        document.getElementById('userProfile')?.addEventListener('click', () => { registerUserActivity(); showNotification("Profile settings", "info"); });
        document.getElementById('cancelDeleteBtn')?.addEventListener('click', closeDeleteModal);
        document.getElementById('confirmDeleteBtn')?.addEventListener('click', confirmDelete);
        document.getElementById('closeModalBtn')?.addEventListener('click', () => document.getElementById('infoModal').classList.remove('active'));
        document.getElementById('cancelAddAssetBtn')?.addEventListener('click', closeAddAssetModal);
        document.getElementById('saveAssetBtn')?.addEventListener('click', saveNewAsset);
        document.getElementById('cancelBeneficiaryBtn')?.addEventListener('click', closeBeneficiaryModal);
        document.getElementById('saveBeneficiaryBtn')?.addEventListener('click', saveBeneficiary);
        document.getElementById('addWillBtn')?.addEventListener('click', openAddWillModal);
        document.getElementById('refreshWillsBtn')?.addEventListener('click', () => { loadWillsFromDatabase(); registerUserActivity(); showNotification("Wills refreshed", "success"); });
        document.getElementById('cancelWillBtn')?.addEventListener('click', closeWillModal);
        document.getElementById('saveWillBtn')?.addEventListener('click', saveWill);
        document.getElementById('refreshDistributionsBtn')?.addEventListener('click', () => { loadDistributionsFromDatabase(); registerUserActivity(); showNotification("Distributions refreshed", "success"); });
        document.getElementById('exportDistributionsBtn')?.addEventListener('click', () => { exportDistributionsReport(); registerUserActivity(); });

        window.addEventListener('click', (e) => {
            if (e.target === document.getElementById('addAssetModal')) closeAddAssetModal();
            if (e.target === document.getElementById('beneficiaryModal')) closeBeneficiaryModal();
            if (e.target === document.getElementById('willModal')) closeWillModal();
            if (e.target === document.getElementById('deleteModal')) closeDeleteModal();
        });

        const contentArea = document.querySelector('.content');
        if (contentArea) {
            contentArea.addEventListener('click', (e) => { 
                if(!e.target.closest('.btn') || (!e.target.closest('#startTimerBtn') && !e.target.closest('#resetTimerBtn'))) registerUserActivity(); 
            });
        }
        
        // INITIAL LOAD
        loadAssetsFromDatabase();
        loadBeneficiariesFromDatabase();
        loadWillsFromDatabase();
        loadDistributionsFromDatabase();
        loadNotificationsFromLocal();
        setTimeout(() => showNotification('Welcome to Digital Legacy Vault! Set your inheritance timer.', 'success'), 500);
    </script>
</body>
</html>