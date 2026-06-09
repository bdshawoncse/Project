<?php
require_once 'config.php';

$conn = getConnection();
$sql = "SELECT * FROM admin_users WHERE username = 'admin'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

$password = 'admin123';

echo "<h2>Testing Admin Login</h2>";

if ($row) {
    echo "✅ Admin user found: " . $row['username'] . "<br>";
    
    if (password_verify($password, $row['password'])) {
        echo "✅✅✅ PASSWORD IS CORRECT!<br>";
        echo "<strong>You can now login with:</strong><br>";
        echo "Username: admin<br>";
        echo "Password: admin123<br>";
    } else {
        echo "❌ Password still incorrect<br>";
    }
} else {
    echo "❌ Admin user not found<br>";
}

$conn->close();
?>