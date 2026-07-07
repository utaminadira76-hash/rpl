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

// Admin lihat semua, user lihat punya sendiri
if ($role === 'admin') {
    $query = "SELECT c.*, u.fullname FROM chats c JOIN users u ON c.user_id = u.id ORDER BY c.created_at ASC LIMIT 100";
    $stmt = $db->prepare($query);
} else {
    $query = "SELECT * FROM chats WHERE user_id = ? ORDER BY created_at ASC LIMIT 100";
    $stmt = $db->prepare($query);
    $stmt->bind_param("i", $userId);
}

$stmt->execute();
$result = $stmt->get_result();
$chats = [];

while ($row = $result->fetch_assoc()) {
    $chats[] = $row;
}

// Tandai sudah dibaca
if ($role === 'admin') {
    $db->query("UPDATE chats SET is_read = 1 WHERE sender = 'user' AND is_read = 0");
} else {
    $stmt2 = $db->prepare("UPDATE chats SET is_read = 1 WHERE user_id = ? AND sender = 'admin' AND is_read = 0");
    $stmt2->bind_param("i", $userId);
    $stmt2->execute();
}

echo json_encode(['success' => true, 'data' => $chats]);
$db->close();
?>