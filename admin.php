<?php
session_start();
require_once 'config/database.php';
redirectIfNotRole('admin');
$userFullname = $_SESSION['fullname'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookBase - Admin Panel</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/styles.css?v=2">
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- ==================== ADMIN SIDEBAR ==================== -->
        <div class="bg-dark text-white" id="sidebar-wrapper">
            <div class="sidebar-heading text-center py-4">
                <h4 class="fw-bold">📚 BookBase</h4>
                <small class="text-white-50">Admin Panel</small>
            </div>
            <div class="list-group list-group-flush" id="admin-menu">
                <li class="list-group-item bg-dark text-white-50 disabled px-3 py-2 small text-uppercase">
                    Menu
                </li>
                <a href="#" class="list-group-item list-group-item-action bg-dark text-white menu-item active" data-page="books">
                    <i class="bi bi-book me-2"></i> Kelola Buku
                </a>
                <a href="#" class="list-group-item list-group-item-action bg-dark text-white menu-item" data-page="orders">
                    <i class="bi bi-receipt me-2"></i> Pesanan Masuk
                </a>
                
                <a href="#" class="list-group-item list-group-item-action bg-dark text-white menu-item" data-page="customers">
    <i class="bi bi-people me-2"></i> Kelola Pelanggan
</a>

                <a href="#" class="list-group-item list-group-item-action bg-dark text-white menu-item" data-page="history">
                    <i class="bi bi-clock-history me-2"></i> Riwayat Pesanan
                </a>
                
                <li class="list-group-item bg-dark text-white-50 disabled px-3 py-2 small text-uppercase mt-3">
                    Akun
                </li>
                <a href="auth/logout.php" class="list-group-item list-group-item-action bg-dark text-white">
                     <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a>
            </div>
        </div>
        <!-- ==================== END SIDEBAR ==================== -->

        <!-- ==================== MAIN CONTENT ==================== -->
        <div id="page-content-wrapper">
            <div class="container-fluid px-4 py-4">
                
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="mb-0 fw-bold" id="pageTitle">Kelola Buku</h4>
                        <p class="text-muted mb-0" id="pageSubtitle">Manajemen data buku</p>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="badge bg-warning text-dark" id="pendingOrdersBadge" style="display:none;">
                            <i class="bi bi-bell"></i> <span id="pendingCount">0</span> Pesanan Baru
                        </span>
                        <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold" style="width: 40px; height: 40px;">
                            A
                        </div>
                    </div>
                </div>

                <!-- ==================== SECTION: KELOLA BUKU ==================== -->
                <div id="section-books">
                    <!-- Toolbar -->
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <div class="input-group" style="max-width: 300px;">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" id="searchBookAdmin" placeholder="Cari buku...">
                        </div>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBookModal">
                            <i class="bi bi-plus-circle me-2"></i>Tambah Buku
                        </button>
                    </div>

                    <!-- Table Buku -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0" id="bookTable">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>Sampul</th>
                                            <th>Judul</th>
                                            <th>Penulis</th>
                                            <th>Kategori</th>
                                            <th>Harga</th>
                                            <th>Stok</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="bookTableBody">
                                        <!-- Data akan diisi JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ==================== SECTION: PESANAN MASUK ==================== -->
                <div id="section-orders" style="display: none;">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Invoice</th>
                                            <th>Tanggal</th>
                                            <th>Item</th>
                                            <th>Total</th>
                                            <th>Metode</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="orderTableBody">
                                        <!-- Data pesanan -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

<!-- Section: Kelola Pelanggan -->
<div id="section-customers" style="display: none;">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr><th>#</th><th>Username</th><th>Nama</th><th>Email</th><th>Role</th><th>Tanggal</th><th>Aksi</th></tr>
                    </thead>
                    <tbody id="customerTableBody"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

                <!-- ==================== SECTION: RIWAYAT PESANAN ==================== -->
                <div id="section-history" style="display: none;">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Invoice</th>
                                            <th>Tanggal</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="historyTableBody">
                                        <!-- Riwayat -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- ==================== END MAIN CONTENT ==================== -->
    </div>

    <!-- ==================== MODAL: TAMBAH BUKU ==================== -->
    <div class="modal fade" id="addBookModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Tambah Buku Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
<form id="addBookForm" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Judul Buku</label>
                            <input type="text" class="form-control" id="bookTitle" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Penulis</label>
                            <input type="text" class="form-control" id="bookAuthor" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select class="form-control" id="bookCategory">
                                <option value="All">All</option>
                                <option value="Fantasy">Fantasy</option>
                                <option value="Sci-Fi">Sci-Fi</option>
                                <option value="Drama">Drama</option>
                                <option value="Romance">Romance</option>
                                <option value="Thriller">Thriller</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label">Harga (Rp)</label>
                                <input type="number" class="form-control" id="bookPrice" min="0" step="0.01" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label">Stok</label>
                                <input type="number" class="form-control" id="bookStock" min="0" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Upload Sampul</label>
                            <input
    type="file"
    class="form-control"
    id="bookCover"
    name="cover"
    accept="image/*"
    onchange="handleCoverUpload(this)">
                            <small class="text-muted">Format: JPG, PNG, GIF (Max 2MB)</small>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="addBook()">
                        <i class="bi bi-check-lg me-2"></i>Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL: EDIT STOK ==================== -->
    <div class="modal fade" id="editStockModal" tabindex="-1">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Edit Stok</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-1">Judul: <strong id="editStockTitle"></strong></p>
                    <div class="mb-3">
                        <label class="form-label">Stok Baru</label>
                        <input type="number" class="form-control" id="editStockValue" min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-warning" onclick="saveStock()">Simpan</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Chat Widget Admin -->
<div style="position:fixed;bottom:30px;left:30px;z-index:1060;">
    <button id="chatToggleAdmin" class="btn btn-primary rounded-circle shadow-lg" style="width:58px;height:58px;font-size:1.4rem;animation:pulse 2s infinite;">
        <i class="bi bi-chat-dots"></i>
        <span id="chatBadgeAdmin" class="badge bg-danger rounded-circle" style="position:absolute;top:-5px;right:-5px;display:none;">0</span>
    </button>
</div>

<div id="chatPanelAdmin" style="position:fixed;bottom:100px;left:30px;width:380px;height:480px;background:white;border-radius:16px;box-shadow:0 10px 40px rgba(0,0,0,0.2);z-index:1050;display:none;flex-direction:column;">
    <div style="background:#0d6efd;color:white;padding:15px;border-radius:16px 16px 0 0;display:flex;justify-content:space-between;align-items:center;">
        <strong><i class="bi bi-headset me-2"></i>Chat Customer</strong>
        <button id="closeChatAdmin" class="btn-close btn-close-white"></button>
    </div>
    <div id="chatMessagesAdmin" style="flex:1;overflow-y:auto;padding:15px;background:#f1f5f9;">
        <div class="text-center text-muted small py-3">👋 Pesan dari pembeli muncul di sini</div>
    </div>
    <div style="padding:10px;border-top:1px solid #e2e8f0;display:flex;gap:8px;">
        <input type="text" id="chatInputAdmin" class="form-control" placeholder="Balas pesan..." style="border-radius:20px;">
        <button id="sendChatAdmin" class="btn btn-primary rounded-circle" style="width:40px;height:40px;padding:0;"><i class="bi bi-send"></i></button>
    </div>
</div>

    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Admin JS -->
     <script>
// ==================== ADMIN DATA ====================
let books = [];
let orders = [];
let editStockId = null;

// Fetch books
async function fetchBooks() {
    try {
        const response = await fetch('api/get_books.php');
        const result = await response.json();
        if (result.success) {
            books = result.data;
            renderBookTable();
        }
    } catch (error) {
        console.error('Error fetching books:', error);
    }
}

// Render tabel buku
function renderBookTable(filter = '') {
    const tbody = document.getElementById('bookTableBody');

    const filtered = books.filter(book =>
        (book.title || '').toLowerCase().includes(filter.toLowerCase()) ||
        (book.author || '').toLowerCase().includes(filter.toLowerCase())
    );

    if (filtered.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="8" class="text-center py-4">
                    Tidak ada buku
                </td>
            </tr>
        `;
        return;
    }

    tbody.innerHTML = filtered.map((book, index) => `
        <tr>
            <td>${index + 1}</td>

            <td>
                <img
                    src="${book.cover || 'pict/default-cover.jpg'}"
                    style="width:40px;height:55px;object-fit:cover;border-radius:6px;"
                    onerror="this.src='pict/default-cover.jpg'">
            </td>

            <td>${book.title}</td>

            <td>${book.author}</td>

            <td>${book.category || '-'}</td>

            <td>
                Rp ${parseFloat(book.price || 0).toLocaleString('id-ID')}
            </td>

            <td>
                <span class="badge ${
                    book.stock > 5
                        ? 'bg-success'
                        : book.stock > 0
                        ? 'bg-warning'
                        : 'bg-danger'
                }">
                    ${book.stock}
                </span>
            </td>

            <td>
                <button
                    class="btn btn-warning btn-sm me-1"
                    onclick="openEditStock(${book.id})">
                    <i class="bi bi-pencil"></i>
                </button>

                <button
                    class="btn btn-danger btn-sm"
                    onclick="deleteBook(${book.id})">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>
    `).join('');
}

// Search buku
document.getElementById('searchBookAdmin')?.addEventListener('input', function() {
    renderBookTable(this.value);
});

// Tambah buku
window.addBook = async function() {
    const title = document.getElementById('bookTitle').value.trim();
    const author = document.getElementById('bookAuthor').value.trim();
    const price = parseFloat(document.getElementById('bookPrice').value);
    const stock = parseInt(document.getElementById('bookStock').value);
    let cover = 'pict/default-cover.jpg';
    
    if (!title || !author || isNaN(price) || isNaN(stock)) {
        alert('Isi semua field!');
        return;
    }
    
    // Upload cover jika ada file
    const coverFile = document.getElementById('bookCover').files[0];
    if (coverFile) {
        const uploadForm = new FormData();
        uploadForm.append('cover', coverFile);
        
        try {
            const uploadRes = await fetch('api/upload_cover.php', {
                method: 'POST',
                body: uploadForm
            });
            const uploadResult = await uploadRes.json();
            if (uploadResult.success) {
                cover = uploadResult.cover;
            }
        } catch(e) {}
    }
    
    try {
        const bookForm = new FormData();
        bookForm.append('title', title);
        bookForm.append('author', author);
        bookForm.append('price', price);
        bookForm.append('stock', stock);
        bookForm.append('cover', cover);
        
        const res = await fetch('api/add_book.php', {
            method: 'POST',
            body: bookForm
        });
        const result = await res.json();
        alert(result.message);
        if (result.success) {
            bootstrap.Modal.getInstance(document.getElementById('addBookModal')).hide();
            document.getElementById('addBookForm').reset();
            fetchBooks();
        }
    } catch(e) {
        alert('Gagal menambahkan buku');
    }
};

// Upload sampul (simulasi)
window.handleCoverUpload = function(input) {
    if (input.files && input.files[0]) {
        alert('📷 Simulasi upload: ' + input.files[0].name);
    }
};

// Edit stok
window.openEditStock = function(bookId) {
    const book = books.find(b => b.id == bookId);
    if (book) {
        editStockId = bookId;
        document.getElementById('editStockTitle').textContent = book.title;
        document.getElementById('editStockValue').value = book.stock;
        new bootstrap.Modal(document.getElementById('editStockModal')).show();
    }
};

window.saveStock = async function() {
    const newStock = parseInt(document.getElementById('editStockValue').value);
    if (isNaN(newStock) || newStock < 0) {
        alert('Stok tidak valid!');
        return;
    }
    
    try {
        const response = await fetch('api/edit_stock.php', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: editStockId, stock: newStock })
        });
        const result = await response.json();
        
        if (result.success) {
            alert('✅ ' + result.message);
            bootstrap.Modal.getInstance(document.getElementById('editStockModal')).hide();
            fetchBooks();
        } else {
            alert('❌ ' + result.message);
        }
    } catch (error) {
        alert('❌ Gagal terhubung');
    }
};

// Hapus buku
window.deleteBook = async function(bookId) {
    const book = books.find(b => b.id == bookId);
    if (!book || !confirm(`Hapus "${book.title}"?`)) return;
    
    try {
        const response = await fetch('api/delete_book.php', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: bookId })
        });
        const result = await response.json();
        alert(result.message);
        fetchBooks();
    } catch (error) {
        alert('❌ Gagal terhubung');
    }
};

// Fetch orders
async function fetchOrders() {
    try {
        const response = await fetch('api/get_orders.php');
        const result = await response.json();
        if (result.success) {
            orders = result.data;
            renderOrderTable();
            renderHistoryTable();
        }
    } catch (error) {
        console.error('Error fetching orders:', error);
    }
}

// Render pesanan masuk
function renderOrderTable() {
    const tbody = document.getElementById('orderTableBody');
    if (!tbody) return;
    
    const pending = orders.filter(o => o.status !== 'Selesai' && o.status !== 'Dibatalkan');
    
    if (pending.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada pesanan masuk</td></tr>';
    } else {
        tbody.innerHTML = pending.map(o => `
            <tr>
                <td><strong>${o.invoice}</strong></td>
                <td>${o.created_at ? o.created_at.substring(0,10) : '-'}</td>
                <td>${o.items || '-'}</td>
                <td>Rp ${parseFloat(o.total).toLocaleString('id-ID')}</td>
                <td>${o.payment_method || '-'}</td>
                <td><span class="badge bg-${o.status === 'Lunas' ? 'warning' : 'info'}">${o.status}</span></td>
                <td>
                    ${o.status === 'Lunas' ? 
                        `<button class="btn btn-sm btn-warning" onclick="updateOrderStatus(${o.id}, 'Diproses')">Proses</button>` : 
                        o.status === 'Diproses' ? 
                        `<button class="btn btn-sm btn-success" onclick="updateOrderStatus(${o.id}, 'Selesai')">Selesai</button>` : ''}
                </td>
            </tr>
        `).join('');
    }
    
    // Update badge
    const pendingCount = orders.filter(o => o.status === 'Lunas').length;
    const badge = document.getElementById('pendingOrdersBadge');
    const countEl = document.getElementById('pendingCount');
    if (badge && countEl) {
        badge.style.display = pendingCount > 0 ? 'inline-block' : 'none';
        countEl.textContent = pendingCount;
    }
}

// Render riwayat
function renderHistoryTable() {
    const tbody = document.getElementById('historyTableBody');
    if (!tbody) return;
    
    const completed = orders.filter(o => o.status === 'Selesai' || o.status === 'Dibatalkan');
    
    if (completed.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-muted">Belum ada riwayat</td></tr>';
    } else {
        tbody.innerHTML = completed.map(o => `
            <tr>
                <td>${o.invoice}</td>
                <td>${o.created_at ? o.created_at.substring(0,10) : '-'}</td>
                <td>Rp ${parseFloat(o.total).toLocaleString('id-ID')}</td>
                <td><span class="badge bg-${o.status === 'Selesai' ? 'success' : 'danger'}">${o.status}</span></td>
            </tr>
        `).join('');
    }
}

// Update status pesanan
window.updateOrderStatus = async function(orderId, status) {
    try {
        const response = await fetch('api/update_order_status.php', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: orderId, status: status })
        });
        const result = await response.json();
        alert(result.message);
        fetchOrders();
    } catch (error) {
        alert('❌ Gagal update');
    }
};

// Navigasi menu
document.getElementById('admin-menu')?.addEventListener('click', function(e) {
    if (e.target.closest('.menu-item')) {
        e.preventDefault();
        const page = e.target.closest('.menu-item').getAttribute('data-page');
        
        document.querySelectorAll('#admin-menu .menu-item').forEach(m => m.classList.remove('active'));
        e.target.closest('.menu-item').classList.add('active');
        
        document.getElementById('section-books').style.display = page === 'books' ? 'block' : 'none';
        document.getElementById('section-orders').style.display = page === 'orders' ? 'block' : 'none';
        document.getElementById('section-history').style.display = page === 'history' ? 'block' : 'none';
        document.getElementById('section-customers').style.display = page==='customers'?'block':'none';
        
const titles = {
    books: ['Kelola Buku', 'Manajemen data buku'],
    orders: ['Pesanan Masuk', 'Daftar pesanan dari pembeli'],
    history: ['Riwayat Pesanan', 'Pesanan yang telah selesai'],
    customers: ['Kelola Pelanggan', 'Manajemen data pelanggan']
};
        document.getElementById('pageTitle').textContent = titles[page][0];
        document.getElementById('pageSubtitle').textContent = titles[page][1];
        
        if (page === 'orders' || page === 'history') fetchOrders();
        if (page === 'customers') fetchCustomers();
    }
});

// Logout
document.getElementById('logoutBtn')?.addEventListener('click', function(e) {
    e.preventDefault();
    if (confirm('Logout?')) window.location.href = 'auth/logout.php';
});

// Init
fetchBooks();
fetchOrders();
</script>
    <script>

// ==================== FETCH BOOKS ====================
async function fetchBooks() {
    try {
        const res = await fetch('api/get_books.php');
        const result = await res.json();
        if (result.success) {
            books = result.data;
            renderBookTable();
        }
    } catch (e) { console.error(e); }
}

function renderBookTable(filter = '') {
    const tbody = document.getElementById('bookTableBody');
    if (!tbody) return;
    const f = books.filter(b => b.title.toLowerCase().includes(filter.toLowerCase()) || b.author.toLowerCase().includes(filter.toLowerCase()));
    tbody.innerHTML = f.map((b, i) => `
        <tr>
            <td>${i+1}</td>
            <td><img src="${b.cover || 'pict/Filosofi Teras.jpg'}" style="width:40px;height:55px;object-fit:cover;border-radius:6px;" onerror="this.src='pict/Filosofi Teras.jpg'"></td>
            <td><strong>${b.title}</strong></td>
            <td>${b.author}</td>
            <td>Rp ${parseFloat(b.price).toLocaleString('id-ID')}</td>
            <td><span class="badge ${b.stock > 5 ? 'bg-success' : b.stock > 0 ? 'bg-warning' : 'bg-danger'}">${b.stock}</span></td>
            <td>
                <button class="btn btn-sm btn-warning me-1" onclick="openEditStock(${b.id})"><i class="bi bi-pencil"></i></button>
                <button class="btn btn-sm btn-danger" onclick="deleteBook(${b.id})"><i class="bi bi-trash"></i></button>
            </td>
        </tr>`).join('');
    if (f.length === 0) tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada buku</td></tr>';
}

document.getElementById('searchBookAdmin')?.addEventListener('input', function() { renderBookTable(this.value); });

// ==================== ADD BOOK ====================
window.addBook = async function() {
    const title = document.getElementById('bookTitle').value.trim();
    const author = document.getElementById('bookAuthor').value.trim();
    const price = parseFloat(document.getElementById('bookPrice').value);
    const stock = parseInt(document.getElementById('bookStock').value);
    if (!title || !author || isNaN(price) || isNaN(stock)) { alert('Isi semua field!'); return; }
    try {
        const res = await fetch('api/add_book.php', { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({title,author,price,stock}) });
        const result = await res.json();
        alert(result.message);
        if (result.success) {
            bootstrap.Modal.getInstance(document.getElementById('addBookModal')).hide();
            document.getElementById('addBookForm').reset();
            fetchBooks();
        }
    } catch(e) { alert('Gagal'); }
};

// ==================== EDIT STOCK ====================
window.openEditStock = function(id) {
    const b = books.find(x => x.id == id);
    if (b) {
        editStockId = id;
        document.getElementById('editStockTitle').textContent = b.title;
        document.getElementById('editStockValue').value = b.stock;
        new bootstrap.Modal(document.getElementById('editStockModal')).show();
    }
};
window.saveStock = async function() {
    const stock = parseInt(document.getElementById('editStockValue').value);
    if (isNaN(stock) || stock < 0) { alert('Stok tidak valid'); return; }
    try {
        const res = await fetch('api/edit_stock.php', { method:'PUT', headers:{'Content-Type':'application/json'}, body: JSON.stringify({id:editStockId, stock}) });
        const result = await res.json();
        alert(result.message);
        if (result.success) {
            bootstrap.Modal.getInstance(document.getElementById('editStockModal')).hide();
            fetchBooks();
        }
    } catch(e) { alert('Gagal'); }
};

// ==================== DELETE BOOK ====================
window.deleteBook = async function(id) {
    const b = books.find(x => x.id == id);
    if (!b || !confirm(`Hapus "${b.title}"?`)) return;
    try {
        const res = await fetch('api/delete_book.php', { method:'DELETE', headers:{'Content-Type':'application/json'}, body: JSON.stringify({id}) });
        const result = await res.json();
        alert(result.message);
        fetchBooks();
    } catch(e) { alert('Gagal'); }
};

// ==================== FETCH ORDERS ====================
async function fetchOrders() {
    try {
        const res = await fetch('api/get_orders.php');
        const result = await res.json();
        if (result.success) {
            orders = result.data;
            renderOrderTable();
            renderHistoryTable();
            updatePendingBadge();
        }
    } catch(e) { console.error(e); }
}

function renderOrderTable() {
    const tbody = document.getElementById('orderTableBody');
    if (!tbody) return;
    const pending = orders.filter(o => o.status !== 'Selesai' && o.status !== 'Dibatalkan');
    if (pending.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada pesanan masuk</td></tr>';
    } else {
        tbody.innerHTML = pending.map(o => `
            <tr>
                <td><strong>${o.invoice}</strong></td>
                <td>${o.created_at?.substring(0,10) || '-'}</td>
                <td>${o.items || '-'}</td>
                <td>Rp ${parseFloat(o.total).toLocaleString('id-ID')}</td>
                <td>${o.payment_method || '-'}</td>
                <td><span class="badge bg-${o.status==='Lunas'?'warning':o.status==='Diproses'?'info':'secondary'}">${o.status}</span></td>
                <td>
                    ${o.status === 'Lunas' ? `<button class="btn btn-sm btn-warning" onclick="updateOrderStatus(${o.id},'Diproses')">Proses</button>` : ''}
                    ${o.status === 'Diproses' ? `<button class="btn btn-sm btn-success" onclick="updateOrderStatus(${o.id},'Selesai')">Selesai</button>` : ''}
                </td>
            </tr>`).join('');
    }
}

function renderHistoryTable() {
    const tbody = document.getElementById('historyTableBody');
    if (!tbody) return;
    const done = orders.filter(o => o.status === 'Selesai' || o.status === 'Dibatalkan');
    if (done.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-muted">Belum ada riwayat</td></tr>';
    } else {
        tbody.innerHTML = done.map(o => `
            <tr>
                <td>${o.invoice}</td>
                <td>${o.created_at?.substring(0,10) || '-'}</td>
                <td>Rp ${parseFloat(o.total).toLocaleString('id-ID')}</td>
                <td><span class="badge bg-${o.status==='Selesai'?'success':'danger'}">${o.status}</span></td>
            </tr>`).join('');
    }
}

function updatePendingBadge() {
    const count = orders.filter(o => o.status === 'Lunas').length;
    const badge = document.getElementById('pendingOrdersBadge');
    const span = document.getElementById('pendingCount');
    if (badge) badge.style.display = count > 0 ? 'inline-block' : 'none';
    if (span) span.textContent = count;
}

// ==================== UPDATE STATUS ====================
window.updateOrderStatus = async function(id, status) {
    try {
        const res = await fetch('api/update_order_status.php', { method:'PUT', headers:{'Content-Type':'application/json'}, body: JSON.stringify({id, status}) });
        const result = await res.json();
        alert(result.message);
        fetchOrders();
    } catch(e) { alert('Gagal'); }
};

// ==================== NAVIGASI ====================
document.getElementById('admin-menu')?.addEventListener('click', function(e) {
    const item = e.target.closest('.menu-item');
    if (!item) return;
    e.preventDefault();
    document.querySelectorAll('#admin-menu .menu-item').forEach(m => m.classList.remove('active'));
    item.classList.add('active');
    const page = item.dataset.page;
    document.getElementById('section-books').style.display = page==='books'?'block':'none';
    document.getElementById('section-orders').style.display = page==='orders'?'block':'none';
    document.getElementById('section-history').style.display = page==='history'?'block':'none';
    document.getElementById('pageTitle').textContent = page==='books'?'Kelola Buku':page==='orders'?'Pesanan Masuk':'Riwayat Pesanan';
    document.getElementById('pageSubtitle').textContent = page==='books'?'Manajemen data buku':page==='orders'?'Daftar pesanan dari pembeli':'Pesanan yang telah selesai';
    if (page === 'orders' || page === 'history') fetchOrders();
});

// Fetch customers
async function fetchCustomers() {
    try {
        const res = await fetch('api/get_users.php');
        const result = await res.json();
        if (result.success) {
            const tbody = document.getElementById('customerTableBody');
            tbody.innerHTML = result.data.map((u, i) => `
                <tr>
                    <td>${i+1}</td>
                    <td><strong>${u.username}</strong></td>
                    <td>${u.fullname}</td>
                    <td>${u.email || '-'}</td>
                    <td><span class="badge bg-${u.role==='admin'?'danger':u.role==='owner'?'warning':'primary'}">${u.role}</span></td>
                    <td>${u.created_at?.substring(0,10) || '-'}</td>
                    <td>
                        ${u.role !== 'admin' && u.role !== 'owner' ? 
                            `<button class="btn btn-sm btn-danger" onclick="deleteUser(${u.id},'${u.username}')"><i class="bi bi-trash"></i></button>` : 
                            '<span class="text-muted">-</span>'}
                    </td>
                </tr>`).join('');
        }
    } catch(e) {}
}

// Delete user
window.deleteUser = async function(id, username) {
    if (!confirm(`Hapus user "${username}"?`)) return;
    try {
        const res = await fetch('api/delete_user.php', {
            method: 'DELETE',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({id})
        });
        const result = await res.json();
        alert(result.message);
        fetchCustomers();
    } catch(e) {}
};
// ==================== CHAT ADMIN ====================
const chatPanelAdmin=document.getElementById('chatPanelAdmin'),chatToggleAdmin=document.getElementById('chatToggleAdmin'),closeChatAdmin=document.getElementById('closeChatAdmin');
const chatMessagesAdmin=document.getElementById('chatMessagesAdmin'),chatInputAdmin=document.getElementById('chatInputAdmin');
const sendChatAdmin=document.getElementById('sendChatAdmin'),chatBadgeAdmin=document.getElementById('chatBadgeAdmin');
let currentChatUser=null;

if(chatToggleAdmin)chatToggleAdmin.addEventListener('click',()=>{chatPanelAdmin.style.display='flex';chatToggleAdmin.style.display='none';loadAdminChats();});
if(closeChatAdmin)closeChatAdmin.addEventListener('click',()=>{chatPanelAdmin.style.display='none';chatToggleAdmin.style.display='block';});

async function loadAdminChats(){
    try{
        const res=await fetch('api/get_chats.php'),r=await res.json();
        if(r.success){
            // Group by user
            const users={};
            r.data.forEach(c=>{if(!users[c.user_id])users[c.user_id]={name:c.fullname||'User '+c.user_id,id:c.user_id,messages:[]};users[c.user_id].messages.push(c);});
            
            let html='<div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:12px;">';
            Object.values(users).forEach(u=>{
                const unread=u.messages.filter(m=>m.sender==='user'&&m.is_read==0).length;
                html+=`<button onclick="selectChatUser(${u.id})" style="padding:6px 12px;border-radius:20px;border:1px solid #dee2e6;background:white;cursor:pointer;font-size:0.8rem;">${u.name}${unread>0?` <span class="badge bg-danger">${unread}</span>`:''}</button>`;
            });
            html+='</div><div id="chatDetail"></div>';
            chatMessagesAdmin.innerHTML=html;
            if(currentChatUser)selectChatUser(currentChatUser);
        }
    }catch(e){}
}

window.selectChatUser=function(userId){
    currentChatUser=userId;
    fetch('api/get_chats.php').then(r=>r.json()).then(r=>{
        if(r.success){
            const msgs=r.data.filter(c=>c.user_id==userId);
            document.getElementById('chatDetail').innerHTML=msgs.map(c=>`
                <div style="display:flex;justify-content:${c.sender==='admin'?'flex-end':'flex-start'};margin-bottom:6px;">
                    <div style="max-width:85%;padding:8px 12px;border-radius:14px;font-size:0.8rem;${c.sender==='admin'?'background:#0d6efd;color:white;':'background:white;border:1px solid #e2e8f0;'}">
                        ${c.message}<br><small style="opacity:0.6;">${c.created_at?.substring(11,16)||''}</small>
                    </div>
                </div>`).join('');
        }
    });
};

if(sendChatAdmin)sendChatAdmin.addEventListener('click',async()=>{
    const m=chatInputAdmin.value.trim();if(!m)return;
    await fetch('api/send_chat.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'message='+encodeURIComponent(m)});
    chatInputAdmin.value='';
    if(currentChatUser)selectChatUser(currentChatUser);else loadAdminChats();
});

if(chatInputAdmin)chatInputAdmin.addEventListener('keypress',e=>{if(e.key==='Enter')sendChatAdmin.click();});
setInterval(async()=>{try{const r=await fetch('api/check_new_chat.php'),d=await r.json();if(d.success&&d.new_messages>0){chatBadgeAdmin.textContent=d.new_messages;chatBadgeAdmin.style.display='block';}}catch(e){}},10000);
setInterval(()=>{if(chatPanelAdmin.style.display==='flex'){if(currentChatUser)selectChatUser(currentChatUser);else loadAdminChats();}},5000);

// Init
fetchBooks();
fetchOrders();
</script>
</body>
</html>