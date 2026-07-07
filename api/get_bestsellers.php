<?php

header('Content-Type: application/json');
session_start();

require_once '../config/database.php';

if (!isOwner()) {
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized'
    ]);
    exit;
}

$db = new mysqli('localhost', 'root', '', 'bookbase');

if ($db->connect_error) {
    echo json_encode([
        'success' => false,
        'message' => 'Koneksi database gagal'
    ]);
    exit;
}

$sql = "
    SELECT
        b.id,
        b.title,
        b.author,
        b.price,
        b.cover,
        SUM(oi.qty) AS total_sold,
        SUM(oi.qty * b.price) AS total_revenue
    FROM order_items oi
    INNER JOIN books b
        ON oi.book_id = b.id
    INNER JOIN orders o
        ON oi.order_id = o.id
    WHERE o.status = 'Selesai'
    GROUP BY b.id
    ORDER BY total_sold DESC
    LIMIT 5
";

$result = $db->query($sql);

$data = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode([
    'success' => true,
    'data' => $data
]);

$db->close();