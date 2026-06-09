<?php
session_start();
header('Content-Type: application/json');
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$conn = getConnection();
$user_id = $_SESSION['user_id'];

// Get user info
$userSql = "SELECT id, name, email FROM users WHERE id = ?";
$userStmt = $conn->prepare($userSql);
$userStmt->bind_param("i", $user_id);
$userStmt->execute();
$userResult = $userStmt->get_result();
$user = $userResult->fetch_assoc();
$userStmt->close();

if (!$user) {
    echo json_encode(['success' => false, 'message' => 'User not found']);
    exit;
}

// Get all assets
$assetsSql = "SELECT id, name, type, info, value, status FROM assets WHERE owner_id = ?";
$assetsStmt = $conn->prepare($assetsSql);
$assetsStmt->bind_param("i", $user_id);
$assetsStmt->execute();
$assetsResult = $assetsStmt->get_result();

$assets = [];
$totalValue = 0;
while ($row = $assetsResult->fetch_assoc()) {
    $assets[] = $row;
    $totalValue += floatval($row['value']);
}
$assetsStmt->close();

// Get all beneficiaries
$beneficiariesSql = "SELECT beneficiary_id, name, relationship, email, phone, allocation_percentage, assets_assigned 
                     FROM beneficiaries 
                     WHERE user_id = ?";
$beneficiariesStmt = $conn->prepare($beneficiariesSql);
$beneficiariesStmt->bind_param("i", $user_id);
$beneficiariesStmt->execute();
$beneficiariesResult = $beneficiariesStmt->get_result();

$beneficiaries = [];
while ($row = $beneficiariesResult->fetch_assoc()) {
    $beneficiaries[] = $row;
}
$beneficiariesStmt->close();

// Get will documents
$willsSql = "SELECT will_id, title, type, description, updated_at, verification_status 
             FROM will_documents 
             WHERE owner_id = ?";
$willsStmt = $conn->prepare($willsSql);
$willsStmt->bind_param("i", $user_id);
$willsStmt->execute();
$willsResult = $willsStmt->get_result();

$wills = [];
while ($row = $willsResult->fetch_assoc()) {
    $wills[] = $row;
}
$willsStmt->close();
$conn->close();

$input = json_decode(file_get_contents("php://input"), true);
$emergency_email = $input['email'] ?? '';

if (empty($emergency_email)) {
    echo json_encode(['success' => false, 'message' => 'Emergency email is required']);
    exit;
}

// Build email content
$subject = "URGENT: Digital Legacy Data for " . $user['name'];

$message = "<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #2dd4bf, #3b82f6); color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { background: #f9f9f9; padding: 20px; border-radius: 0 0 10px 10px; }
        .section { margin-bottom: 25px; border-bottom: 1px solid #ddd; padding-bottom: 15px; }
        .section-title { color: #2dd4bf; font-size: 18px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f0f0f0; }
        .warning { color: #ef4444; font-weight: bold; }
        .footer { text-align: center; padding: 15px; font-size: 12px; color: #666; background: #f0f0f0; border-radius: 0 0 10px 10px; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <h1>⚠️ DIGITAL LEGACY DATA ⚠️</h1>
            <p>This is an automated inheritance notification</p>
        </div>
        <div class='content'>
            <p><strong>Dear Guardian/Emergency Contact,</strong></p>
            <p>This email contains the complete digital legacy data of <strong>" . htmlspecialchars($user['name']) . "</strong>.</p>
            <p class='warning'>This message was triggered because the user did not respond to the inheritance timer.</p>
            
            <div class='section'>
                <h3 class='section-title'>📋 User Information</h3>
                <p><strong>Name:</strong> " . htmlspecialchars($user['name']) . "</p>
                <p><strong>Email:</strong> " . htmlspecialchars($user['email']) . "</p>
            </div>
            
            <div class='section'>
                <h3 class='section-title'>💰 Assets Summary</h3>
                <p><strong>Total Assets:</strong> " . count($assets) . "</p>
                <p><strong>Total Value:</strong> $" . number_format($totalValue, 2) . "</p>";
                
if (count($assets) > 0) {
    $message .= "<table><thead><tr><th>Asset Name</th><th>Type</th><th>Value (USD)</th><th>Status</th></tr></thead><tbody>";
    foreach ($assets as $asset) {
        $message .= "<tr><td>" . htmlspecialchars($asset['name']) . "</td><td>" . htmlspecialchars($asset['type']) . "</td><td>$" . number_format($asset['value'], 2) . "</td><td>" . htmlspecialchars($asset['status']) . "</td></tr>";
    }
    $message .= "</tbody></table>";
} else {
    $message .= "<p>No assets recorded.</p>";
}
                
$message .= "</div>
            
            <div class='section'>
                <h3 class='section-title'>👥 Beneficiaries</h3>";
                
if (count($beneficiaries) > 0) {
    $message .= "<table><thead><tr><th>Name</th><th>Relationship</th><th>Allocation %</th><th>Email</th><th>Phone</th></tr></thead><tbody>";
    foreach ($beneficiaries as $beneficiary) {
        $message .= "<tr><td>" . htmlspecialchars($beneficiary['name']) . "</td><td>" . htmlspecialchars($beneficiary['relationship']) . "</td><td>" . floatval($beneficiary['allocation_percentage']) . "%</td><td>" . htmlspecialchars($beneficiary['email'] ?? 'N/A') . "</td><td>" . htmlspecialchars($beneficiary['phone'] ?? 'N/A') . "</td></tr>";
    }
    $message .= "</tbody></table>";
} else {
    $message .= "<p>No beneficiaries recorded.</p>";
}
                
$message .= "</div>
            
            <div class='section'>
                <h3 class='section-title'>📄 Will Documents</h3>";
                
if (count($wills) > 0) {
    $message .= "<table><thead><tr><th>Title</th><th>Type</th><th>Status</th><th>Last Updated</th></tr></thead><tbody>";
    foreach ($wills as $will) {
        $message .= "<tr><td>" . htmlspecialchars($will['title']) . "</td><td>" . htmlspecialchars($will['type']) . "</td><td>" . htmlspecialchars($will['verification_status']) . "</td><td>" . htmlspecialchars($will['updated_at']) . "</td></tr>";
    }
    $message .= "</tbody></table>";
} else {
    $message .= "<p>No will documents recorded.</p>";
}
                
$message .= "</div>
            
            <div class='section'>
                <h3 class='section-title'>📊 Distribution Plan</h3>";
                
if (count($assets) > 0 && count($beneficiaries) > 0) {
    $message .= "<table><thead><tr><th>Beneficiary</th><th>Allocation %</th><th>Estimated Amount</th></tr></thead><tbody>";
    foreach ($beneficiaries as $beneficiary) {
        $allocAmount = ($totalValue * floatval($beneficiary['allocation_percentage'])) / 100;
        $message .= "<tr><td>" . htmlspecialchars($beneficiary['name']) . "</td><td>" . floatval($beneficiary['allocation_percentage']) . "%</td><td>$" . number_format($allocAmount, 2) . "</td></tr>";
    }
    $message .= "</tbody></table>";
} else {
    $message .= "<p>Distribution plan incomplete. Please add assets and beneficiaries.</p>";
}
                
$message .= "</div>
            
            <div class='warning'>
                <p><strong>⚠️ IMPORTANT:</strong> This is an automated message from the Digital Asset Inheritance System (DAIS).</p>
                <p>Please take appropriate action regarding these digital assets.</p>
            </div>
        </div>
        <div class='footer'>
            <p>This is an automated message. Please do not reply to this email.</p>
            <p>&copy; " . date('Y') . " DAIS - Digital Asset Inheritance System</p>
        </div>
    </div>
</body>
</html>";

// Send email using PHP mail function
$headers = "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";
$headers .= "From: DAIS Legacy System <noreply@dais-system.com>\r\n";
$headers .= "Reply-To: " . $user['email'] . "\r\n";

$email_sent = mail($emergency_email, $subject, $message, $headers);

if ($email_sent) {
    // Log the dispatch
    $logFile = 'legacy_dispatch_log.txt';
    $logEntry = date('Y-m-d H:i:s') . " - Data sent to: " . $emergency_email . " for user: " . $user['email'] . "\n";
    file_put_contents($logFile, $logEntry, FILE_APPEND);
    
    echo json_encode([
        'success' => true,
        'message' => 'Legacy data has been sent to ' . $emergency_email
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to send email. Please check your server mail configuration.'
    ]);
}
?>