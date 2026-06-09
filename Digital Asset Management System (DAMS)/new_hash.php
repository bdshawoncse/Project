<?php
$password = 'admin123';
$new_hash = password_hash($password, PASSWORD_DEFAULT);
echo "Password: admin123<br>";
echo "New Hash: " . $new_hash . "<br>";
echo "<br><strong>Copy this SQL and run it in phpMyAdmin:</strong><br>";
echo "UPDATE admin_users SET password = '" . $new_hash . "' WHERE username = 'admin';";
?>