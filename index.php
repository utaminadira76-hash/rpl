<?php
session_start();
require_once 'config/database.php';

$isLoggedIn = isset($_SESSION['user_id']);
$userFullname = $_SESSION['fullname'] ?? 'Guest';
$userRole = $_SESSION['role'] ?? '';

$database = new Database();
$db = $database->getConnection();

$recStmt = $db->prepare("SELECT id, title, author, price, stock, cover FROM books ORDER BY created_at DESC LIMIT 8");
$recStmt->execute();
$recResult = $recStmt->get_result();
$recommendedBooks = [];
while ($row = $recResult->fetch_assoc()) { $recommendedBooks[] = $row; }
$recStmt->close();

$catStmt = $db->prepare("SELECT id, title, author, price, stock, cover, category FROM books ORDER BY title ASC");
$catStmt->execute();
$catResult = $catStmt->get_result();
$allBooks = [];
while ($row = $catResult->fetch_assoc()) { $allBooks[] = $row; }
$catStmt->close();

$categories = ['All'];
foreach ($allBooks as $book) {
    if (!in_array($book['category'], $categories)) { $categories[] = $book['category']; }
}
$db->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookBase - Discover</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css?v=2">
</head>
<body>
<div class="d-flex" id="wrapper">
    <div class="bg-dark text-white" id="sidebar-wrapper">
        <div class="sidebar-heading text-center py-4"><h4 class="fw-bold">📚 BookBase</h4></div>
        <div class="list-group list-group-flush" id="sidebar-menu">
            <li class="list-group-item bg-dark text-white-50 disabled px-3 py-2 small text-uppercase">Discover</li>
            <a href="my-library.php" class="list-group-item list-group-item-action bg-dark text-white"><i class="bi bi-collection me-2"></i> My Library</a>
            <li class="list-group-item bg-dark text-white-50 disabled px-3 py-2 small text-uppercase mt-3">Support</li>
            <?php if ($isLoggedIn): ?>
                <a href="auth/logout.php" class="list-group-item list-group-item-action bg-dark text-white"><i class="bi bi-box-arrow-right me-2"></i> Logout (<?= htmlspecialchars($userFullname) ?>)</a>
            <?php else: ?>
                <a href="auth/login.php" class="list-group-item list-group-item-action bg-dark text-white"><i class="bi bi-box-arrow-right me-2"></i> Login</a>
            <?php endif; ?>
        </div>
    </div>

    <div id="page-content-wrapper">
        <div class="container-fluid px-4 py-4">
            <button class="btn btn-outline-dark mb-3" id="sidebarToggle"><i class="bi bi-list"></i></button>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div><h4 class="mb-0 fw-bold">Discover</h4><p class="text-muted mb-0">Find your next great read</p></div>
                <div class="d-flex align-items-center gap-3">
                    <div class="input-group"><span class="input-group-text bg-white"><i class="bi bi-search"></i></span><input type="text" class="form-control" id="searchInput" placeholder="Cari buku..." style="min-width:250px;"></div>
                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white fw-bold" style="width:40px;height:40px;"><?= strtoupper(substr($userFullname,0,1)) ?></div>
                </div>
            </div>

            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3"><h5 class="fw-bold mb-0">Recommended</h5><a href="#" class="text-decoration-none">See All ></a></div>
                <div class="row g-3" id="recommended-books">
                    <?php foreach ($recommendedBooks as $book): ?>
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="card book-card h-100 border-0 shadow-sm"><div class="card-body p-3">
                            <div class="book-cover-wrapper mb-3"><img src="<?= htmlspecialchars($book['cover']) ?>" class="book-cover" onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22280%22%3E%3Crect fill=%22%23dee2e6%22 width=%22200%22 height=%22280%22/%3E%3Ctext fill=%22%236c757d%22 font-size=%2214%22 text-anchor=%22middle%22 x=%22100%22 y=%22140%22%3ENo Cover%3C/text%3E%3C/svg%3E'"></div>
                            <h6 class="book-title fw-bold mb-1"><?= htmlspecialchars($book['title']) ?></h6>
                            <p class="book-author text-muted small mb-2"><?= htmlspecialchars($book['author']) ?></p>
                            <div class="book-rating mb-2">★★★★★ <span class="ms-1 small text-muted">4.5</span></div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">Rp <?= number_format($book['price'],0,',','.') ?></span>
                                <button class="btn btn-sm btn-primary rounded-pill add-to-cart-btn" data-book-id="<?= $book['id'] ?>" data-book-title="<?= htmlspecialchars($book['title']) ?>" <?= !$isLoggedIn?'disabled':'' ?>><i class="bi bi-cart-plus"></i> <?= $isLoggedIn?'Add to Cart':'Login dulu' ?></button>
                            </div>
                        </div></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div>
                <div class="d-flex justify-content-between align-items-center mb-3"><h5 class="fw-bold mb-0">Categories</h5><a href="#" class="text-decoration-none">See All ></a></div>
                <ul class="nav nav-pills mb-3" id="category-tabs">
                    <?php foreach ($categories as $index => $cat): ?>
                    <li class="nav-item"><a class="nav-link <?= $index===0?'active':'' ?>" href="#" data-category="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></a></li>
                    <?php endforeach; ?>
                </ul>
                <div class="row g-3" id="category-books">
                    <?php foreach ($allBooks as $book): ?>
                    <div class="col-12 col-sm-6 col-lg-4 col-xl-3 category-book-item" data-category="<?= htmlspecialchars($book['category']) ?>">
                        <div class="card category-book-card h-100 border-0 shadow-sm"><div class="card-body p-0">
                            <div class="category-book-cover"><img src="<?= htmlspecialchars($book['cover']) ?>" class="category-cover-img" onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22280%22%3E%3Crect fill=%22%23dee2e6%22 width=%22200%22 height=%22280%22/%3E%3Ctext fill=%22%236c757d%22 font-size=%2214%22 text-anchor=%22middle%22 x=%22100%22 y=%22140%22%3ENo Cover%3C/text%3E%3C/svg%3E'"></div>
                            <div class="p-3">
                                <h6 class="fw-bold mb-1"><?= htmlspecialchars($book['title']) ?></h6>
                                <p class="text-muted small mb-2"><?= htmlspecialchars($book['author']) ?></p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-primary">Rp <?= number_format($book['price'],0,',','.') ?></span>
                                    <button class="btn btn-sm btn-outline-primary rounded-pill add-to-cart-btn" data-book-id="<?= $book['id'] ?>" data-book-title="<?= htmlspecialchars($book['title']) ?>" <?= !$isLoggedIn?'disabled':'' ?>><i class="bi bi-cart-plus"></i></button>
                                </div>
                            </div>
                        </div></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="toastContainer" style="position:fixed;top:20px;right:20px;z-index:9999;"></div>

<button class="btn btn-primary floating-cart-btn" id="cartToggle"><i class="bi bi-cart3"></i><span class="cart-badge" id="cartBadge" style="display:none;">0</span></button>

<div class="cart-panel" id="cartPanel">
    <div class="cart-panel-header"><h5 class="mb-0"><i class="bi bi-cart3 me-2"></i>Shopping Cart</h5><button class="btn-close btn-close-white" id="closeCart"></button></div>
    <div class="cart-panel-body" id="cartItems"><div class="text-center text-muted py-5"><i class="bi bi-cart-x" style="font-size:3rem;"></i><p class="mt-2">Loading cart...</p></div></div>
    <div class="cart-panel-footer" id="cartFooter" style="display:none;">
        <div class="d-flex justify-content-between mb-2"><span>Total:</span><span class="fw-bold" id="cartTotal">Rp 0</span></div>
        <button class="btn btn-success w-100 mb-2" id="checkoutBtn"><i class="bi bi-credit-card me-2"></i>Checkout</button>
        <button class="btn btn-outline-danger w-100 btn-sm" id="clearCartBtn"><i class="bi bi-trash me-2"></i>Clear Cart</button>
    </div>
</div>
<div class="cart-overlay" id="cartOverlay"></div>

<div class="modal fade" id="invoiceModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
    <div class="modal-header bg-success text-white"><h5 class="modal-title"><i class="bi bi-receipt me-2"></i>Invoice</h5><button class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
    <div class="modal-body" id="invoiceContent"></div>
    <div class="modal-footer"><button class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button><button class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer me-2"></i>Cetak Faktur</button></div>
</div></div></div>

<div class="modal fade" id="checkoutModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <div class="modal-header bg-success text-white"><h5 class="modal-title"><i class="bi bi-credit-card me-2"></i>Konfirmasi Pembayaran</h5><button class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
    <div class="modal-body text-center">
        <h5 class="fw-bold mb-3">Scan QRIS untuk Bayar</h5>
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=BookBase-Payment-<?= time() ?>" alt="QRIS" class="img-fluid mb-3" style="max-width:200px;">
        <p class="text-muted small">Scan pakai GoPay/OVO/DANA/m-Banking</p><hr>
        <div class="d-flex justify-content-between"><span>Total Pembayaran:</span><span class="fw-bold fs-5 text-success" id="checkoutModalTotal">Rp 0</span></div>
        <div id="checkoutModalItems" class="text-start small text-muted mt-2"></div>
    </div>
    <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-success" id="confirmPayBtn"><i class="bi bi-shield-check me-2"></i>Bayar Sekarang</button></div>
</div></div></div>

<div style="position:fixed;bottom:30px;left:30px;z-index:1060;">
    <button id="chatToggle" class="btn btn-success rounded-circle shadow-lg" style="width:58px;height:58px;font-size:1.4rem;animation:pulse 2s infinite;"><i class="bi bi-chat-dots"></i><span id="chatBadge" class="badge bg-danger rounded-circle" style="position:absolute;top:-5px;right:-5px;display:none;">0</span></button>
</div>
<div id="chatPanel" style="position:fixed;bottom:100px;left:30px;width:350px;height:450px;background:white;border-radius:16px;box-shadow:0 10px 40px rgba(0,0,0,0.2);z-index:1050;display:none;flex-direction:column;">
    <div style="background:#198754;color:white;padding:15px;border-radius:16px 16px 0 0;"><strong><i class="bi bi-headset me-2"></i>Customer Service</strong><button id="closeChat" class="btn-close btn-close-white"></button></div>
    <div id="chatMessages" style="flex:1;overflow-y:auto;padding:15px;background:#f1f5f9;"><div class="text-center text-muted small py-3">👋 Halo! Ada yang bisa dibantu?</div></div>
    <div style="padding:10px;border-top:1px solid #e2e8f0;display:flex;gap:8px;"><input type="text" id="chatInput" class="form-control" placeholder="Ketik pesan..." style="border-radius:20px;"><button id="sendChat" class="btn btn-success rounded-circle" style="width:40px;height:40px;padding:0;"><i class="bi bi-send"></i></button></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const cartPanel=document.getElementById('cartPanel'),cartOverlay=document.getElementById('cartOverlay'),cartToggleBtn=document.getElementById('cartToggle'),closeCartBtn=document.getElementById('closeCart');
if(cartToggleBtn)cartToggleBtn.addEventListener('click',()=>{cartPanel.classList.add('open');cartOverlay.classList.add('show');fetchCart();});
if(closeCartBtn)closeCartBtn.addEventListener('click',closeCartPanel);
if(cartOverlay)cartOverlay.addEventListener('click',closeCartPanel);
function closeCartPanel(){cartPanel.classList.remove('open');cartOverlay.classList.remove('show');}

async function fetchCart(){
    const ci=document.getElementById('cartItems'),cf=document.getElementById('cartFooter'),cb=document.getElementById('cartBadge'),ct=document.getElementById('cartTotal');
    try{
        const r=await fetch('api/get_cart.php'),d=await r.json();
        if(d.success){
            if(cb){cb.textContent=d.total_items;cb.style.display=d.total_items>0?'flex':'none';}
            if(d.data.length===0){
                ci.innerHTML='<div style="text-align:center;padding:40px;color:#6c757d;"><i class="bi bi-cart-x" style="font-size:4rem;"></i><h6>Keranjang kosong</h6></div>';
                cf.style.display='none';
            }else{
                ci.innerHTML=d.data.map(i=>`<div class="cart-item"><img src="${i.cover||'pict/Filosofi Teras.jpg'}" class="cart-item-img" onerror="this.src='pict/Filosofi Teras.jpg'"><div class="cart-item-info"><div class="cart-item-title">${i.title}</div><div class="cart-item-price">Rp ${parseFloat(i.price).toLocaleString('id-ID')}</div><div class="d-flex justify-content-between align-items-center mt-2"><div class="cart-item-qty"><button class="qty-btn" onclick="updateCartQty(${i.id},${i.qty-1})">−</button><span class="qty-value">${i.qty}</span><button class="qty-btn" onclick="updateCartQty(${i.id},${i.qty+1})">+</button></div><span class="fw-bold text-primary">Rp ${(i.price*i.qty).toLocaleString('id-ID')}</span></div></div><span class="cart-item-remove" onclick="removeCartItem(${i.id})"><i class="bi bi-trash"></i></span></div>`).join('');
                cf.style.display='block';ct.textContent='Rp '+d.total_price.toLocaleString('id-ID');
            }
        }
    }catch(e){}
}
window.updateCartQty=async function(id,qty){if(qty<1){removeCartItem(id);return;}await fetch('api/update_cart.php',{method:'PUT',headers:{'Content-Type':'application/json'},body:JSON.stringify({id,qty})});fetchCart();}
window.removeCartItem=async function(id){if(!confirm('Hapus?'))return;await fetch('api/remove_cart.php',{method:'DELETE',headers:{'Content-Type':'application/json'},body:JSON.stringify({id})});fetchCart();showToast('🗑️ Dihapus');}

document.getElementById('checkoutBtn')?.addEventListener('click',async()=>{
    const r=await fetch('api/get_cart.php'),d=await r.json();
    if(!d.success||!d.data.length)return alert('Keranjang kosong!');
    document.getElementById('checkoutModalTotal').textContent='Rp '+d.total_price.toLocaleString('id-ID');
    document.getElementById('checkoutModalItems').innerHTML=d.data.map(i=>`<div>📖 ${i.title} × ${i.qty} = Rp ${(i.price*i.qty).toLocaleString('id-ID')}</div>`).join('');
    new bootstrap.Modal(document.getElementById('checkoutModal')).show();
});
document.getElementById('confirmPayBtn')?.addEventListener('click',async function(){
    this.disabled=true;this.innerHTML='<span class="spinner-border spinner-border-sm"></span>';
    const r=await fetch('api/checkout.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({payment_method:'QRIS'})}),d=await r.json();
    if(d.success){
        bootstrap.Modal.getInstance(document.getElementById('checkoutModal')).hide();
        document.getElementById('invoiceContent').innerHTML=`<div class="text-center mb-3"><i class="bi bi-check-circle text-success" style="font-size:4rem;"></i><h5>Pembayaran Berhasil!</h5></div><table class="table table-bordered"><tr><th>Invoice</th><td>${d.invoice}</td></tr><tr><th>Total</th><td>Rp ${d.total.toLocaleString('id-ID')}</td></tr><tr><th>Metode</th><td>QRIS</td></tr><tr><th>Status</th><td><span class="badge bg-success">Lunas</span></td></tr></table><p class="text-center small">Terima kasih!</p><div class="text-center"><a href="my-library.php" class="btn btn-success btn-sm">📖 My Library</a></div>`;
        new bootstrap.Modal(document.getElementById('invoiceModal')).show();
        fetchCart();closeCartPanel();
    }else{alert('❌ '+d.message);}
    this.disabled=false;this.innerHTML='<i class="bi bi-shield-check me-2"></i>Bayar Sekarang';
});
document.getElementById('clearCartBtn')?.addEventListener('click',async()=>{if(!confirm('Kosongkan?'))return;const r=await fetch('api/get_cart.php'),d=await r.json();if(d.success)for(const i of d.data)await fetch('api/remove_cart.php',{method:'DELETE',headers:{'Content-Type':'application/json'},body:JSON.stringify({id:i.id})});fetchCart();});

document.body.addEventListener('click',async function(e){
    const btn=e.target.closest('.add-to-cart-btn');if(!btn)return;e.preventDefault();
    btn.disabled=true;btn.innerHTML='<span class="spinner-border spinner-border-sm"></span>';
    const r=await fetch('api/add_to_cart.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({book_id:btn.dataset.bookId,qty:1})}),d=await r.json();
    showToast(d.success?'✅ '+d.message:'❌ '+d.message);if(d.success)fetchCart();
    btn.disabled=false;btn.innerHTML='<i class="bi bi-cart-plus"></i> Add to Cart';
});
function showToast(m){const c=document.getElementById('toastContainer');if(!c)return;const t=document.createElement('div');t.className='alert alert-success';t.style.cssText='margin-bottom:8px;animation:slideIn 0.3s ease;';t.innerHTML=m;c.appendChild(t);setTimeout(()=>t.remove(),3000);}

document.querySelectorAll('#category-tabs .nav-link').forEach(t=>t.addEventListener('click',function(e){e.preventDefault();document.querySelectorAll('#category-tabs .nav-link').forEach(x=>x.classList.remove('active'));this.classList.add('active');const cat=this.dataset.category;document.querySelectorAll('.category-book-item').forEach(i=>i.style.display=(cat==='All'||i.dataset.category===cat)?'block':'none');}));
document.getElementById('sidebarToggle')?.addEventListener('click',()=>document.getElementById('wrapper').classList.toggle('sidebar-collapsed'));
document.getElementById('searchInput')?.addEventListener('keyup',function(){const q=this.value.toLowerCase().trim();if(q.length===0||q.length>=2)document.querySelectorAll('#recommended-books .col-12, .category-book-item').forEach(el=>el.style.display=q===''||el.innerText.toLowerCase().includes(q)?'':'none');});

const chatPanel=document.getElementById('chatPanel'),chatToggleBtn2=document.getElementById('chatToggle'),closeChatBtn2=document.getElementById('closeChat');
const chatMessages=document.getElementById('chatMessages'),chatInput=document.getElementById('chatInput'),sendChatBtn=document.getElementById('sendChat'),chatBadge=document.getElementById('chatBadge');
if(chatToggleBtn2)chatToggleBtn2.addEventListener('click',()=>{chatPanel.style.display='flex';chatToggleBtn2.style.display='none';loadChats();});
if(closeChatBtn2)closeChatBtn2.addEventListener('click',()=>{chatPanel.style.display='none';chatToggleBtn2.style.display='block';});
async function loadChats(){
    try{
        const res=await fetch('api/get_chats.php'),r=await res.json();
        if(r.success)chatMessages.innerHTML=r.data.length===0?'<div class="text-center text-muted small py-3">👋 Tanya apa saja!</div>':r.data.map(c=>`<div style="display:flex;justify-content:${c.sender==='admin'?'flex-start':'flex-end'};"><div style="max-width:80%;padding:10px 14px;border-radius:18px;font-size:0.85rem;${c.sender==='admin'?'background:white;border:1px solid #e2e8f0;':'background:#198754;color:white;'}"><div>${c.message}</div><small style="opacity:0.6;font-size:0.7rem;">${c.created_at?.substring(11,16)||''}</small></div></div>`).join('');
        chatMessages.scrollTop=chatMessages.scrollHeight;
    }catch(e){}
}
if(sendChatBtn)sendChatBtn.addEventListener('click',async()=>{const m=chatInput.value.trim();if(!m)return;await fetch('api/send_chat.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'message='+encodeURIComponent(m)});chatInput.value='';loadChats();});
if(chatInput)chatInput.addEventListener('keypress',e=>{if(e.key==='Enter')sendChatBtn.click();});
setInterval(async()=>{try{const r=await fetch('api/check_new_chat.php'),d=await r.json();if(d.success&&d.new_messages>0){chatBadge.textContent=d.new_messages;chatBadge.style.display='block';}}catch(e){}},10000);
setInterval(()=>{if(chatPanel.style.display==='flex')loadChats();},5000);
fetchCart();
</script>
</body>
</html>