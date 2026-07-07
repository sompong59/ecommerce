// Sidebar toggle for mobile
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.querySelector('.mobile-toggle');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    if (toggle && sidebar) {
        toggle.addEventListener('click', function() {
            sidebar.classList.toggle('open');
            if (overlay) overlay.classList.toggle('show');
        });
    }
    if (overlay) {
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
        });
    }
});

// AJAX add to cart
function addToCart(productId, qty = 1) {
    const fd = new FormData();
    fd.append('product_id', productId);
    fd.append('quantity', qty);
    fetch(window.APP_URL + '/api/cart.php?action=add', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(d => {
            if (d.success) {
                const b = document.querySelector('.cart-badge');
                if (b) b.textContent = d.count;
                showToast('ເພີ່ມສິນຄ້າໃສ່ຕູ້ແລ້ວ', 'success');
            } else {
                showToast(d.message || 'ເກີດຂໍ້ຜິດພາດ', 'error');
            }
        })
        .catch(() => showToast('ເກີດຂໍ້ຜິດພາດ', 'error'));
}

function showToast(msg, type = 'success') {
    const t = document.createElement('div');
    t.style.cssText = `position:fixed;top:20px;right:20px;padding:12px 20px;border-radius:8px;color:#fff;z-index:9999;box-shadow:0 4px 12px rgba(0,0,0,0.15);background:${type==='success'?'#27AE60':'#E74C3C'}`;
    t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 3000);
}
