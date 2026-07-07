<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Login dulu']);
    exit();
}

$db = new mysqli('localhost', 'root', '', 'bookbase');
$userId = $_SESSION['user_id'];
$sender = $_SESSION['role'] === 'admin' ? 'admin' : 'user';
$message = trim($_POST['message'] ?? '');

if (empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Pesan kosong']);
    exit();
}

$stmt = $db->prepare("INSERT INTO chats (user_id, sender, message) VALUES (?, ?, ?)");
$stmt->bind_param("iss", $userId, $sender, $message);
$stmt->execute();

echo json_encode(['success' => true, 'message' => 'Pesan terkirim']);
$db->close();
?>