<?php
header('Content-Type: application/json');
session_start();
require_once '../config/database.php';

if (!isOwner()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Total pendapatan
$revenueStmt = $db->prepare("SELECT COALESCE(SUM(total), 0) as total FROM orders WHERE status = 'Selesai'");
$revenueStmt->execute();
$totalRevenue = $revenueStmt->fetch(PDO::FETCH_ASSOC)['total'];

// Total pesanan selesai
$orderStmt = $db->prepare("SELECT COUNT(*) as total FROM orders WHERE status = 'Selesai'");
$orderStmt->execute();
$totalOrders = $orderStmt->fetch(PDO::FETCH_ASSOC)['total'];

// Total buku terjual
$soldStmt = $db->prepare("
    SELECT COALESCE(SUM(oi.qty), 0) as total
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    WHERE o.status = 'Selesai'
");
$soldStmt->execute();
$totalBooksSold = $soldStmt->fetch(PDO::FETCH_ASSOC)['total'];

// Rata-rata
$avg = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

// Monthly revenue
$monthlyStmt = $db->prepare("
    SELECT MONTH(created_at) as month, COALESCE(SUM(total), 0) as revenue
    FROM orders
    WHERE status = 'Selesai' AND YEAR(created_at) = YEAR(CURDATE())
    GROUP BY MONTH(created_at)
    ORDER BY month
");
$monthlyStmt->execute();
$monthlyData = [];
for ($i = 1; $i <= 12; $i++) {
    $monthlyData[$i] = 0;
}
while ($row = $monthlyStmt->fetch(PDO::FETCH_ASSOC)) {
    $monthlyData[$row['month']] = floatval($row['revenue']);
}

// Pending orders
$pendingStmt = $db->prepare("SELECT COUNT(*) as total FROM orders WHERE status = 'Lunas'");
$pendingStmt->execute();
$pendingOrders = $pendingStmt->fetch(PDO::FETCH_ASSOC)['total'];

echo json_encode([
    'success' => true,
    'total_revenue' => $totalRevenue,
    'total_orders' => $totalOrders,
    'total_books_sold' => $totalBooksSold,
    'average_order' => round($avg, 2),
    'monthly_revenue' => array_values($monthlyData),
    'pending_orders' => $pendingOrders
]);
?>