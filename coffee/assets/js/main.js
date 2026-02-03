


const App = {
    apiBase: (typeof WEB_ROOT !== 'undefined' ? WEB_ROOT : '/coffee') + '/api',
    isLoggedIn: false,
    cartCount: 0
};


const $ = (selector) => document.querySelector(selector);
const $$ = (selector) => document.querySelectorAll(selector);


document.addEventListener('DOMContentLoaded', () => {
    initNavigation();
    initModals();
    initAuthForms();
    initCartFunctions();
    initSearch();
    initQuantityControls();
    checkAuthStatus();
});


function initNavigation() {
    const menuToggle = $('.menu-toggle');
    const nav = $('.nav');

    if (menuToggle && nav) {
        menuToggle.addEventListener('click', () => {
            nav.classList.toggle('active');
            menuToggle.classList.toggle('active');
        });
    }


    const profileDropdown = $('.profile-dropdown');
    if (profileDropdown) {
        const trigger = profileDropdown.querySelector('.profile-trigger');

        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            profileDropdown.classList.toggle('active');
        });

        document.addEventListener('click', () => {
            profileDropdown.classList.remove('active');
        });
    }
}


function initModals() {

    $$('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) {
                closeModal(overlay);
            }
        });
    });


    $$('.modal-close').forEach(btn => {
        btn.addEventListener('click', () => {
            const modal = btn.closest('.modal-overlay');
            closeModal(modal);
        });
    });


    $$('[data-auth-trigger]').forEach(trigger => {
        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            openAuthModal();
        });
    });


    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const activeModal = $('.modal-overlay.active');
            if (activeModal) {
                closeModal(activeModal);
            }
        }
    });
}

function openModal(modalId) {
    const modal = $('#' + modalId);
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeModal(modal) {
    if (typeof modal === 'string') {
        modal = $('#' + modal);
    }
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

function openAuthModal(tab = 'login') {
    openModal('auth-modal');
    switchAuthTab(tab);
}


function initAuthForms() {

    $$('.auth-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            const target = tab.dataset.tab;
            switchAuthTab(target);
        });
    });


    const loginForm = $('#login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', handleLogin);
    }


    const registerForm = $('#register-form');
    if (registerForm) {
        registerForm.addEventListener('submit', handleRegister);
    }
}

function switchAuthTab(tab) {

    $$('.auth-tab').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.tab === tab);
    });


    $$('.auth-form').forEach(form => {
        form.classList.toggle('active', form.id === tab + '-form');
    });
}

async function handleLogin(e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);
    const btn = form.querySelector('button[type="submit"]');
    const errorDiv = form.querySelector('.form-error-message');

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner" style="width:20px;height:20px;"></span>';

    try {
        const response = await fetch(App.apiBase + '/auth.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            showToast('Welcome back!', 'success');
            closeModal('auth-modal');
            App.isLoggedIn = true;
            updateUIForAuth(data.user);


            setTimeout(() => location.reload(), 500);
        } else {
            showFormError(errorDiv, data.message || 'Login failed. Please try again.');
        }
    } catch (error) {
        showFormError(errorDiv, 'An error occurred. Please try again.');
    } finally {
        btn.disabled = false;
        btn.innerHTML = 'Sign In';
    }
}

async function handleRegister(e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);
    const btn = form.querySelector('button[type="submit"]');
    const errorDiv = form.querySelector('.form-error-message');


    const phone = formData.get('phone').replace(/\D/g, '');
    if (phone.length !== 10) {
        showFormError(errorDiv, 'Phone number must be exactly 10 digits.');
        return;
    }


    if (formData.get('password') !== formData.get('confirm_password')) {
        showFormError(errorDiv, 'Passwords do not match.');
        return;
    }

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner" style="width:20px;height:20px;"></span>';

    try {
        const response = await fetch(App.apiBase + '/auth.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            showToast('Account created successfully!', 'success');
            closeModal('auth-modal');
            App.isLoggedIn = true;
            updateUIForAuth(data.user);
            setTimeout(() => location.reload(), 500);
        } else {
            showFormError(errorDiv, data.message || 'Registration failed. Please try again.');
        }
    } catch (error) {
        showFormError(errorDiv, 'An error occurred. Please try again.');
    } finally {
        btn.disabled = false;
        btn.innerHTML = 'Create Account';
    }
}

function showFormError(errorDiv, message) {
    if (errorDiv) {
        errorDiv.textContent = message;
        errorDiv.style.display = 'block';
    }
}

function checkAuthStatus() {

    const authIndicator = $('[data-auth-status]');
    if (authIndicator) {
        App.isLoggedIn = authIndicator.dataset.authStatus === 'true';
    }
}

function updateUIForAuth(user) {

    const guestNav = $('.guest-nav');
    const userNav = $('.user-nav');

    if (guestNav) guestNav.style.display = 'none';
    if (userNav) userNav.style.display = 'flex';


    const cartIcon = $('.cart-icon');
    if (cartIcon) {
        cartIcon.style.display = 'block';
    }
}


function initCartFunctions() {

    $$('.add-to-cart-btn').forEach(btn => {
        btn.addEventListener('click', handleAddToCart);
    });


    $$('.cart-item-remove').forEach(btn => {
        btn.addEventListener('click', handleRemoveFromCart);
    });
}

async function handleAddToCart(e) {
    e.preventDefault();

    const btn = e.currentTarget;
    const productId = btn.dataset.productId;
    const size = btn.dataset.size || null;
    const sizeSelect = btn.closest('.product-card')?.querySelector('.product-size-select');


    if (!App.isLoggedIn) {
        openAuthModal();
        return;
    }

    btn.disabled = true;
    const originalContent = btn.innerHTML;
    btn.innerHTML = '<span class="spinner" style="width:20px;height:20px;"></span>';

    try {
        const formData = new FormData();
        formData.append('action', 'add');
        formData.append('product_id', productId);
        formData.append('quantity', 1);
        if (sizeSelect && sizeSelect.value) {
            formData.append('size', sizeSelect.value);
        } else if (size) {
            formData.append('size', size);
        }
        formData.append('csrf_token', getCSRFToken());

        const response = await fetch(App.apiBase + '/cart.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            showToast('Added to cart!', 'success');
            updateCartCount(data.cart_count);


            btn.classList.add('added');
            setTimeout(() => btn.classList.remove('added'), 1000);
        } else {
            showToast(data.message || 'Failed to add to cart', 'error');
        }
    } catch (error) {
        showToast('An error occurred', 'error');
    } finally {
        btn.disabled = false;
        btn.innerHTML = originalContent;
    }
}

async function handleRemoveFromCart(e) {
    const btn = e.currentTarget;
    const cartId = btn.dataset.cartId;
    const cartItem = btn.closest('.cart-item');

    if (!confirm('Remove this item from cart?')) {
        return;
    }

    try {
        const formData = new FormData();
        formData.append('action', 'remove');
        formData.append('cart_id', cartId);
        formData.append('csrf_token', getCSRFToken());

        const response = await fetch(App.apiBase + '/cart.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            cartItem.remove();
            updateCartCount(data.cart_count);
            updateCartTotal(data.cart_total);
            showToast('Item removed', 'success');


            if (data.cart_count === 0) {
                location.reload();
            }
        } else {
            showToast(data.message || 'Failed to remove item', 'error');
        }
    } catch (error) {
        showToast('An error occurred', 'error');
    }
}

function updateCartCount(count) {
    let cartCountEl = document.querySelector('.cart-count');
    const cartIcon = document.querySelector('.cart-icon');


    if (!cartCountEl && cartIcon && count > 0) {
        cartCountEl = document.createElement('span');
        cartCountEl.className = 'cart-count';
        cartIcon.appendChild(cartCountEl);
    }

    if (cartCountEl) {
        cartCountEl.textContent = count;
        cartCountEl.style.display = count > 0 ? 'flex' : 'none';
    }
}

function updateCartTotal(total) {
    const cartTotalEls = document.querySelectorAll('.cart-total-value');
    cartTotalEls.forEach(el => {
        el.textContent = '$' + parseFloat(total).toFixed(2);
    });
}


function initQuantityControls() {
    $$('.quantity-control').forEach(control => {
        const minusBtn = control.querySelector('.qty-minus');
        const plusBtn = control.querySelector('.qty-plus');
        const input = control.querySelector('.quantity-value');
        const cartId = control.dataset.cartId;

        if (minusBtn) {
            minusBtn.addEventListener('click', () => {
                const currentVal = parseInt(input.textContent || input.value);
                if (currentVal > 1) {
                    updateQuantity(cartId, currentVal - 1, input);
                }
            });
        }

        if (plusBtn) {
            plusBtn.addEventListener('click', () => {
                const currentVal = parseInt(input.textContent || input.value);
                updateQuantity(cartId, currentVal + 1, input);
            });
        }
    });
}

async function updateQuantity(cartId, quantity, display) {
    try {
        const formData = new FormData();
        formData.append('action', 'update');
        formData.append('cart_id', cartId);
        formData.append('quantity', quantity);
        formData.append('csrf_token', getCSRFToken());

        const response = await fetch(App.apiBase + '/cart.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            if (display.tagName === 'INPUT') {
                display.value = quantity;
            } else {
                display.textContent = quantity;
            }
            updateCartTotal(data.cart_total);
            updateCartCount(data.cart_count);


            const cartItem = display.closest('.cart-item');
            if (cartItem) {
                const priceEl = cartItem.querySelector('.cart-item-price');
                if (priceEl && data.item_total) {
                    priceEl.textContent = '$' + parseFloat(data.item_total).toFixed(2);
                }
            }
        }
    } catch (error) {
        console.error('Failed to update quantity:', error);
    }
}


function initSearch() {
    const searchForm = $('.search-form');
    const searchInput = $('#search-input');
    const categoryTabs = $$('.category-tab');

    if (searchForm) {
        searchForm.addEventListener('submit', (e) => {
            e.preventDefault();
            performSearch();
        });
    }

    if (searchInput) {

        let searchTimeout;
        searchInput.addEventListener('input', () => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performSearch, 500);
        });
    }

    categoryTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            categoryTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');

            const categoryId = tab.dataset.categoryId;
            filterByCategory(categoryId);
        });
    });
}

function performSearch() {
    const searchInput = $('#search-input');
    const query = searchInput ? searchInput.value.trim() : '';


    const url = new URL(window.location.href);

    if (query) {
        url.searchParams.set('search', query);
    } else {
        url.searchParams.delete('search');
    }

    window.location.href = url.toString();
}

function filterByCategory(categoryId) {
    const url = new URL(window.location.href);

    if (categoryId && categoryId !== 'all') {
        url.searchParams.set('category', categoryId);
    } else {
        url.searchParams.delete('category');
    }


    window.location.href = url.toString();
}


function showToast(message, type = 'info') {
    let container = $('.toast-container');

    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
        <span class="toast-icon">${getToastIcon(type)}</span>
        <span class="toast-message">${message}</span>
    `;

    container.appendChild(toast);


    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(100%)';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

function getToastIcon(type) {
    const icons = {
        success: '✓',
        error: '✕',
        warning: '⚠',
        info: 'ℹ'
    };
    return icons[type] || icons.info;
}


function getCSRFToken() {
    const tokenInput = $('[name="csrf_token"]');
    return tokenInput ? tokenInput.value : '';
}

function formatPrice(price) {
    return '$' + parseFloat(price).toFixed(2);
}


function validateEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function validatePhone(phone) {
    return /^\d{10}$/.test(phone.replace(/\D/g, ''));
}


window.App = App;
window.openModal = openModal;
window.closeModal = closeModal;
window.openAuthModal = openAuthModal;
window.showToast = showToast;
