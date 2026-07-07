document.addEventListener('DOMContentLoaded', function() {
    // ==================== DATA (From API) ====================
    let books = [];
    let orders = [];
    let editStockId = null;
    
    // ==================== FETCH BOOKS FROM SERVER ====================
    async function fetchBooks() {
        try {
            const response = await fetch('api/get_books.php');
            const result = await response.json();
            console.log('Books fetched:', result);
            if (result.success) {
                books = result.data;
                console.log('Books loaded:', books.length, 'books');
                renderBookTable();
            } else {
                console.error('Failed to fetch books:', result.message);
                showNotification('Gagal memuat data buku: ' + (result.message || 'Unknown error'), 'error');
            }
        } catch (error) {
            console.error('Error fetching books:', error);
            showNotification('Terjadi kesalahan saat memuat data buku', 'error');
        }
    }
    
    // ==================== FETCH ORDERS FROM SERVER ====================
    async function fetchOrders() {
        try {
            const response = await fetch('api/get_orders.php');
            const result = await response.json();
            if (result.success) {
                orders = result.data;
                renderOrderTable();
                renderHistoryTable();
            } else {
                console.error('Failed to fetch orders:', result.message);
                showNotification('Gagal memuat data pesanan', 'error');
            }
        } catch (error) {
            console.error('Error fetching orders:', error);
            showNotification('Terjadi kesalahan saat memuat data pesanan', 'error');
        }
    }
    
    // ==================== NOTIFICATION HELPER ====================
    function showNotification(message, type = 'success') {
        // Create toast notification
        const toast = document.createElement('div');
        toast.className = `alert alert-${type === 'error' ? 'danger' : 'success'} alert-dismissible fade show`;
        toast.role = 'alert';
        toast.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            min-width: 300px;
            z-index: 9999;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        `;
        toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(toast);
        
        // Auto remove after 3 seconds
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(toast);
            bsAlert.close();
        }, 3000);
    }
    
    // ==================== RENDER TABEL BUKU ====================
    function renderBookTable(filter = '') {
        const tbody = document.getElementById('bookTableBody');
        if (!tbody) return;
        
        const filtered = books.filter(b => 
            b.title.toLowerCase().includes(filter.toLowerCase()) || 
            b.author.toLowerCase().includes(filter.toLowerCase())
        );
        
        tbody.innerHTML = filtered.map((book, index) => `
            <tr>
                <td>${index + 1}</td>
                <td>
                    <img src="${book.cover && book.cover !== 'pict/default.jpg' ? 'pict/' + book.cover : 'pict/default.jpg'}" 
                         alt="${book.title}" 
                         class="table-cover" 
                         style="width: 40px; height: 60px; object-fit: cover; border-radius: 4px;"
                         onerror="this.src='pict/default.jpg'">
                </td>
                <td><strong>${escapeHtml(book.title)}</strong></td>
                <td>${escapeHtml(book.author)}</td>
                <td><span class="badge bg-info">${escapeHtml(book.category || 'All')}</span></td>
                <td>$${parseFloat(book.price).toFixed(2)}</td>
                <td>
                    <span class="badge ${book.stock > 5 ? 'bg-success' : book.stock > 0 ? 'bg-warning text-dark' : 'bg-danger'}">
                        ${book.stock}
                    </span>
                </td>
                <td>
                    <button class="btn btn-sm btn-warning me-1" onclick="openEditStock(${book.id})" title="Edit Stok">
                        <i class="bi bi-pencil"></i> Edit
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteBook(${book.id})" title="Hapus">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </td>
            </tr>
        `).join('');
        
        if (filtered.length === 0) {
            tbody.innerHTML = `<tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada buku ditemukan</td></tr>`;
        }
    }
    
    // ==================== ESCAPE HTML ====================
    function escapeHtml(str) {
        if (!str) return '';
        return str.replace(/[&<>]/g, function(m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            return m;
        });
    }
    
    // ==================== TAMBAH BUKU (API) ====================
    window.addBook = async function() {
        const title = document.getElementById('bookTitle').value.trim();
        const author = document.getElementById('bookAuthor').value.trim();
        const price = parseFloat(document.getElementById('bookPrice').value);
        const stock = parseInt(document.getElementById('bookStock').value);
        const category = document.getElementById('bookCategory')?.value || 'All';
        
        // Validasi
        if (!title || !author || isNaN(price) || isNaN(stock)) {
            showNotification('❌ Mohon isi semua field dengan benar!', 'error');
            return;
        }
        
        if (price < 0 || stock < 0) {
            showNotification('❌ Harga dan stok tidak boleh negatif!', 'error');
            return;
        }
        
        try {
            const response = await fetch('api/add_book.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ title, author, price, stock, category })
            });
            const result = await response.json();
            
            if (result.success) {
                showNotification('✅ Buku berhasil ditambahkan!', 'success');
                // Tutup modal & reset form
                const modal = bootstrap.Modal.getInstance(document.getElementById('addBookModal'));
                if (modal) modal.hide();
                document.getElementById('addBookForm').reset();
                await fetchBooks(); // Refresh data
            } else {
                showNotification('❌ ' + (result.message || 'Gagal menambahkan buku'), 'error');
            }
        } catch (error) {
            console.error('Error adding book:', error);
            showNotification('❌ Terjadi kesalahan saat menambahkan buku', 'error');
        }
    };
    
    // ==================== UPLOAD SAMPUL (SIMULASI) ====================
    window.handleCoverUpload = function(input) {
        if (input.files && input.files[0]) {
            const fileName = input.files[0].name;
            alert(`📷 Simulasi upload: "${fileName}"\n\n(Fitur upload sebenarnya akan tersedia setelah backend terhubung)`);
        }
    };
    
    // ==================== EDIT STOK ====================
    window.openEditStock = function(bookId) {
        const book = books.find(b => b.id === bookId);
        if (book) {
            editStockId = bookId;
            document.getElementById('editStockTitle').textContent = book.title;
            document.getElementById('editStockValue').value = book.stock;
            const modal = new bootstrap.Modal(document.getElementById('editStockModal'));
            modal.show();
        }
    };
    
    // ==================== SAVE STOCK (API) ====================
    window.saveStock = async function() {
        const newStock = parseInt(document.getElementById('editStockValue').value);
        if (isNaN(newStock) || newStock < 0) {
            showNotification('❌ Stok tidak valid!', 'error');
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
                showNotification('✅ Stok berhasil diperbarui!', 'success');
                const modal = bootstrap.Modal.getInstance(document.getElementById('editStockModal'));
                if (modal) modal.hide();
                await fetchBooks(); // Refresh data
            } else {
                showNotification('❌ ' + (result.message || 'Gagal update stok'), 'error');
            }
        } catch (error) {
            console.error('Error updating stock:', error);
            showNotification('❌ Terjadi kesalahan saat update stok', 'error');
        }
    };
    
    // ==================== HAPUS BUKU (API) ====================
    window.deleteBook = async function(bookId) {
        const book = books.find(b => b.id === bookId);
        if (book && confirm(`⚠️ Yakin ingin menghapus "${book.title}"?\n\nTindakan ini tidak dapat dibatalkan.`)) {
            try {
                const response = await fetch('api/delete_book.php', {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: bookId })
                });
                const result = await response.json();
                
                if (result.success) {
                    showNotification('✅ Buku berhasil dihapus!', 'success');
                    await fetchBooks(); // Refresh data
                } else {
                    showNotification('❌ ' + (result.message || 'Gagal menghapus buku'), 'error');
                }
            } catch (error) {
                console.error('Error deleting book:', error);
                showNotification('❌ Terjadi kesalahan saat menghapus buku', 'error');
            }
        }
    };
    
    // ==================== SEARCH BUKU ====================
    const searchInput = document.getElementById('searchBookAdmin');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            renderBookTable(this.value);
        });
    }
    
    // ==================== RENDER TABEL PESANAN ====================
    function renderOrderTable() {
        const tbody = document.getElementById('orderTableBody');
        if (!tbody) return;
        
        const pendingOrders = orders.filter(o => o.status !== 'Selesai' && o.status !== 'Dibatalkan');
        
        tbody.innerHTML = pendingOrders.map(order => `
            <tr>
                <td><strong>${escapeHtml(order.invoice)}</strong></td>
                <td>${order.date}</td>
                <td>${escapeHtml(order.items || '-')}</td>
                <td>$${parseFloat(order.total).toFixed(2)}</td>
                <td>${escapeHtml(order.method || '-')}</td>
                <td><span class="status-${(order.status || '').toLowerCase()}">${escapeHtml(order.status)}</span></td>
                <td>
                    ${order.status === 'Lunas' ? `
                        <button class="btn btn-sm btn-warning" onclick="processOrder('${order.invoice}')">
                            <i class="bi bi-play-circle me-1"></i>Proses
                        </button>
                    ` : order.status === 'Diproses' ? `
                        <button class="btn btn-sm btn-success" onclick="completeOrder('${order.invoice}')">
                            <i class="bi bi-check-circle me-1"></i>Selesai
                        </button>
                    ` : ''}
                </td>
            </tr>
        `).join('');
        
        if (pendingOrders.length === 0) {
            tbody.innerHTML = `<tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada pesanan masuk</td></tr>`;
        }
        
        // Update badge
        const pendingCount = orders.filter(o => o.status === 'Lunas').length;
        const badge = document.getElementById('pendingOrdersBadge');
        const countEl = document.getElementById('pendingCount');
        if (badge && countEl) {
            if (pendingCount > 0) {
                badge.style.display = 'inline-block';
                countEl.textContent = pendingCount;
            } else {
                badge.style.display = 'none';
            }
        }
    }
    
    // ==================== PROSES PESANAN (API) ====================
    window.processOrder = async function(invoice) {
        const order = orders.find(o => o.invoice === invoice);
        if (order && confirm(`Proses pesanan ${invoice}?`)) {
            try {
                const response = await fetch('api/update_order_status.php', {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: order.id, status: 'Diproses' })
                });
                const result = await response.json();
                
                if (result.success) {
                    showNotification(`✅ Pesanan ${invoice} sedang diproses!`, 'success');
                    await fetchOrders(); // Refresh data
                } else {
                    showNotification('❌ ' + (result.message || 'Gagal memproses pesanan'), 'error');
                }
            } catch (error) {
                console.error('Error processing order:', error);
                showNotification('❌ Terjadi kesalahan saat memproses pesanan', 'error');
            }
        }
    };
    
    // ==================== COMPLETE ORDER (API) ====================
    window.completeOrder = async function(invoice) {
        const order = orders.find(o => o.invoice === invoice);
        if (order && confirm(`Tandai pesanan ${invoice} sebagai Selesai?`)) {
            try {
                const response = await fetch('api/update_order_status.php', {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: order.id, status: 'Selesai' })
                });
                const result = await response.json();
                
                if (result.success) {
                    showNotification(`✅ Pesanan ${invoice} telah selesai!`, 'success');
                    await fetchOrders(); // Refresh data
                } else {
                    showNotification('❌ ' + (result.message || 'Gagal menyelesaikan pesanan'), 'error');
                }
            } catch (error) {
                console.error('Error completing order:', error);
                showNotification('❌ Terjadi kesalahan saat menyelesaikan pesanan', 'error');
            }
        }
    };
    
    // ==================== RENDER RIWAYAT ====================
    function renderHistoryTable() {
        const tbody = document.getElementById('historyTableBody');
        if (!tbody) return;
        
        const completedOrders = orders.filter(o => o.status === 'Selesai' || o.status === 'Dibatalkan');
        
        tbody.innerHTML = completedOrders.map(order => `
            <tr>
                <td>${escapeHtml(order.invoice)}</td>
                <td>${order.date}</td>
                <td>$${parseFloat(order.total).toFixed(2)}</td>
                <td><span class="status-${(order.status || '').toLowerCase()}">${escapeHtml(order.status)}</span></td>
            </tr>
        `).join('');
        
        if (completedOrders.length === 0) {
            tbody.innerHTML = `<tr><td colspan="4" class="text-center py-4 text-muted">Belum ada riwayat</td></tr>`;
        }
    }
    
    // ==================== NAVIGASI ADMIN ====================
    const adminMenu = document.getElementById('admin-menu');
    if (adminMenu) {
        adminMenu.addEventListener('click', function(e) {
            if (e.target.closest('.menu-item')) {
                e.preventDefault();
                const menuItem = e.target.closest('.menu-item');
                const page = menuItem.getAttribute('data-page');
                
                // Update active
                document.querySelectorAll('#admin-menu .menu-item').forEach(m => m.classList.remove('active'));
                menuItem.classList.add('active');
                
                // Tampilkan section
                const sectionBooks = document.getElementById('section-books');
                const sectionOrders = document.getElementById('section-orders');
                const sectionHistory = document.getElementById('section-history');
                
                if (sectionBooks) sectionBooks.style.display = page === 'books' ? 'block' : 'none';
                if (sectionOrders) sectionOrders.style.display = page === 'orders' ? 'block' : 'none';
                if (sectionHistory) sectionHistory.style.display = page === 'history' ? 'block' : 'none';
                
                // Update title
                const titles = {
                    books: ['Kelola Buku', 'Manajemen data buku'],
                    orders: ['Pesanan Masuk', 'Daftar pesanan dari pembeli'],
                    history: ['Riwayat Pesanan', 'Pesanan yang telah selesai']
                };
                const pageTitle = document.getElementById('pageTitle');
                const pageSubtitle = document.getElementById('pageSubtitle');
                if (pageTitle) pageTitle.textContent = titles[page][0];
                if (pageSubtitle) pageSubtitle.textContent = titles[page][1];
            }
        });
    }
    
    // ==================== LOGOUT ====================
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Yakin ingin logout dari admin panel?')) {
                // Optional: Call logout API here
                // window.location.href = 'login.php';
                alert('Logout berhasil!');
            }
        });
    }
    
    // ==================== INIT ====================
    // Load data from API
    fetchBooks();
    fetchOrders();
});