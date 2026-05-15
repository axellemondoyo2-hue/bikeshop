// ============================================
// VELOBLACK BIKE SHOP - MAIN JAVASCRIPT
// ============================================

// ---- NAVBAR SCROLL EFFECT ----
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
    if (window.scrollY > 10) navbar.classList.add('scrolled');
    else navbar.classList.remove('scrolled');
}, { passive: true });

// ---- HAMBURGER MENU ----
const hamburger = document.getElementById('hamburger');
const mobileMenu = document.getElementById('mobileMenu');
if (hamburger && mobileMenu) {
    hamburger.addEventListener('click', () => {
        hamburger.classList.toggle('active');
        mobileMenu.classList.toggle('active');
    });
}

// ---- CART BADGE UPDATE ----
function updateCartBadge(count) {
    const badge = document.getElementById('cartBadge');
    if (badge) {
        badge.textContent = count;
        badge.style.transform = 'scale(1.3)';
        setTimeout(() => badge.style.transform = '', 300);
    }
}

// ---- TOAST NOTIFICATIONS ----
function showToast(message, type = 'success', duration = 3000) {
    const container = document.getElementById('toastContainer');
    if (!container) return;
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    const icons = { success: 'âœ“', error: 'âœ•', info: 'â„¹' };
    toast.innerHTML = `<span style="font-size:1.1rem">${icons[type] || 'âœ“'}</span><span>${message}</span>`;
    container.appendChild(toast);
    setTimeout(() => {
        toast.classList.add('hide');
        setTimeout(() => toast.remove(), 350);
    }, duration);
}

// ---- ADD TO CART ----
function addToCart(productId, quantity = 1) {
    fetch(BASE_PATH + '/api/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'add', product_id: productId, quantity })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            updateCartBadge(data.cart_count);
            showToast(data.message || 'Added to cart!', 'success');
            animateCartIcon();
        } else {
            showToast(data.message || 'Failed to add to cart', 'error');
        }
    })
    .catch(() => showToast('Network error. Please try again.', 'error'));
}

function animateCartIcon() {
    const cartIcon = document.querySelector('.nav-cart');
    if (cartIcon) {
        cartIcon.style.transform = 'scale(1.2)';
        setTimeout(() => cartIcon.style.transform = '', 300);
    }
}

// ---- WISHLIST ----
function toggleWishlist(productId, btn) {
    fetch(BASE_PATH + '/api/wishlist.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ product_id: productId })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            btn.classList.toggle('active', data.in_wishlist);
            showToast(data.message, 'success');
        } else {
            if (data.redirect) window.location.href = data.redirect;
            else showToast(data.message || 'Error', 'error');
        }
    })
    .catch(() => showToast('Network error', 'error'));
}

// ---- CART SIDEBAR ----
function openCartSidebar() {
    document.getElementById('cartOverlay').classList.add('active');
    document.getElementById('cartSidebar').classList.add('active');
    loadCartSidebar();
}
function closeCartSidebar() {
    document.getElementById('cartOverlay').classList.remove('active');
    document.getElementById('cartSidebar').classList.remove('active');
}
function loadCartSidebar() {
    const body = document.getElementById('cartSidebarBody');
    if (!body) return;
    body.innerHTML = '<div class="cart-loading">Loading...</div>';
    fetch(BASE_PATH + '/api/cart.php?action=get')
        .then(r => r.json())
        .then(data => {
            if (!data.items || data.items.length === 0) {
                body.innerHTML = '<div style="text-align:center;padding:40px;color:#737373">Your cart is empty</div>';
                document.getElementById('sidebarCartTotal').textContent = 'â‚±0.00';
                document.getElementById('sidebarCartCount').textContent = '';
                return;
            }
            let html = '';
            let total = 0;
            data.items.forEach(item => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                html += `<div class="cart-item-mini">
                    <img src="${item.image || BASE_PATH + '/assets/images/placeholder.jpg'}" alt="${item.name}" loading="lazy">
                    <div class="cart-item-mini-info">
                        <div class="cart-item-mini-name">${item.name}</div>
                        <div class="cart-item-mini-price">â‚±${Number(item.price).toLocaleString()} Ã— ${item.quantity}</div>
                    </div>
                </div>`;
            });
            body.innerHTML = html;
            document.getElementById('sidebarCartTotal').textContent = 'â‚±' + total.toLocaleString('en-PH', {minimumFractionDigits:2});
            document.getElementById('sidebarCartCount').textContent = `(${data.items.length})`;
        })
        .catch(() => { body.innerHTML = '<div style="padding:20px;color:#e74c3c">Failed to load cart</div>'; });
}

// ---- HERO SLIDER ----
function initHeroSlider() {
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dot');
    if (!slides.length) return;
    let current = 0;
    let timer;

    function goTo(idx) {
        slides[current].classList.remove('active');
        dots[current]?.classList.remove('active');
        current = (idx + slides.length) % slides.length;
        slides[current].classList.add('active');
        dots[current]?.classList.add('active');
    }

    function next() { goTo(current + 1); }
    function prev() { goTo(current - 1); }

    function startTimer() { timer = setInterval(next, 5000); }
    function resetTimer() { clearInterval(timer); startTimer(); }

    document.querySelector('.hero-arrow-next')?.addEventListener('click', () => { next(); resetTimer(); });
    document.querySelector('.hero-arrow-prev')?.addEventListener('click', () => { prev(); resetTimer(); });
    dots.forEach((dot, i) => dot.addEventListener('click', () => { goTo(i); resetTimer(); }));

    slides[0].classList.add('active');
    dots[0]?.classList.add('active');
    startTimer();
}

// ---- FLASH SALE COUNTDOWN ----
function initCountdown() {
    const el = document.getElementById('countdown');
    if (!el) return;
    const endTime = new Date();
    endTime.setHours(23, 59, 59, 0);

    function update() {
        const now = new Date();
        let diff = Math.max(0, endTime - now);
        const h = Math.floor(diff / 3600000); diff %= 3600000;
        const m = Math.floor(diff / 60000); diff %= 60000;
        const s = Math.floor(diff / 1000);
        const pad = n => String(n).padStart(2, '0');
        el.innerHTML = `
            <span class="countdown-label">Ends in:</span>
            <div class="countdown-block"><span>${pad(h)}</span><small>HRS</small></div>
            <span class="countdown-sep">:</span>
            <div class="countdown-block"><span>${pad(m)}</span><small>MIN</small></div>
            <span class="countdown-sep">:</span>
            <div class="countdown-block"><span>${pad(s)}</span><small>SEC</small></div>`;
    }
    update();
    setInterval(update, 1000);
}

// ---- SEARCH SUGGESTIONS ----
function initSearch() {
    const input = document.getElementById('searchInput');
    const suggestions = document.getElementById('searchSuggestions');
    if (!input || !suggestions) return;
    let debounce;

    input.addEventListener('input', () => {
        clearTimeout(debounce);
        const q = input.value.trim();
        if (q.length < 2) { suggestions.classList.remove('active'); return; }
        debounce = setTimeout(() => {
            fetch(`\${BASE_PATH}/api/search.php?q=${encodeURIComponent(q)}`)
                .then(r => r.json())
                .then(data => {
                    if (!data.results?.length) { suggestions.classList.remove('active'); return; }
                    suggestions.innerHTML = data.results.map(p =>
                        `<div class="suggestion-item" onclick="window.location=BASE_PATH + '/product-details.php?id=${p.id}'">
                            <span>ðŸ”</span><span>${p.name}</span>
                            <span style="margin-left:auto;color:#737373;font-size:0.78rem">â‚±${Number(p.price).toLocaleString()}</span>
                        </div>`
                    ).join('');
                    suggestions.classList.add('active');
                })
                .catch(() => suggestions.classList.remove('active'));
        }, 300);
    });

    document.addEventListener('click', e => {
        if (!input.contains(e.target) && !suggestions.contains(e.target))
            suggestions.classList.remove('active');
    });
}

// ---- QUANTITY CONTROLS ----
function initQtyControls() {
    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = btn.parentElement.querySelector('.qty-input');
            if (!input) return;
            let val = parseInt(input.value) || 1;
            const max = parseInt(input.max) || 999;
            if (btn.dataset.action === 'plus') val = Math.min(val + 1, max);
            else val = Math.max(val - 1, 1);
            input.value = val;
            input.dispatchEvent(new Event('change'));
        });
    });
}

// ---- PRODUCT GALLERY ----
function initGallery() {
    const mainImg = document.querySelector('.gallery-main img');
    const thumbs = document.querySelectorAll('.gallery-thumb');
    if (!mainImg || !thumbs.length) return;
    thumbs.forEach(thumb => {
        thumb.addEventListener('click', () => {
            thumbs.forEach(t => t.classList.remove('active'));
            thumb.classList.add('active');
            mainImg.src = thumb.querySelector('img').src;
        });
    });
}

// ---- TABS ----
function initTabs() {
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const tabId = btn.dataset.tab;
            const container = btn.closest('.product-tabs');
            if (!container) return;
            container.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            container.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            btn.classList.add('active');
            container.querySelector(`#${tabId}`)?.classList.add('active');
        });
    });
}

// ---- PAYMENT OPTIONS ----
function initPaymentOptions() {
    document.querySelectorAll('.payment-option').forEach(opt => {
        opt.addEventListener('click', () => {
            document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('selected'));
            opt.classList.add('selected');
            const radio = opt.querySelector('input[type=radio]');
            if (radio) radio.checked = true;
        });
    });
}

// ---- FORM VALIDATION ----
function validateForm(form) {
    let valid = true;
    form.querySelectorAll('[required]').forEach(field => {
        const err = field.parentElement.querySelector('.form-error') ||
                    field.closest('.form-group')?.querySelector('.form-error');
        if (!field.value.trim()) {
            field.classList.add('error');
            if (err) { err.textContent = 'This field is required'; err.classList.add('show'); }
            valid = false;
        } else {
            field.classList.remove('error');
            if (err) err.classList.remove('show');
        }
        if (field.type === 'email' && field.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value)) {
            field.classList.add('error');
            if (err) { err.textContent = 'Enter a valid email'; err.classList.add('show'); }
            valid = false;
        }
    });
    return valid;
}

// ---- FADE IN OBSERVER ----
function initFadeIn() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in-up');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    document.querySelectorAll('.product-card, .category-card, .section').forEach(el => {
        observer.observe(el);
    });
}

// ---- NEWSLETTER ----
function subscribeNewsletter(e) {
    e.preventDefault();
    const input = e.target.querySelector('input[type=email]');
    if (!input?.value) return;
    showToast('Thanks for subscribing!', 'success');
    input.value = '';
}

// ---- CART PAGE QUANTITY UPDATE ----
function updateCartQty(itemId, qty) {
    fetch(BASE_PATH + '/api/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'update', item_id: itemId, quantity: qty })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            updateCartBadge(data.cart_count);
            updateCartTotals(data);
        }
    });
}

function removeCartItem(itemId) {
    if (!confirm('Remove this item from cart?')) return;
    fetch(BASE_PATH + '/api/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'remove', item_id: itemId })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            document.querySelector(`[data-item-id="${itemId}"]`)?.closest('.cart-item')?.remove();
            updateCartBadge(data.cart_count);
            updateCartTotals(data);
            if (data.cart_count === 0) location.reload();
        }
    });
}

function updateCartTotals(data) {
    const fmt = n => 'â‚±' + Number(n).toLocaleString('en-PH', {minimumFractionDigits:2});
    document.getElementById('cartSubtotal') && (document.getElementById('cartSubtotal').textContent = fmt(data.subtotal));
    document.getElementById('cartTotal') && (document.getElementById('cartTotal').textContent = fmt(data.total));
}

// ---- PRODUCT FILTER (client-side) ----
function filterProducts() {
    const search = document.getElementById('filterSearch')?.value.toLowerCase() || '';
    const minPrice = parseFloat(document.getElementById('minPrice')?.value) || 0;
    const maxPrice = parseFloat(document.getElementById('maxPrice')?.value) || Infinity;
    const cards = document.querySelectorAll('.product-card');
    let visible = 0;
    cards.forEach(card => {
        const name = card.querySelector('.product-card__name')?.textContent.toLowerCase() || '';
        const price = parseFloat(card.dataset.price) || 0;
        const show = name.includes(search) && price >= minPrice && price <= maxPrice;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    const count = document.getElementById('productsCount');
    if (count) count.textContent = `${visible} product${visible !== 1 ? 's' : ''} found`;
}

// ---- INIT ----
document.addEventListener('DOMContentLoaded', () => {
    initHeroSlider();
    initCountdown();
    initSearch();
    initQtyControls();
    initGallery();
    initTabs();
    initPaymentOptions();
    initFadeIn();

    // Cart icon click opens sidebar
    document.querySelector('.nav-cart')?.addEventListener('click', e => {
        e.preventDefault();
        openCartSidebar();
    });

    // Close sidebar on ESC
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeCartSidebar();
    });
});