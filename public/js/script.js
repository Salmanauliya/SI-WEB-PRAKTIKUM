/**
 * Tugas Akhir 2 - Praktikum Sistem Informasi Berbasis Web
 * Fitur: Wishlist (sessionStorage), Dark Mode (localStorage), Checkout, Ringkasan Produk
 * Dosen: Nur Fitria
 * Nama: M. Salman Auliya Alfarisi
 * NIM: 162023034
 */

let wishlist = [];
let cart = [];

function loadWishlist() {
    const stored = sessionStorage.getItem('wishlist');
    if (stored) {
        try {
            wishlist = JSON.parse(stored);
        } catch (e) {
            wishlist = [];
        }
    }
}

function saveWishlist() {
    sessionStorage.setItem('wishlist', JSON.stringify(wishlist));
}

function updateWishlistBadge() {
    const badge = document.getElementById('wishlist-count');
    if (badge) {
        badge.textContent = wishlist.length;
    }
}

function loadCart() {
    const stored = sessionStorage.getItem('cart');
    if (stored) {
        try {
            cart = JSON.parse(stored);
        } catch (e) {
            cart = [];
        }
    }
}

function saveCart() {
    sessionStorage.setItem('cart', JSON.stringify(cart));
}

function updateCartBadge() {
    const badge = document.getElementById('cart-count');
    if (badge) {
        const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
        badge.textContent = totalItems;
    }
}

function formatCurrency(value) {
    return 'Rp ' + value.toLocaleString('id-ID');
}

function renderWishlistPage() {
    const container = document.getElementById('wishlist-items');
    if (!container) return;

    if (wishlist.length === 0) {
        container.innerHTML = '<div class="alert alert-info">Wishlist kosong. Tambahkan produk dengan tombol <strong>Wishlist</strong> di halaman Produk.</div>';
        return;
    }

    let html = '<div class="list-group">';
    wishlist.forEach(item => {
        html += `<div class="list-group-item d-flex justify-content-between align-items-center">
                    <span>${item}</span>
                    <button type="button" class="btn btn-sm btn-danger remove-wishlist-item" data-item="${item}">Hapus</button>
                </div>`;
    });
    html += '</div>';
    container.innerHTML = html;
}

function renderCheckoutPage() {
    const container = document.getElementById('checkout-items');
    const totalLabel = document.getElementById('checkout-total');
    if (!container || !totalLabel) return;

    if (cart.length === 0) {
        container.innerHTML = '<div class="alert alert-info">Keranjang kosong. Tambahkan produk terlebih dahulu.</div>';
        totalLabel.textContent = formatCurrency(0);
        return;
    }

    let total = 0;
    let html = '<div class="list-group">';
    cart.forEach(item => {
        const subtotal = item.price * item.qty;
        total += subtotal;
        html += `<div class="list-group-item">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong>${item.title}</strong>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-cart-item" data-id="${item.id}">Hapus</button>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Jumlah: ${item.qty}</span>
                        <span>${formatCurrency(subtotal)}</span>
                    </div>
                </div>`;
    });
    html += '</div>';
    container.innerHTML = html;
    totalLabel.textContent = formatCurrency(total);
}

function addToWishlist(item) {
    if (!wishlist.includes(item)) {
        wishlist.push(item);
        saveWishlist();
        updateWishlistBadge();
        renderWishlistPage();
        alert(`${item} ditambahkan ke wishlist!`);
    } else {
        alert(`${item} sudah ada di wishlist.`);
    }
}

function removeFromWishlist(item) {
    wishlist = wishlist.filter(i => i !== item);
    saveWishlist();
    updateWishlistBadge();
    renderWishlistPage();
}

function addToCart(item) {
    const existing = cart.find(product => product.id === item.id);
    if (existing) {
        existing.qty += 1;
    } else {
        cart.push({ ...item, qty: 1 });
    }
    saveCart();
    updateCartBadge();
    renderCheckoutPage();
    alert(`${item.title} ditambahkan ke keranjang!`);
}

function removeFromCart(productId) {
    cart = cart.filter(item => item.id !== productId);
    saveCart();
    updateCartBadge();
    renderCheckoutPage();
}

function handleBuy(button) {
    const card = button.closest('.produk-card');
    if (!card) return;

    const title = card.querySelector('.card-title').textContent.trim();
    const price = Number(card.getAttribute('data-price')) || 0;
    const id = Number(card.getAttribute('data-id')) || null;
    const stokElement = card.querySelector('.stok-text');
    let stok = parseInt(stokElement.textContent.replace('Stok: ', '')) || 0;

    if (stok <= 0) {
        alert('Stok habis.');
        return;
    }

    stok -= 1;
    stokElement.textContent = `Stok: ${stok}`;
    if (stok === 0) {
        button.disabled = true;
        button.textContent = 'Habis';
    }

    addToCart({ id, title, price });
    updateSummary();
}

function toggleDarkMode() {
    document.body.classList.toggle('dark-mode');
    const isDark = document.body.classList.contains('dark-mode');
    localStorage.setItem('darkMode', isDark);
    const btn = document.getElementById('btn-theme');
    if (btn) {
        btn.innerHTML = isDark ? '<i class="bi bi-sun-fill"></i> Mode Terang' : '<i class="bi bi-moon-fill"></i> Mode Gelap';
    }
}

function loadDarkMode() {
    const isDark = localStorage.getItem('darkMode') === 'true';
    if (isDark) {
        document.body.classList.add('dark-mode');
    }
    const btn = document.getElementById('btn-theme');
    if (btn) {
        btn.innerHTML = isDark ? '<i class="bi bi-sun-fill"></i> Mode Terang' : '<i class="bi bi-moon-fill"></i> Mode Gelap';
    }
}

function updateSummary() {
    const produkElements = document.querySelectorAll('.produk-card');
    let totalProduk = produkElements.length;
    let totalStok = 0;
    let categories = new Set();

    produkElements.forEach(card => {
        const stokText = card.querySelector('.stok-text').textContent;
        const stok = parseInt(stokText.replace('Stok: ', '')) || 0;
        totalStok += stok;
        const category = card.getAttribute('data-category');
        if (category) categories.add(category);
    });

    const produkLabel = document.getElementById('total-produk');
    const stokLabel = document.getElementById('total-stok');
    const kategoriLabel = document.getElementById('total-kategori');
    if (produkLabel) produkLabel.textContent = totalProduk;
    if (stokLabel) stokLabel.textContent = totalStok;
    if (kategoriLabel) kategoriLabel.textContent = categories.size;
}

document.addEventListener('DOMContentLoaded', function() {
    loadWishlist();
    loadCart();
    loadDarkMode();
    updateWishlistBadge();
    updateCartBadge();
    renderWishlistPage();
    renderCheckoutPage();
    updateSummary();

    document.addEventListener('click', function(e) {
        if (e.target.closest('.btn-wishlist')) {
            e.preventDefault();
            const card = e.target.closest('.produk-card');
            if (!card) return;
            const title = card.querySelector('.card-title').textContent.trim();
            addToWishlist(title);
            return;
        }

        if (e.target.classList.contains('remove-wishlist-item')) {
            const item = e.target.getAttribute('data-item');
            removeFromWishlist(item);
            return;
        }

        if (e.target.classList.contains('remove-cart-item')) {
            const id = Number(e.target.getAttribute('data-id'));
            removeFromCart(id);
            return;
        }

        if (e.target.id === 'btn-theme' || e.target.closest('#btn-theme')) {
            toggleDarkMode();
            return;
        }

        if (e.target.closest('.btn-detail')) {
            handleBuy(e.target.closest('.btn-detail'));
            return;
        }
    });

    const checkoutForm = document.getElementById('checkout-form');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(event) {
            event.preventDefault();

            const messageBox = document.getElementById('checkout-message');
            if (cart.length === 0) {
                alert('Keranjang kosong. Tambahkan produk terlebih dahulu.');
                return;
            }

            cart = [];
            saveCart();
            updateCartBadge();
            renderCheckoutPage();
            if (messageBox) {
                messageBox.innerHTML = '<div class="alert alert-success">Pembayaran berhasil! Terima kasih telah berbelanja.</div>';
            }
        });
    }
});
