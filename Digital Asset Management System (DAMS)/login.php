<?php
// login.php - User Login API
session_start();
header('Content-Type: application/json');
require_once 'config.php';

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Email and password required']);
    exit;
}

// Verify user
$result = verifyUser($email, $password);

if ($result['success']) {
    $_SESSION['user_id'] = $result['user']['id'];
    $_SESSION['user_name'] = $result['user']['name'];
    $_SESSION['user_email'] = $result['user']['email'];
    
    echo json_encode([
        'success' => true,
        'message' => 'Login successful',
        'user' => [
            'id' => $result['user']['id'],
            'name' => $result['user']['name'],
            'email' => $result['user']['email']
        ]
    ]);
} else {
    echo json_encode(['success' => false, 'message' => $result['message']]);
}
?>