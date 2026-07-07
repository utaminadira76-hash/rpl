<?php
header('Content-Type: application/json');
session_start();
require_once '../config/database.php';

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if (!isset($_FILES['cover']) || $_FILES['cover']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'File tidak valid']);
    exit();
}

$file = $_FILES['cover'];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$allowed = ['jpg', 'jpeg', 'png', 'gif'];

if (!in_array($ext, $allowed)) {
    echo json_encode(['success' => false, 'message' => 'Hanya JPG, PNG, GIF']);
    exit();
}

if ($file['size'] > 2 * 1024 * 1024) {
    echo json_encode(['success' => false, 'message' => 'Maksimal 2MB']);
    exit();
}

$newName = 'book_' . time() . '.' . $ext;
$uploadPath = '../pict/' . $newName;

if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
    echo json_encode(['success' => true, 'message' => 'Upload berhasil', 'cover' => 'pict/' . $newName]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal upload']);
}
?>