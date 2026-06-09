<?php
// register.php - User Registration API
session_start();
header('Content-Type: application/json');
require_once 'config.php';

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$name = trim($input['name'] ?? '');
$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';

// Validate input
if (empty($name) || empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit;
}

if (strlen($password) < 4) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 4 characters']);
    exit;
}

// Create user
$result = createUser($name, $email, $password);

if ($result['success']) {
    // Start session for auto-login
    $_SESSION['user_id'] = $result['user_id'];
    $_SESSION['user_name'] = $name;
    $_SESSION['user_email'] = $email;
    
    echo json_encode([
        'success' => true, 
        'message' => 'Registration successful',
        'user' => [
            'id' => $result['user_id'],
            'name' => $name,
            'email' => $email
        ]
    ]);
} else {
    echo json_encode(['success' => false, 'message' => $result['message']]);
}
?>