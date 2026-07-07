<?php
session_start();
require_once 'config/database.php';
if (!isset($_SESSION['user_id'])) { header("Location: auth/login.php"); exit(); }
$userFullname = $_SESSION['fullname'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Library - BookBase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css?v=2">
</head>
<body>
<div class="d-flex" id="wrapper">
    <div class="bg-dark text-white" id="sidebar-wrapper">
        <div class="sidebar-heading text-center py-4"><h4 class="fw-bold">📚 BookBase</h4></div>
        <div class="list-group list-group-flush">
            <a href="index.php" class="list-group-item list-group-item-action bg-dark text-white"><i class="bi bi-shop me-2"></i> Toko Buku</a>
            <a href="my-library.php" class="list-group-item list-group-item-action bg-dark text-white active"><i class="bi bi-collection me-2"></i> My Library</a>
            <a href="auth/logout.php" class="list-group-item list-group-item-action bg-dark text-white mt-3"><i class="bi bi-box-arrow-right me-2"></i> Logout (<?= htmlspecialchars($userFullname) ?>)</a>
        </div>
    </div>
    <div id="page-content-wrapper">
        <div class="container-fluid px-4 py-4">
            <h4 class="fw-bold mb-1">📖 My Library</h4>
            <p class="text-muted mb-4">Ebook yang sudah kamu beli</p>
            <div class="row g-3" id="ebookList"></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
async function loadEbooks() {
    const res = await fetch('api/get_user_ebooks.php');
    const result = await res.json();
    const container = document.getElementById('ebookList');
    
    if (!result.success || result.data.length === 0) {
        container.innerHTML = '<div class="col-12 text-center py-5 text-muted"><i class="bi bi-book" style="font-size:4rem;"></i><p class="mt-3">Belum ada ebook. Belanja dulu ya!</p><a href="index.php" class="btn btn-primary mt-2">Belanja Sekarang</a></div>';
        return;
    }
    
    container.innerHTML = result.data.map(b => `
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex gap-3 align-items-center">
                    <img src="${b.cover || 'pict/Filosofi Teras.jpg'}" style="width:60px;height:85px;object-fit:cover;border-radius:8px;" onerror="this.src='pict/Filosofi Teras.jpg'">
                    <div class="flex-grow-1">
                        <h6 class="fw-bold mb-1">${b.title}</h6>
                        <small class="text-success"><i class="bi bi-check-circle"></i> Dibeli</small>
                    </div>
                    <a href="ebooks/${b.filename || 'sample-book.pdf'}" class="btn btn-primary btn-sm" download>
                        <i class="bi bi-download me-1"></i> Download
                    </a>
                </div>
            </div>
        </div>
    `).join('');
}

loadEbooks();
</script>
</body>
</html>