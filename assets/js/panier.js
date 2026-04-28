// panier.js — Gestion du panier en localStorage

const CART_KEY = 'magic_brush_cart';

function getCart() {
    return JSON.parse(localStorage.getItem(CART_KEY)) || [];
}

function saveCart(cart) {
    localStorage.setItem(CART_KEY, JSON.stringify(cart));
    updateCartCount();
}

function updateCartCount() {
    const cart = getCart();
    const total = cart.reduce((sum, item) => sum + item.qty, 0);
    const badge = document.getElementById('cartCount');
    if (badge) {
        badge.textContent = total;
        badge.style.display = total > 0 ? 'flex' : 'none';
    }
}

function addToCart(id, name, price, img) {
    const cart = getCart();
    const existing = cart.find(i => i.id == id);
    if (existing) {
        existing.qty++;
    } else {
        cart.push({ id, name, price: parseFloat(price), img, qty: 1 });
    }
    saveCart(cart);
    showToast(`✓ ${name} ajouté au panier !`);
}

function showToast(msg) {
    let toast = document.getElementById('cartToast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'cartToast';
        toast.style.cssText = `
            position:fixed; bottom:2rem; right:2rem; z-index:9999;
            background:linear-gradient(135deg,#5BBFAD,#F07C5A);
            color:white; padding:1rem 1.5rem;
            border-radius:12px; font-weight:600;
            box-shadow:0 8px 32px rgba(0,0,0,0.2);
            transform:translateY(100px); opacity:0;
            transition:all 0.4s cubic-bezier(0.4,0,0.2,1);
            font-family:'DM Sans',sans-serif;
        `;
        document.body.appendChild(toast);
    }
    toast.textContent = msg;
    toast.style.transform = 'translateY(0)';
    toast.style.opacity = '1';
    setTimeout(() => {
        toast.style.transform = 'translateY(100px)';
        toast.style.opacity = '0';
    }, 2500);
}

// Init
document.addEventListener('DOMContentLoaded', () => {
    updateCartCount();

    document.querySelectorAll('.js-add-to-cart').forEach(btn => {
        btn.addEventListener('click', () => {
            addToCart(
                btn.dataset.id,
                btn.dataset.name,
                btn.dataset.price,
                btn.dataset.img
            );
        });
    });
});
