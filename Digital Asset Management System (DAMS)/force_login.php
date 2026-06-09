<?php
session_start();

// Force login directly
$_SESSION['admin_id'] = 1;
$_SESSION['admin_username'] = 'admin';
$_SESSION['admin_name'] = 'Super Admin';
$_SESSION['admin_role'] = 'super_admin';

echo "✅ Session created!<br>";
echo "Admin ID: " . $_SESSION['admin_id'] . "<br>";
echo "Username: " . $_SESSION['admin_username'] . "<br>";
echo "<br><a href='admin_dashboard.php'>Click here to go to Admin Dashboard</a>";
?>