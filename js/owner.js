document.addEventListener('DOMContentLoaded', function() {
    // ==================== DATA (Gabungan dari admin) ====================
    const orders = JSON.parse(localStorage.getItem('adminOrders')) || [
        { invoice: 'INV-001', date: '2026-01-15', items: 'Filosofi Teras (2), Open Mind (1)', total: 21.97, method: 'Bank Transfer', status: 'Selesai' },
        { invoice: 'INV-002', date: '2026-02-20', items: 'Company of One (1)', total: 9.99, method: 'QRIS', status: 'Selesai' },
        { invoice: 'INV-003', date: '2026-03-10', items: 'The Bees (3), Bicara Itu Ada Seninya (1)', total: 21.96, method: 'Bank Transfer', status: 'Selesai' },
        { invoice: 'INV-004', date: '2026-04-05', items: 'Filosofi Teras (1)', total: 7.99, method: 'QRIS', status: 'Selesai' },
        { invoice: 'INV-005', date: '2026-05-01', items: 'Open Mind (4)', total: 23.96, method: 'Bank Transfer', status: 'Diproses' },
        { invoice: 'INV-006', date: '2026-05-08', items: 'Company of One (2), The Bees (1)', total: 24.97, method: 'QRIS', status: 'Selesai' },
        { invoice: 'INV-007', date: '2026-05-09', items: 'Bicara Itu Ada Seninya (2)', total: 13.98, method: 'Bank Transfer', status: 'Lunas' },
    ];
    
    const books = JSON.parse(localStorage.getItem('adminBooks')) || [
        { id: 1, title: 'Filosofi Teras', author: 'Henry Manampiring', price: 7.99, stock: 15, cover: 'pict/Filosofi Teras.jpg' },
        { id: 2, title: 'Open Mind', author: 'Morgan Housel', price: 5.99, stock: 10, cover: 'openmind.jpg' },
        { id: 3, title: 'Bicara Itu Ada Seninya', author: 'Oh Su Hyang', price: 6.99, stock: 8, cover: 'bicara itu ada seninya.jpg' },
        { id: 4, title: 'The Bees', author: 'Laline Paull', price: 4.99, stock: 20, cover: 'pict/Filosofi Teras.jpg' },
        { id: 5, title: 'Company of One', author: 'Paul Jarvis', price: 9.99, stock: 5, cover: 'openmind.jpg' },
    ];
    
    // ==================== HELPER ====================
    const completedOrders = () => orders.filter(o => o.status === 'Selesai');
    
    function formatCurrency(amount) {
        return '$' + amount.toFixed(2);
    }
    
    // ==================== SET CURRENT DATE ====================
    const now = new Date();
    document.getElementById('currentDate').textContent = now.toLocaleDateString('en-US', {
        weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
    });
    
    // ==================== DASHBOARD OVERVIEW ====================
    function renderDashboard() {
        const completed = completedOrders();
        
        // Total pendapatan
        const totalRevenue = completed.reduce((sum, o) => sum + o.total, 0);
        document.getElementById('totalRevenue').textContent = formatCurrency(totalRevenue);
        document.getElementById('revenueDetail').textContent = `Dari ${completed.length} pesanan selesai`;
        
        // Total pesanan
        document.getElementById('totalOrders').textContent = completed.length;
        
        // Buku terjual (hitung dari items string)
        let totalSold = 0;
        completed.forEach(o => {
            const matches = o.items.match(/\((\d+)\)/g);
            if (matches) {
                matches.forEach(m => {
                    totalSold += parseInt(m.replace(/[()]/g, ''));
                });
            }
        });
        document.getElementById('totalBooksSold').textContent = totalSold;
        
        // Rata-rata pesanan
        const avg = completed.length > 0 ? totalRevenue / completed.length : 0;
        document.getElementById('avgOrder').textContent = formatCurrency(avg);
        
        // Render chart
        renderChart();
    }
    
    // ==================== CHART BULANAN ====================
    function renderChart() {
        const chartContainer = document.getElementById('revenueChart');
        const monthlyData = new Array(12).fill(0);
        
        completedOrders().forEach(o => {
            const month = new Date(o.date).getMonth();
            monthlyData[month] += o.total;
        });
        
        const maxValue = Math.max(...monthlyData, 1);
        
        chartContainer.innerHTML = monthlyData.map((value, i) => {
            const heightPercent = (value / maxValue) * 100;
            return `
                <div class="chart-bar" style="height: ${Math.max(heightPercent, 5)}%">
                    <span class="bar-tooltip">$${value.toFixed(2)}</span>
                </div>
            `;
        }).join('');
    }
    
    // ==================== BUKU TERLARIS ====================
    function renderBestseller() {
        const tbody = document.getElementById('bestsellerTableBody');
        const completed = completedOrders();
        
        // Hitung penjualan per buku
        const salesMap = {};
        completed.forEach(o => {
            // Parse items string: "Filosofi Teras (2), Open Mind (1)"
            const itemParts = o.items.split(', ');
            itemParts.forEach(part => {
                const match = part.match(/^(.+?)\s*\((\d+)\)$/);
                if (match) {
                    const title = match[1].trim();
                    const qty = parseInt(match[2]);
                    const book = books.find(b => b.title === title);
                    if (book) {
                        if (!salesMap[title]) salesMap[title] = { ...book, sold: 0, revenue: 0 };
                        salesMap[title].sold += qty;
                        salesMap[title].revenue += book.price * qty;
                    }
                }
            });
        });
        
        // Sort & ambil top 5
        const top5 = Object.values(salesMap)
            .sort((a, b) => b.sold - a.sold)
            .slice(0, 5);
        
        if (top5.length === 0) {
            tbody.innerHTML = `<tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data penjualan</td></tr>`;
            return;
        }
        
        tbody.innerHTML = top5.map((book, index) => {
            const rankClass = index === 0 ? 'rank-1' : index === 1 ? 'rank-2' : index === 2 ? 'rank-3' : 'rank-other';
            const rankIcon = index === 0 ? '🥇' : index === 1 ? '🥈' : index === 2 ? '🥉' : (index + 1);
            return `
                <tr>
                    <td>
                        <span class="rank-badge ${rankClass}">${rankIcon}</span>
                    </td>
                    <td><img src="${book.cover}" alt="${book.title}" class="table-cover"></td>
                    <td><strong>${book.title}</strong></td>
                    <td>${book.author}</td>
                    <td><span class="badge bg-success">${book.sold} terjual</span></td>
                    <td>${formatCurrency(book.revenue)}</td>
                </tr>
            `;
        }).join('');
    }
    
    // ==================== LAPORAN PENJUALAN ====================
    function renderSalesReport(filterStart = null, filterEnd = null) {
        const tbody = document.getElementById('salesTableBody');
        const salesCount = document.getElementById('salesCount');
        const salesTotalFooter = document.getElementById('salesTotalFooter');
        
        let filteredOrders = completedOrders();
        
        // Filter tanggal
        if (filterStart) {
            filteredOrders = filteredOrders.filter(o => new Date(o.date) >= new Date(filterStart));
        }
        if (filterEnd) {
            filteredOrders = filteredOrders.filter(o => new Date(o.date) <= new Date(filterEnd));
        }
        
        salesCount.textContent = `${filteredOrders.length} transaksi`;
        
        const total = filteredOrders.reduce((sum, o) => sum + o.total, 0);
        salesTotalFooter.textContent = formatCurrency(total);
        
        if (filteredOrders.length === 0) {
            tbody.innerHTML = `<tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada transaksi pada periode ini</td></tr>`;
            return;
        }
        
        tbody.innerHTML = filteredOrders.map(o => `
            <tr>
                <td>${o.date}</td>
                <td><strong>${o.invoice}</strong></td>
                <td>${o.items}</td>
                <td>${o.method}</td>
                <td>${formatCurrency(o.total)}</td>
                <td><span class="status-selesai">${o.status}</span></td>
            </tr>
        `).join('');
    }
    
    // Filter sales
    window.filterSales = function() {
        const start = document.getElementById('filterStartDate').value;
        const end = document.getElementById('filterEndDate').value;
        renderSalesReport(start, end);
    };
    
    // ==================== EXPORT ====================
    window.exportReport = function(format) {
        const completed = completedOrders();
        const totalRevenue = completed.reduce((sum, o) => sum + o.total, 0);
        
        const reportData = {
            title: 'Laporan Penjualan BookBase',
            date: now.toLocaleDateString(),
            totalTransactions: completed.length,
            totalRevenue: formatCurrency(totalRevenue),
            format: format.toUpperCase()
        };
        
        // Simulasi export
        const formatName = format === 'pdf' ? 'PDF' : 'Excel';
        const icon = format === 'pdf' ? '📄' : '📊';
        
        alert(`${icon} Simulasi Export ${formatName}\n\n` +
              `Laporan: ${reportData.title}\n` +
              `Tanggal: ${reportData.date}\n` +
              `Total Transaksi: ${reportData.totalTransactions}\n` +
              `Total Pendapatan: ${reportData.totalRevenue}\n\n` +
              `✅ File ${formatName} akan terdownload otomatis setelah backend terhubung.\n\n` +
              `Fitur export sebenarnya: generate PDF/Excel dari data transaksi.`
        );
        
        console.log('Export Data:', reportData);
        console.table(completed);
    };
    
    // ==================== RENDER EXPORT PREVIEW ====================
    function renderExportPreview() {
        const tbody = document.getElementById('exportPreviewBody');
        const completed = completedOrders();
        
        tbody.innerHTML = completed.map(o => `
            <tr>
                <td>${o.invoice}</td>
                <td>${o.date}</td>
                <td>${formatCurrency(o.total)}</td>
                <td>${o.method}</td>
                <td><span class="status-selesai">${o.status}</span></td>
            </tr>
        `).join('');
        
        if (completed.length === 0) {
            tbody.innerHTML = `<tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data untuk diexport</td></tr>`;
        }
    }
    
    // ==================== NAVIGASI OWNER ====================
    document.getElementById('owner-menu').addEventListener('click', function(e) {
        if (e.target.closest('.menu-item')) {
            e.preventDefault();
            const menuItem = e.target.closest('.menu-item');
            const page = menuItem.getAttribute('data-page');
            
            // Update active
            document.querySelectorAll('#owner-menu .menu-item').forEach(m => m.classList.remove('active'));
            menuItem.classList.add('active');
            
            // Tampilkan section
            document.getElementById('section-dashboard').style.display = page === 'dashboard' ? 'block' : 'none';
            document.getElementById('section-bestseller').style.display = page === 'bestseller' ? 'block' : 'none';
            document.getElementById('section-sales').style.display = page === 'sales' ? 'block' : 'none';
            document.getElementById('section-export').style.display = page === 'export' ? 'block' : 'none';
            
            // Update title
            const titles = {
                dashboard: ['Dashboard Overview', 'Ringkasan performa toko buku'],
                bestseller: ['Buku Terlaris', 'Top 5 buku paling banyak terjual'],
                sales: ['Laporan Penjualan', 'Detail transaksi penjualan'],
                export: ['Export Laporan', 'Download laporan dalam format PDF/Excel']
            };
            document.getElementById('pageTitle').textContent = titles[page][0];
            document.getElementById('pageSubtitle').textContent = titles[page][1];
            
            // Render if needed
            if (page === 'bestseller') renderBestseller();
            if (page === 'sales') renderSalesReport();
            if (page === 'export') renderExportPreview();
        }
    });
    
    // ==================== LOGOUT ====================
    document.getElementById('logoutOwnerBtn')?.addEventListener('click', function(e) {
        e.preventDefault();
        if (confirm('Yakin ingin logout dari owner panel?')) {
            alert('Logout berhasil!');
            // window.location.href = 'login.php';
        }
    });
    
    // ==================== INIT ====================
    renderDashboard();
});