// Grostore POS UI JavaScript

// Global Variables
let cart = [];
let products = [
    { id: 1, name: "Popped Rice Special Chocolate", price: 105.60, oldPrice: 105.60, image: "🍫" },
    { id: 2, name: "Strawberry Juice Shortcake", price: 105.60, oldPrice: 105.60, image: "🍓" },
    { id: 3, name: "Tangerine Bitter orange Lemon", price: 105.60, oldPrice: 105.60, image: "🍊" },
    { id: 4, name: "Almond Nut Dried Fruit Oil & Healthy", price: 105.60, oldPrice: 105.60, image: "🥜" },
    { id: 5, name: "Sausage Pump steak Ribs Beef", price: 103.60, oldPrice: 105.60, image: "🥩" },
    { id: 6, name: "Kaluma Organic Turmeric Immune Booster", price: 105.60, oldPrice: 105.60, image: "🥕" },
    { id: 7, name: "Halal Whole Chicken", price: 105.60, oldPrice: 105.60, image: "🐔" },
    { id: 8, name: "Flower Mushroom", price: 105.60, oldPrice: 105.60, image: "🍄" },
    { id: 9, name: "Grapefruit juice Grapefruit juice Pomelo", price: 105.60, oldPrice: 105.60, image: "🥤" },
    { id: 10, name: "Watermelon Citrullus Lanatus", price: 105.60, oldPrice: 105.60, image: "🍉" }
];

// ==================== LOGIN PAGE ====================

// Toggle Password Visibility
document.addEventListener('DOMContentLoaded', function () {
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    if (togglePassword) {
        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            if (type === 'text') {
                eyeIcon.classList.remove('bi-eye');
                eyeIcon.classList.add('bi-eye-slash');
            } else {
                eyeIcon.classList.remove('bi-eye-slash');
                eyeIcon.classList.add('bi-eye');
            }
        });
    }

    // Login Form Submission
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            // Simple validation (replace with actual authentication)
            if (email && password) {
                // Show loading state
                const submitBtn = loginForm.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Signing In...';
                submitBtn.disabled = true;

                // Simulate API call
                setTimeout(() => {
                    // Redirect to dashboard
                    window.location.href = 'dashboard.html';
                }, 1500);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Please enter valid credentials',
                    confirmButtonColor: '#28a745',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
            }
        });
    }
});

// ==================== DASHBOARD PAGE ====================

// Initialize Dashboard
document.addEventListener('DOMContentLoaded', function () {
    // Sidebar Toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarMenu = document.getElementById('sidebarMenu');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const sidebarClose = document.getElementById('sidebarClose');

    function openSidebar() {
        sidebarMenu?.classList.add('active');
        sidebarOverlay?.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        sidebarMenu?.classList.remove('active');
        sidebarOverlay?.classList.remove('active');
        document.body.style.overflow = '';
    }

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function () {
            if (sidebarMenu?.classList.contains('active')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });
    }

    if (sidebarClose) {
        sidebarClose.addEventListener('click', closeSidebar);
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', closeSidebar);
    }

    // Close sidebar on ESC key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && sidebarMenu?.classList.contains('active')) {
            closeSidebar();
        }
    });

    // Theme Toggle
    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            document.body.classList.toggle('dark-mode');
            const icon = this.querySelector('i');
            if (document.body.classList.contains('dark-mode')) {
                icon.classList.remove('bi-moon');
                icon.classList.add('bi-sun');
            } else {
                icon.classList.remove('bi-sun');
                icon.classList.add('bi-moon');
            }
        });
    }

    // Product Card Click Handler
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach(card => {
        card.addEventListener('click', function () {
            const productData = JSON.parse(this.getAttribute('data-product'));
            // Parse prices as numbers to avoid NaN
            productData.price = parseFloat(productData.newPrice) || 0;
            productData.oldPrice = parseFloat(productData.oldPrice) || 0;
            addToCart(productData);
        });
    });

    // Category Card Click Handler
    const categoryCards = document.querySelectorAll('.category-card');
    categoryCards.forEach(card => {
        card.addEventListener('click', function () {
            // Remove active class from all cards
            categoryCards.forEach(c => c.classList.remove('active', 'bg-success', 'text-white'));

            // Add active class to clicked card
            this.classList.add('active', 'bg-success', 'text-white');

            // Filter products based on category (to be implemented)
            console.log('Category selected:', this.querySelector('h6').textContent);
        });
    });

    // Initialize Category Swiper
    const categorySwiper = new Swiper('.categorySwiper', {
        slidesPerView: 'auto',
        spaceBetween: 15,
        navigation: {
            nextEl: '.swiper-button-next-custom',
            prevEl: '.swiper-button-prev-custom',
        },
        breakpoints: {
            320: {
                slidesPerView: 2,
                spaceBetween: 10
            },
            576: {
                slidesPerView: 3,
                spaceBetween: 15
            },
            768: {
                slidesPerView: 4,
                spaceBetween: 15
            },
            992: {
                slidesPerView: 5,
                spaceBetween: 15
            },
            1200: {
                slidesPerView: 6,
                spaceBetween: 15
            }
        },
        loop: false,
        grabCursor: true,
    });

    // Search Functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function (e) {
            const searchTerm = e.target.value.toLowerCase();
            filterProducts(searchTerm);
        });
    }

    // Clear Cart Button
    const clearCartBtn = document.getElementById('clearCartBtn');
    if (clearCartBtn) {
        clearCartBtn.addEventListener('click', function () {
            Swal.fire({
                title: 'Clear Cart?',
                text: 'Are you sure you want to clear all items from the cart?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, clear it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    cart = [];
                    updateCartDisplay();
                    Swal.fire({
                        icon: 'success',
                        title: 'Cart Cleared!',
                        text: 'All items have been removed',
                        confirmButtonColor: '#28a745',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000,
                        timerProgressBar: true
                    });
                }
            });
        });
    }

    // Cancel Order Button
    const cancelOrderBtn = document.getElementById('cancelOrderBtn');
    if (cancelOrderBtn) {
        cancelOrderBtn.addEventListener('click', function () {
            Swal.fire({
                title: 'Cancel Order?',
                text: 'Are you sure you want to cancel this order?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ffc107',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, cancel it!',
                cancelButtonText: 'No, keep it'
            }).then((result) => {
                if (result.isConfirmed) {
                    cart = [];
                    updateCartDisplay();
                    Swal.fire({
                        icon: 'info',
                        title: 'Order Cancelled',
                        text: 'Your order has been cancelled',
                        confirmButtonColor: '#28a745',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000,
                        timerProgressBar: true
                    });
                }
            });
        });
    }

    // Place Order Button
    const placeOrderBtn = document.getElementById('placeOrderBtn');
    if (placeOrderBtn) {
        placeOrderBtn.addEventListener('click', function () {
            if (cart.length === 0) {
                showNotification('Your cart is empty', 'danger');
                return;
            }
            // Redirect to checkout
            window.location.href = 'checkout.html';
        });
    }

    // Keyboard Shortcuts
    document.addEventListener('keydown', function (e) {
        // Ctrl+/ to focus search
        if (e.ctrlKey && e.key === '/') {
            e.preventDefault();
            searchInput?.focus();
        }
    });
});

// Add Product to Cart
function addToCart(product) {
    const existingItem = cart.find(item => item.name === product.name);

    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            ...product,
            quantity: 1
        });
    }

    updateCartDisplay();
    showNotification(`${product.name} added to cart`, 'success');
}

// Update Cart Display
function updateCartDisplay() {
    const cartItems = document.getElementById('cartItems');
    if (!cartItems) return;

    if (cart.length === 0) {
        cartItems.innerHTML = `
            <tr>
                <td colspan="4" class="text-center text-muted py-4">
                    <i class="bi bi-cart-x fs-1 d-block mb-2"></i>
                    Your cart is empty
                </td>
            </tr>
        `;
        updateTotals();
        return;
    }

    cartItems.innerHTML = cart.map((item, index) => `
        <tr>
            <td>
                <div class="d-flex align-items-center">
                    <span class="me-2">${item.image}</span>
                    <small>${item.name}</small>
                </div>
            </td>
            <td>
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-outline-secondary" onclick="decreaseQuantity(${index})">-</button>
                    <input type="text" class="form-control form-control-sm text-center" value="${item.quantity}" style="max-width: 40px;" readonly>
                    <button type="button" class="btn btn-outline-secondary" onclick="increaseQuantity(${index})">+</button>
                </div>
            </td>
            <td class="text-end text-danger fw-semibold">₹${(item.price * item.quantity).toFixed(2)}</td>
            <td class="text-center">
                <button class="btn btn-sm btn-link text-danger" onclick="removeFromCart(${index})">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>
    `).join('');

    updateTotals();
}

// Increase Quantity
function increaseQuantity(index) {
    cart[index].quantity += 1;
    updateCartDisplay();
}

// Decrease Quantity
function decreaseQuantity(index) {
    if (cart[index].quantity > 1) {
        cart[index].quantity -= 1;
    } else {
        removeFromCart(index);
    }
    updateCartDisplay();
}

// Remove from Cart
function removeFromCart(index) {
    const item = cart[index];
    cart.splice(index, 1);
    updateCartDisplay();
    showNotification(`${item.name} removed from cart`, 'info');
}

// Update Totals
function updateTotals() {
    const subtotal = cart.reduce((total, item) => total + (item.price * item.quantity), 0);
    const productDiscount = cart.reduce((total, item) => total + ((item.oldPrice - item.price) * item.quantity), 0);
    const extraDiscount = 0;
    const couponDiscount = 0;
    const total = subtotal - productDiscount - extraDiscount - couponDiscount;

    // Update display (if elements exist)
    const subtotalEl = document.querySelector('.d-flex.justify-content-between.mb-2:nth-child(1) .fw-semibold');
    const productDiscountEl = document.querySelector('.d-flex.justify-content-between.mb-2:nth-child(2) .fw-semibold');
    const totalEl = document.querySelector('.d-flex.justify-content-between.mb-3.fs-5.fw-bold .text-success');

    if (subtotalEl) subtotalEl.textContent = `₹${subtotal.toFixed(2)}`;
    if (productDiscountEl) productDiscountEl.textContent = `₹${productDiscount.toFixed(2)}`;
    if (totalEl) totalEl.textContent = `₹${total.toFixed(2)}`;
}

// Filter Products
function filterProducts(searchTerm) {
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach(card => {
        const productName = card.querySelector('.product-name').textContent.toLowerCase();
        if (productName.includes(searchTerm)) {
            card.closest('.col-6').style.display = 'block';
        } else {
            card.closest('.col-6').style.display = 'none';
        }
    });
}

// Show Notification using SweetAlert2
function showNotification(message, type = 'success') {
    const iconMap = {
        'success': 'success',
        'danger': 'error',
        'warning': 'warning',
        'info': 'info'
    };

    Swal.fire({
        icon: iconMap[type] || 'success',
        title: message,
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        customClass: {
            popup: 'small-alert'
        }
    });
}

// ==================== CHECKOUT PAGE ====================

document.addEventListener('DOMContentLoaded', function () {
    // Customer Type Selection
    const customerType = document.getElementById('customerType');
    const customerDetailsForm = document.getElementById('customerDetailsForm');

    if (customerType && customerDetailsForm) {
        customerType.addEventListener('change', function () {
            if (this.value === 'regular') {
                customerDetailsForm.style.display = 'block';
            } else {
                customerDetailsForm.style.display = 'none';
            }
        });
    }

    // Shipping Method Selection
    const shippingMethod = document.getElementById('shippingMethod');
    const deliveryAddressForm = document.getElementById('deliveryAddressForm');

    if (shippingMethod && deliveryAddressForm) {
        shippingMethod.addEventListener('change', function () {
            if (this.value === 'delivery') {
                deliveryAddressForm.style.display = 'block';
            } else {
                deliveryAddressForm.style.display = 'none';
            }
        });
    }

    // Payment Method Selection
    const paymentMethodSelect = document.getElementById('paymentMethod');
    const upiDetails = document.getElementById('upiDetails');
    const cashDetails = document.getElementById('cashDetails');

    if (paymentMethodSelect && upiDetails && cashDetails) {
        paymentMethodSelect.addEventListener('change', function () {
            // Hide all payment details first
            upiDetails.style.display = 'none';
            cashDetails.style.display = 'none';

            // Show relevant payment details
            if (this.value === 'upi') {
                upiDetails.style.display = 'block';
            } else if (this.value === 'cash') {
                cashDetails.style.display = 'block';
            }
        });
    }

    // Place Order Button (Checkout Page)
    const checkoutPlaceOrderBtn = document.querySelector('#placeOrderBtn');
    if (checkoutPlaceOrderBtn && window.location.pathname.includes('checkout.html')) {
        checkoutPlaceOrderBtn.addEventListener('click', function () {
            // Validate customer type
            const customerTypeValue = document.getElementById('customerType')?.value;
            if (!customerTypeValue) {
                showNotification('Please select customer type', 'danger');
                return;
            }

            // Validate customer details only for Regular Customer
            if (customerTypeValue === 'regular') {
                const firstName = document.getElementById('firstName')?.value;
                const lastName = document.getElementById('lastName')?.value;
                const phone = document.getElementById('phone')?.value;

                if (!firstName || !lastName || !phone) {
                    showNotification('Please fill in customer details', 'danger');
                    return;
                }
            }

            // Validate shipping method
            const shippingMethodValue = document.getElementById('shippingMethod')?.value;
            if (!shippingMethodValue) {
                showNotification('Please select shipping method', 'danger');
                return;
            }

            // Validate delivery address if delivery is selected
            if (shippingMethodValue === 'delivery') {
                const address = document.getElementById('address')?.value;
                const city = document.getElementById('city')?.value;
                if (!address || !city) {
                    showNotification('Please fill in delivery address', 'danger');
                    return;
                }
            }

            // Validate payment method
            const paymentMethodValue = document.getElementById('paymentMethod')?.value;
            if (!paymentMethodValue) {
                showNotification('Please select payment method', 'danger');
                return;
            }

            // Validate UPI transaction ID if UPI is selected
            if (paymentMethodValue === 'upi') {
                const upiTransactionId = document.getElementById('upiTransactionId')?.value;
                if (!upiTransactionId) {
                    showNotification('Please enter UPI transaction ID', 'danger');
                    return;
                }
            }

            // Show loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
            this.disabled = true;

            // Simulate order processing
            setTimeout(() => {
                showNotification('Order placed successfully!', 'success');

                // Show success modal or redirect
                setTimeout(() => {
                    const orderId = '#' + Math.floor(Math.random() * 100000);
                    Swal.fire({
                        icon: 'success',
                        title: 'Order Placed Successfully!',
                        html: `<p>Thank you for your order!</p><p class="fw-bold text-success">Order ID: ${orderId}</p>`,
                        confirmButtonColor: '#28a745',
                        confirmButtonText: 'Continue Shopping',
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = 'dashboard.html';
                        }
                    });
                }, 1500);
            }, 2000);
        });
    }

    // Promo Code Application
    const promoCodeInput = document.getElementById('promoCode');
    if (promoCodeInput) {
        const applyBtn = promoCodeInput.nextElementSibling.querySelector('button');
        applyBtn?.addEventListener('click', function () {
            const code = promoCodeInput.value.trim();
            if (code) {
                // Simulate promo code validation
                if (code.toLowerCase() === 'save10') {
                    showNotification('Promo code applied! 10% discount', 'success');
                } else {
                    showNotification('Invalid promo code', 'danger');
                }
            }
        });
    }

    // Form Validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function (e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // Credit Card Number Formatting
    const cardNumberInput = document.getElementById('cardNumber');
    if (cardNumberInput) {
        cardNumberInput.addEventListener('input', function (e) {
            let value = e.target.value.replace(/\s/g, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            e.target.value = formattedValue;
        });
    }

    // Expiry Date Formatting
    const expiryDateInput = document.getElementById('expiryDate');
    if (expiryDateInput) {
        expiryDateInput.addEventListener('input', function (e) {
            let value = e.target.value.replace(/\s/g, '');
            if (value.length >= 2 && !value.includes('/')) {
                value = value.slice(0, 2) + '/' + value.slice(2);
            }
            e.target.value = value;
        });
    }
});

// ==================== UTILITY FUNCTIONS ====================

// Format Currency
function formatCurrency(amount) {
    return '₹' + amount.toFixed(2);
}

// Calculate Tax
function calculateTax(amount, taxRate = 0.1) {
    return amount * taxRate;
}

// Local Storage Functions
function saveCartToStorage() {
    localStorage.setItem('grostoreCart', JSON.stringify(cart));
}

function loadCartFromStorage() {
    const savedCart = localStorage.getItem('grostoreCart');
    if (savedCart) {
        cart = JSON.parse(savedCart);
        updateCartDisplay();
    }
}

// Initialize cart from storage on page load
document.addEventListener('DOMContentLoaded', function () {
    loadCartFromStorage();
});

// Save cart on unload
window.addEventListener('beforeunload', function () {
    saveCartToStorage();
});

// Print Receipt
function printReceipt() {
    window.print();
}

// Export Order Data
function exportOrderData() {
    const orderData = {
        date: new Date().toISOString(),
        items: cart,
        total: cart.reduce((total, item) => total + (item.price * item.quantity), 0)
    };

    const dataStr = JSON.stringify(orderData, null, 2);
    const dataBlob = new Blob([dataStr], { type: 'application/json' });
    const url = URL.createObjectURL(dataBlob);
    const link = document.createElement('a');
    link.href = url;
    link.download = 'order-' + Date.now() + '.json';
    link.click();
}

// Console log for debugging
console.log('Grostore POS UI Loaded Successfully');
