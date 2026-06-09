<?php
session_start();
require_once 'config.php';

echo "<h2>Login Test</h2>";

// Try to login with existing user from your database
$email = "amitkarmokar2000@gmail.com";
$password = "test123"; // You need to know what password was used for this account

$result = verifyUser($email, $password);

echo "<pre>";
echo "Testing email: " . $email . "\n";
echo "Result: ";
print_r($result);
echo "</pre>";

if ($result['success']) {
    $_SESSION['user_id'] = $result['user']['id'];
    $_SESSION['user_name'] = $result['user']['name'];
    $_SESSION['user_email'] = $result['user']['email'];
    
    echo "<p style='color:green'>✓ Login successful! Session variables set.</p>";
    echo "<p>Session data: " . print_r($_SESSION, true) . "</p>";
    echo "<a href='user-dashboard.php'>Go to Dashboard</a>";
} else {
    echo "<p style='color:red'>✗ Login failed: " . $result['message'] . "</p>";
    echo "<p>Note: You need to use the correct password for this email address.</p>";
}
?>