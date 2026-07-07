<?php
session_start();
require_once 'config/database.php';
redirectIfNotRole('owner');
$userFullname = $_SESSION['fullname'];
$currentDate = date('l, d F Y');

// Ambil data dashboard
$db = new mysqli('localhost', 'root', '', 'bookbase');

// Total Pendapatan
$rev = $db->query("SELECT COALESCE(SUM(total),0) as total FROM orders WHERE status='Selesai'")->fetch_assoc();
$totalRevenue = $rev['total'];

// Total Pesanan Selesai
$ord = $db->query("SELECT COUNT(*) as total FROM orders WHERE status='Selesai'")->fetch_assoc();
$totalOrders = $ord['total'];

// Total Buku Terjual
$sold = $db->query("SELECT COALESCE(SUM(oi.qty),0) as total FROM order_items oi JOIN orders o ON oi.order_id=o.id WHERE o.status='Selesai'")->fetch_assoc();
$totalBooksSold = $sold['total'];

// Rata-rata
$avg = $totalOrders > 0 ? round($totalRevenue / $totalOrders, 2) : 0;

// Pesanan pending
$pending = $db->query("SELECT COUNT(*) as total FROM orders WHERE status='Lunas'")->fetch_assoc();
$pendingOrders = $pending['total'];

$db->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookBase - Owner Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css?v=2">
</head>
<body>
<div class="d-flex" id="wrapper">
    <div class="bg-dark text-white" id="sidebar-wrapper">
        <div class="sidebar-heading text-center py-4"><h4 class="fw-bold">📚 BookBase</h4><small class="text-white-50">Owner Panel</small></div>
        <div class="list-group list-group-flush" id="owner-menu">
            <li class="list-group-item bg-dark text-white-50 disabled px-3 py-2 small text-uppercase">Dashboard</li>
            <a href="#" class="list-group-item list-group-item-action bg-dark text-white menu-item active" data-page="dashboard"><i class="bi bi-speedometer2 me-2"></i> Overview</a>
            <a href="#" class="list-group-item list-group-item-action bg-dark text-white menu-item" data-page="bestseller"><i class="bi bi-trophy me-2"></i> Buku Terlaris</a>
            <li class="list-group-item bg-dark text-white-50 disabled px-3 py-2 small text-uppercase mt-3">Laporan</li>
            <a href="#" class="list-group-item list-group-item-action bg-dark text-white menu-item" data-page="sales"><i class="bi bi-graph-up me-2"></i> Laporan Penjualan</a>
            <li class="list-group-item bg-dark text-white-50 disabled px-3 py-2 small text-uppercase mt-3">Navigasi</li>
            <a href="admin.php" class="list-group-item list-group-item-action bg-dark text-white"><i class="bi bi-gear me-2"></i> Admin Panel</a>
            <a href="auth/logout.php" class="list-group-item list-group-item-action bg-dark text-white"><i class="bi bi-box-arrow-right me-2"></i> Logout (<?= htmlspecialchars($userFullname) ?>)</a>
        </div>
    </div>

    <div id="page-content-wrapper">
        <div class="container-fluid px-4 py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div><h4 class="mb-0 fw-bold" id="pageTitle">Dashboard Overview</h4><p class="text-muted mb-0" id="pageSubtitle">Ringkasan performa toko buku</p></div>
                <div class="d-flex align-items-center gap-2"><span class="text-muted small"><?= $currentDate ?></span><div class="rounded-circle bg-success d-flex align-items-center justify-content-center text-white fw-bold" style="width:40px;height:40px;">O</div></div>
            </div>

            <!-- Section Dashboard -->
            <div id="section-dashboard">
                <div class="row g-3 mb-4">
                    <div class="col-6 col-xl-3"><div class="card border-0 shadow-sm stat-card bg-gradient-primary text-white"><div class="card-body"><p class="mb-1 small opacity-75">Total Pendapatan</p>
                    <h3 class="mb-0 fw-bold">
    Rp <?= number_format($totalRevenue, 0, ',', '.') ?>
</h3>
                    <small class="opacity-75">Dari <?= $totalOrders ?> pesanan selesai</small></div></div></div>
                    <div class="col-6 col-xl-3"><div class="card border-0 shadow-sm stat-card bg-gradient-success text-white"><div class="card-body"><p class="mb-1 small opacity-75">Total Pesanan</p><h3 class="mb-0 fw-bold"><?= $totalOrders ?></h3><small class="opacity-75">Pesanan selesai</small></div></div></div>
                    <div class="col-6 col-xl-3"><div class="card border-0 shadow-sm stat-card bg-gradient-warning text-white"><div class="card-body"><p class="mb-1 small opacity-75">Buku Terjual</p><h3 class="mb-0 fw-bold"><?= $totalBooksSold ?></h3><small class="opacity-75">Total eksemplar</small></div></div></div>
                    <div class="col-6 col-xl-3"><div class="card border-0 shadow-sm stat-card bg-gradient-info text-white"><div class="card-body"><p class="mb-1 small opacity-75">Rata-rata</p><h3 class="mb-0 fw-bold">
    Rp <?= number_format($avg, 0, ',', '.') ?>
</h3><small class="opacity-75">Per pesanan</small></div></div></div>
                </div>
                <?php if($pendingOrders > 0): ?><div class="alert alert-warning"><i class="bi bi-bell me-2"></i>Ada <strong><?= $pendingOrders ?></strong> pesanan baru menunggu diproses!</div><?php endif; ?>
            </div>

            <!-- Section Bestseller -->
            <div id="section-bestseller" style="display:none;"><div class="card border-0 shadow-sm"><div class="card-header bg-white fw-bold"><i class="bi bi-trophy me-2"></i>Top 5 Buku Terlaris</div><div class="card-body p-0"><table class="table table-hover mb-0"><thead class="table-dark"><tr><th>#</th><th>Judul</th><th>Penulis</th><th>Terjual</th><th>Pendapatan</th></tr></thead><tbody id="bestsellerBody"><tr><td colspan="5" class="text-center py-4">Memuat...</td></tr></tbody></table></div></div></div>

            <!-- Section Sales -->
            <div id="section-sales" style="display:none;">
                <div class="card border-0 shadow-sm"><div class="card-header bg-white fw-bold"><i class="bi bi-list-ul me-2"></i>Laporan Penjualan</div><div class="card-body p-0"><table class="table table-hover mb-0"><thead class="table-dark"><tr><th>Invoice</th><th>Tanggal</th><th>Pembeli</th><th>Total</th><th>Status</th></tr></thead><tbody id="salesBody"><tr><td colspan="5" class="text-center py-4">Memuat...</td></tr></tbody></table></div></div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('#owner-menu .menu-item').forEach(m=>m.addEventListener('click',function(e){e.preventDefault();document.querySelectorAll('#owner-menu .menu-item').forEach(x=>x.classList.remove('active'));this.classList.add('active');
    const p=this.dataset.page;
    document.getElementById('section-dashboard').style.display=p==='dashboard'?'block':'none';
    document.getElementById('section-bestseller').style.display=p==='bestseller'?'block':'none';
    document.getElementById('section-sales').style.display=p==='sales'?'block':'none';
    document.getElementById('pageTitle').textContent=p==='dashboard'?'Dashboard Overview':p==='bestseller'?'Buku Terlaris':'Laporan Penjualan';
    document.getElementById('pageSubtitle').textContent=p==='dashboard'?'Ringkasan performa':p==='bestseller'?'Top 5 buku terlaris':'Detail transaksi';
    if(p==='bestseller')loadBestseller();if(p==='sales')loadSales();
}));

async function loadBestseller(){
    const t=document.getElementById('bestsellerBody');
    try{
        const r=await fetch('api/get_bestsellers.php'),d=await r.json();
        if(d.success&&d.data.length){
            t.innerHTML=d.data.map((b,i)=>`<tr><td>${i+1===1?'🥇':i+1===2?'🥈':i+1===3?'🥉':i+1}</td><td><strong>${b.title}</strong></td><td>${b.author}</td><td><span class="badge bg-success">${b.total_sold} terjual</span></td><td>
    Rp ${parseFloat(b.total_revenue).toLocaleString('id-ID')}
</td></tr>`).join('');
        }else{t.innerHTML='<tr><td colspan="5" class="text-center py-4">Belum ada data</td></tr>';}
    }catch(e){}
}

async function loadSales(){
    const t=document.getElementById('salesBody');
    try{
        const r=await fetch('api/get_orders.php'),d=await r.json();
        if(d.success&&d.data.length){
            t.innerHTML=d.data.map(o=>`<tr><td><strong>${o.invoice}</strong></td><td>${o.created_at?.substring(0,10)||'-'}</td><td>${o.buyer_name}</td><td>
    Rp ${parseFloat(o.total).toLocaleString('id-ID')}
</td><td><span class="badge bg-${o.status==='Selesai'?'success':o.status==='Lunas'?'warning':'info'}">${o.status}</span></td></tr>`).join('');
        }else{t.innerHTML='<tr><td colspan="5" class="text-center py-4">Belum ada transaksi</td></tr>';}
    }catch(e){}
}
</script>
</body>
</html>