<?php
session_start();

// Set session manually
$_SESSION['admin_id'] = 1;
$_SESSION['admin_username'] = 'admin';
$_SESSION['admin_name'] = 'Admin';
$_SESSION['admin_role'] = 'super_admin';

echo "<h1>Admin Dashboard (Simple Version)</h1>";
echo "<p>Welcome Admin!</p>";
echo "<p>Session ID: " . session_id() . "</p>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";
echo "<a href='admin_logout.php'>Logout</a>";
?>