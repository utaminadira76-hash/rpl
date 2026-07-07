document.addEventListener('DOMContentLoaded', function() {
    // ==================== SIDEBAR TOGGLE ====================
    const sidebarToggle = document.getElementById('sidebarToggle');
    const wrapper = document.getElementById('wrapper');
    
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                wrapper.classList.toggle('sidebar-open');
            } else {
                wrapper.classList.toggle('sidebar-collapsed');
            }
        });
    }
    
    // ==================== CART SYSTEM ====================
    const cartPanel = document.getElementById('cartPanel');
    const cartOverlay = document.getElementById('cartOverlay');
    const cartToggle = document.getElementById('cartToggle');
    const closeCart = document.getElementById('closeCart');
    
    // Toggle cart
    if (cartToggle) {
        cartToggle.addEventListener('click', () => {
            cartPanel.classList.add('open');
            cartOverlay.classList.add('show');
            fetchCart(); // Refresh cart setiap dibuka
        });
    }
    
    if (closeCart) {
        closeCart.addEventListener('click', closeCartPanel);
    }
    
    if (cartOverlay) {
        cartOverlay.addEventListener('click', closeCartPanel);
    }
    
    function closeCartPanel() {
        cartPanel.classList.remove('open');
        cartOverlay.classList.remove('show');
    }
    
    // ==================== FETCH CART ====================
    async function fetchCart() {
        const cartItems = document.getElementById('cartItems');
        const cartFooter = document.getElementById('cartFooter');
        const cartBadge = document.getElementById('cartBadge');
        const cartTotal = document.getElementById('cartTotal');
        
        try {
            const response = await fetch('api/get_cart.php');
            const result = await response.json();
            
            if (result.success) {
                const cart = result.data;
                const totalItems = result.total_items;
                const totalPrice = result.total_price;
                
                // Update badge
                if (cartBadge) {
                    if (totalItems > 0) {
                        cartBadge.textContent = totalItems;
                        cartBadge.style.display = 'flex';
                    } else {
                        cartBadge.style.display = 'none';
                    }
                }
                
                // Render cart items
                if (cart.length === 0) {
                    cartItems.innerHTML = `
                        <div class="cart-empty">
                            <i class="bi bi-cart-x"></i>
                            <h6>Your cart is empty</h6>
                            <p class="small">Add some books to get started!</p>
                        </div>`;
                    cartFooter.style.display = 'none';
                } else {
                    cartItems.innerHTML = cart.map(item => `
                        <div class="cart-item" id="cart-item-${item.id}">
                            <img src="${item.cover || 'pict/Filosofi Teras.jpg'}" class="cart-item-img" onerror="this.src='pict/Filosofi Teras.jpg'">
                            <div class="cart-item-info">
                                <div class="cart-item-title">${item.title}</div>
                                <div class="cart-item-price">$${parseFloat(item.price).toFixed(2)}</div>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <div class="cart-item-qty">
                                        <button class="qty-btn" onclick="updateCartQty(${item.id}, ${item.qty - 1})">−</button>
                                        <span class="qty-value">${item.qty}</span>
                                        <button class="qty-btn" onclick="updateCartQty(${item.id}, ${item.qty + 1})">+</button>
                                    </div>
                                    <span class="fw-bold text-primary">$${(item.price * item.qty).toFixed(2)}</span>
                                </div>
                            </div>
                            <span class="cart-item-remove" onclick="removeCartItem(${item.id})" title="Remove">
                                <i class="bi bi-trash"></i>
                            </span>
                        </div>
                    `).join('');
                    
                    cartFooter.style.display = 'block';
                    cartTotal.textContent = `$${totalPrice.toFixed(2)}`;
                }
            }
        } catch (error) {
            console.error('Error fetching cart:', error);
            cartItems.innerHTML = `
                <div class="cart-empty">
                    <i class="bi bi-exclamation-triangle"></i>
                    <h6>Gagal memuat keranjang</h6>
                    <p class="small">Silakan coba lagi</p>
                </div>`;
        }
    }
    
    // ==================== UPDATE CART QTY ====================
    window.updateCartQty = async function(cartId, newQty) {
        if (newQty < 1) {
            removeCartItem(cartId);
            return;
        }
        
        try {
            const response = await fetch('api/update_cart.php', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: cartId, qty: newQty })
            });
            const result = await response.json();
            if (result.success) {
                fetchCart();
            }
        } catch (error) {
            console.error('Error:', error);
        }
    };
    
    // ==================== REMOVE CART ITEM ====================
    window.removeCartItem = async function(cartId) {
        if (!confirm('Hapus item ini dari keranjang?')) return;
        
        try {
            const response = await fetch('api/remove_cart.php', {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: cartId })
            });
            const result = await response.json();
            if (result.success) {
                fetchCart();
                showToast('🗑️ Item dihapus dari keranjang');
            }
        } catch (error) {
            console.error('Error:', error);
        }
    };
    
    // ==================== CHECKOUT ====================
    const checkoutBtn = document.getElementById('checkoutBtn');
    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', async function() {
            const paymentMethod = prompt('Pilih metode pembayaran:\n1. Bank Transfer\n2. QRIS\n\nKetik: transfer atau qris');
            
            if (!paymentMethod || !['transfer', 'qris'].includes(paymentMethod.toLowerCase())) {
                if (paymentMethod !== null) {
                    alert('Metode pembayaran tidak valid! Pilih: transfer atau qris');
                }
                return;
            }
            
            const methodName = paymentMethod.toLowerCase() === 'transfer' ? 'Bank Transfer' : 'QRIS';
            
            if (!confirm(`Checkout dengan ${methodName}?`)) return;
            
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';
            
            try {
                const response = await fetch('api/checkout.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ payment_method: methodName })
                });
                const result = await response.json();
                
                if (result.success) {
                    showToast('✅ Pembayaran berhasil! Invoice: ' + result.invoice, 'success');
                    
                    // Tampilkan invoice
                    const invoiceContent = document.getElementById('invoiceContent');
                    invoiceContent.innerHTML = `
                        <div class="text-center mb-3">
                            <h5>📚 BookBase</h5>
                            <p class="mb-1">Invoice #${result.invoice}</p>
                            <small>${new Date().toLocaleDateString()}</small>
                        </div>
                        <table class="table table-bordered">
                            <tr><th>Total</th><td>$${result.total.toFixed(2)}</td></tr>
                            <tr><th>Metode</th><td>${result.payment_method}</td></tr>
                            <tr><th>Status</th><td><span class="badge bg-success">Lunas</span></td></tr>
                        </table>
                        <p class="text-center text-muted small">Terima kasih telah berbelanja!</p>
                    `;
                    
                    const invoiceModal = new bootstrap.Modal(document.getElementById('invoiceModal'));
                    invoiceModal.show();
                    
                    // Refresh cart
                    fetchCart();
                    closeCartPanel();
                } else {
                    showToast('❌ ' + result.message, 'danger');
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('❌ Gagal terhubung ke server', 'danger');
            }
            
            this.disabled = false;
            this.innerHTML = '<i class="bi bi-credit-card me-2"></i>Checkout';
        });
    }
    
    // ==================== CLEAR CART ====================
    const clearCartBtn = document.getElementById('clearCartBtn');
    if (clearCartBtn) {
        clearCartBtn.addEventListener('click', async function() {
            if (!confirm('Hapus semua item dari keranjang?')) return;
            
            try {
                // Ambil semua cart items dulu
                const response = await fetch('api/get_cart.php');
                const result = await response.json();
                
                if (result.success && result.data.length > 0) {
                    // Hapus satu per satu (atau bisa buat API clear cart)
                    for (const item of result.data) {
                        await fetch('api/remove_cart.php', {
                            method: 'DELETE',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ id: item.id })
                        });
                    }
                    fetchCart();
                    showToast('🗑️ Keranjang dikosongkan');
                }
            } catch (error) {
                console.error('Error:', error);
            }
        });
    }
    
    // ==================== TOAST ====================
    function showToast(message, type = 'success') {
        const container = document.getElementById('toastContainer');
        if (!container) return;
        
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} alert-dismissible fade show`;
        toast.style.cssText = 'animation: slideInRight 0.3s ease; margin-bottom: 8px;';
        toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        container.appendChild(toast);
        
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
    
    // ==================== INIT ====================
    fetchCart(); // Load cart on page load
    
    // ==================== ANIMATION ====================
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    `;
    document.head.appendChild(style);
});