<?php

header('Content-Type: application/json');
require_once '../config/database.php';

$db = new mysqli('localhost', 'root', '', 'bookbase');

if ($db->connect_error) {
    echo json_encode([
        'success' => false,
        'message' => 'Koneksi database gagal'
    ]);
    exit;
}

$query = "
    SELECT
        id,
        title,
        author,
        category,
        price,
        stock,
        cover
    FROM books
    ORDER BY id DESC
";

$result = $db->query($query);

$books = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $books[] = $row;
    }
}

echo json_encode([
    'success' => true,
    'data' => $books
]);

$db->close();