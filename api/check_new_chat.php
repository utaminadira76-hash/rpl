<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false]);
    exit();
}

$db = new mysqli('localhost', 'root', '', 'bookbase');
$userId = $_SESSION['user_id'];
$role = $_SESSION['role'];

if ($role === 'admin') {
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM chats WHERE sender = 'user' AND is_read = 0");
} else {
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM chats WHERE user_id = ? AND sender = 'admin' AND is_read = 0");
    $stmt->bind_param("i", $userId);
}

$stmt->execute();
$result = $stmt->get_result();
$count = $result->fetch_assoc()['count'];

echo json_encode(['success' => true, 'new_messages' => $count]);
$db->close();
?>