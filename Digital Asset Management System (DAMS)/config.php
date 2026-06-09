<?php
// config.php - Database configuration
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'users_db');

function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die(json_encode(['success' => false, 'message' => 'Connection failed: ' . $conn->connect_error]));
    }
    
    $conn->set_charset("utf8mb4");
    return $conn;
}

function getUserByEmail($email) {
    $sql = "SELECT * FROM users WHERE email = ?";
    $conn = getConnection();
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return null;
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

function getUserById($id) {
    $sql = "SELECT id, name, email FROM users WHERE id = ?";
    $conn = getConnection();
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return null;
    }
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

function createUser($name, $email, $password) {
    $conn = getConnection();
    
    // Check if email exists
    $checkSql = "SELECT id FROM users WHERE email = ?";
    $checkStmt = $conn->prepare($checkSql);
    if (!$checkStmt) {
        return ["success" => false, "message" => "Database prepare error: " . $conn->error];
    }
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    
    if ($checkResult->num_rows > 0) {
        return ["success" => false, "message" => "Email already exists"];
    }
    
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return ["success" => false, "message" => "Database prepare error: " . $conn->error];
    }
    $stmt->bind_param("sss", $name, $email, $hashedPassword);
    
    if ($stmt->execute()) {
        return ["success" => true, "user_id" => $conn->insert_id];
    } else {
        return ["success" => false, "message" => $stmt->error];
    }
}

function verifyUser($email, $password) {
    $user = getUserByEmail($email);
    
    if (!$user) {
        return ["success" => false, "message" => "Email not found"];
    }
    
    if (password_verify($password, $user['password'])) {
        return [
            "success" => true,
            "user" => [
                "id" => $user['id'],
                "name" => $user['name'],
                "email" => $user['email']
            ]
        ];
    } else {
        return ["success" => false, "message" => "Invalid password"];
    }
}
?>