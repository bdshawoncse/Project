<?php
require_once 'config.php';

$username = 'admin';
$password = 'admin123';

$conn = getConnection();

// Check if table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'admin_users'");
if ($tableCheck->num_rows == 0) {
    die("❌ admin_users table does not exist!");
}

// Query the admin user
$sql = "SELECT * FROM admin_users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

echo "<h2>Admin Authentication Test</h2>";

if ($row = $result->fetch_assoc()) {
    echo "✅ Admin user found in database!<br>";
    echo "Username: " . $row['username'] . "<br>";
    echo "Email: " . $row['email'] . "<br>";
    echo "Role: " . $row['role'] . "<br>";
    
    if (password_verify($password, $row['password'])) {
        echo "✅✅✅ PASSWORD IS CORRECT! You can login with:<br>";
        echo "<strong>Username: admin</strong><br>";
        echo "<strong>Password: admin123</strong><br>";
    } else {
        echo "❌ Password verification failed!<br>";
        echo "Hash in DB: " . $row['password'] . "<br>";
    }
} else {
    echo "❌ No admin user found with username: " . $username . "<br>";
}

$stmt->close();
$conn->close();
?>