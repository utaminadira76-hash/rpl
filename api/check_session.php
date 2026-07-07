<?php
session_start();
require_once __DIR__ . '/../config/database.php';

// Cek login
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized', 'message' => 'Silakan login terlebih dahulu']);
    exit();
}

// Return user info
echo json_encode([
    'success' => true,
    'user' => [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'],
        'fullname' => $_SESSION['fullname'],
        'role' => $_SESSION['role']
    ]
]);
?>