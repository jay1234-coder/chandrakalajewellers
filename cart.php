<?php
require 'config/db.php'; // Database connection
if (function_exists('cj_is_local_host') && cj_is_local_host()) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
} else {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
}
error_reporting(E_ALL);
ini_set('log_errors', '1');
require_once 'includes/pricing.php';

// Check if the database connection was successful
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Fetch latest rates for price calculation if needed (though cart items should already have final prices)
// For robustness, let's keep it, but it might not be strictly necessary if get_cart_items.php handles all pricing.
$rate = cj_get_standard_rates($conn);
$gold_rate = $rate['gold_rate'] ?? 0;
$silver_rate = $rate['silver_rate'] ?? 0;
$silver_925_rate = $rate['silver_925_rate'] ?? 0;
$making_charges = $rate['making_charges'] ?? 0;

// Metal Name Map for Display
function get_metal_name($metal) {
    $map = [
        'gold' => 'Gold',
        'silver' => 'Silver',
        'silver_925' => '925 Silver'
    ];
    return $map[$metal] ?? 'Unknown';
}

require_once 'includes/seo.php';
$seo = cj_merge_seo([
    'title' => 'Shopping Cart | ChandraKala Jewellers',
    'description' => 'Review your selected gold and silver jewellery before checkout at ChandraKala Jewellers, Khedbrahma.',
    'canonical' => cj_abs_url('cart'),
    'robots' => 'noindex, nofollow',
]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<?php include 'includes/seo-head.php'; ?>
    <link rel="stylesheet" href="css/tailwind.min.css?v=9">
    <link rel="stylesheet" href="css/style.css?v=9">
    <link rel="stylesheet" href="css/admin-theme.css?v=9">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php include 'includes/theme-boot.php'; ?>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
        }
        /* Custom styles for buttons to ensure consistent look */
        .btn-primary {
            background-color: #f59e0b; /* yellow-500 */
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 0.375rem; /* rounded-md */
            font-weight: 600; /* font-semibold */
            transition: background-color 0.2s ease-in-out, transform 0.2s ease-in-out;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .btn-primary:hover {
            background-color: #d97706; /* yellow-600 */
            transform: translateY(-1px);
        }
        .btn-red {
            background-color: #ef4444; /* red-500 */
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem; /* rounded-md */
            font-weight: 600; /* font-semibold */
            transition: background-color 0.2s ease-in-out;
        }
        .btn-red:hover {
            background-color: #dc2626; /* red-600 */
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-gray-50 text-gray-800">

    <?php $activePage = 'cart'; include 'includes/header.php'; ?>

    <main class="container mx-auto p-4 sm:p-6 lg:p-8 flex-grow">
        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- Items Box -->
            <div class="flex-grow lg:w-2/3 bg-white rounded-xl shadow-sm p-6 sm:p-8 border border-gray-100">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 font-serif border-b border-gray-100 pb-4">Your Shopping Cart</h2>

                <div id="loading-message" class="text-center text-gray-500 py-8">
                    <svg class="animate-spin h-8 w-8 mx-auto text-amber-500 mb-2" fill="none" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Loading items...
                </div>

                <div id="empty-cart" class="text-center py-12 hidden">
                    <div class="text-6xl mb-4">🛒</div>
                    <p class="text-lg text-gray-500 mb-6">Your shopping cart is currently empty.</p>
                    <a href="gallery" class="inline-block bg-amber-500 hover:bg-amber-600 text-white font-semibold px-6 py-2.5 rounded-full transition-all duration-200">Start Shopping</a>
                </div>

                <div id="cart-items-list" class="space-y-3 hidden" aria-live="polite">
                    <!-- Responsive cards inserted dynamically (zero horizontal scroll on mobile) -->
                </div>
            </div>
            
            <!-- Summary Box -->
            <div id="summary-box" class="lg:w-1/3 bg-white rounded-xl shadow-sm p-6 border border-gray-100 h-fit hidden">
                <h3 class="text-lg font-bold text-gray-900 mb-4 pb-2 border-b border-gray-100 font-serif">Order Summary</h3>
                <div class="flex justify-between mb-3 text-sm text-gray-600">
                    <span>Subtotal</span>
                    <span id="cart-subtotal" class="font-medium text-gray-900">₹ 0</span>
                </div>
                <div class="flex justify-between items-start gap-2 mb-3 text-sm text-gray-600">
                    <span>Shipping</span>
                    <span class="text-right text-amber-700 font-semibold text-xs">Confirmed on call after booking</span>
                </div>
                <hr class="my-4 border-gray-100">
                <div class="flex justify-between mb-4 text-lg font-bold text-gray-900">
                    <span>Estimated Total</span>
                    <span id="cart-total" class="text-amber-600">₹ 0</span>
                </div>
                <p class="text-[11px] text-gray-500 mb-4 leading-relaxed">
                    No cash return policy; exchange within 7 days (online) or 15 days in-store.
                </p>
                <button id="proceed-checkout-btn" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-3.5 px-6 rounded-lg transition-all duration-200 shadow-sm hover:shadow text-center tracking-wide" onclick="proceedToCheckout()">
                    Proceed to Checkout
                </button>
                <a id="cart-whatsapp-btn" href="https://wa.me/919427080359" target="_blank" rel="noopener" class="w-full mt-3 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors duration-200 text-center text-sm block">
                    Enquire / Book Cart on WhatsApp
                </a>
                <button class="w-full mt-3 bg-gray-50 hover:bg-gray-100 text-gray-700 font-semibold py-2.5 px-6 rounded-lg transition-colors duration-200 text-center text-sm border border-gray-200/60" onclick="window.location.href='gallery'">
                    &larr; Continue Shopping
                </button>
            </div>

        </div>
    </main>

    <?php include 'includes/footer.php'; ?>

    <!-- Custom Alert Modal Structure -->
    <div id="customAlertModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[101] hidden transition-opacity duration-300">
        <div class="bg-white p-6 rounded-xl shadow-xl text-center max-w-sm mx-4 border border-gray-100 animate-slide-up">
            <div class="w-12 h-12 rounded-full bg-amber-50 flex items-center justify-center mx-auto mb-4 text-amber-500">
                <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <p id="customAlertMessage" class="text-base font-semibold text-gray-800 mb-5"></p>
            <div class="alert-buttons flex justify-center gap-4">
                <!-- Buttons dynamically loaded -->
            </div>
        </div>
    </div>

<script>
    // Custom Alert Modal Functions
    function showCustomAlert(message, isConfirm = false, onConfirm = null) {
        let alertModal = document.getElementById('customAlertModal');
        let alertMessage = document.getElementById('customAlertMessage');
        let alertButtons = alertModal.querySelector('.alert-buttons');

        alertMessage.innerText = message;
        alertButtons.innerHTML = ''; // Clear previous buttons

        if (isConfirm) {
            const confirmBtn = document.createElement('button');
            confirmBtn.className = 'bg-amber-500 hover:bg-amber-600 text-white font-bold px-6 py-2.5 rounded-lg transition-colors duration-200 text-sm shadow-sm';
            confirmBtn.innerText = 'Yes';
            confirmBtn.onclick = () => {
                closeCustomAlert();
                if (onConfirm) onConfirm();
            };
            alertButtons.appendChild(confirmBtn);

            const cancelBtn = document.createElement('button');
            cancelBtn.className = 'bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-6 py-2.5 rounded-lg transition-colors duration-200 text-sm border border-gray-200';
            cancelBtn.innerText = 'No';
            cancelBtn.onclick = closeCustomAlert;
            alertButtons.appendChild(cancelBtn);
        } else {
            const okBtn = document.createElement('button');
            okBtn.className = 'bg-amber-500 hover:bg-amber-600 text-white font-bold px-6 py-2.5 rounded-lg transition-colors duration-200 text-sm shadow-sm';
            okBtn.innerText = 'OK';
            okBtn.onclick = closeCustomAlert;
            alertButtons.appendChild(okBtn);
        }

        alertModal.classList.remove('hidden');
    }

    function closeCustomAlert() {
        document.getElementById('customAlertModal').classList.add('hidden');
    }

    // Function to load cart items (responsive mobile cards, zero horizontal scroll)
    async function loadCartItems() {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        const cartList = document.getElementById('cart-items-list');
        const emptyCartMessage = document.getElementById('empty-cart');
        const loadingMessage = document.getElementById('loading-message');
        const summaryBox = document.getElementById('summary-box');
        const waBtn = document.getElementById('cart-whatsapp-btn');

        cartList.innerHTML = '';
        loadingMessage.classList.remove('hidden');

        if (cart.length === 0) {
            cartList.classList.add('hidden');
            summaryBox.classList.add('hidden');
            emptyCartMessage.classList.remove('hidden');
            loadingMessage.classList.add('hidden');
            return;
        }

        try {
            const response = await fetch('get_cart_items.php?ids=' + cart.join(','));
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            const data = await response.json();

            if (data.length === 0) {
                cartList.classList.add('hidden');
                summaryBox.classList.add('hidden');
                emptyCartMessage.classList.remove('hidden');
            } else {
                cartList.classList.remove('hidden');
                summaryBox.classList.remove('hidden');
                emptyCartMessage.classList.add('hidden');

                let subtotal = 0;
                let hasSoldOut = false;
                const waLines = [];

                data.forEach(item => {
                    const soldOut = Number(item.is_sold_out) === 1;
                    const qty = Math.max(1, Number(item.qty) || 1);
                    const unitPrice = parseFloat(item.final_price) || 0;
                    const lineTotal = unitPrice * qty;
                    if (soldOut) hasSoldOut = true;
                    else subtotal += lineTotal;

                    const metalLabel = item.metal_type.replace('_', ' ').split(' ').map(w => w.charAt(0).toUpperCase() + w.slice(1)).join(' ');
                    if (!soldOut) {
                        waLines.push(`${item.name} (Qty: ${qty}, ${parseFloat(item.weight).toFixed(2)}g ${metalLabel}) - ₹${Math.round(lineTotal).toLocaleString('en-IN')}`);
                    }

                    const card = document.createElement('div');
                    card.className = "flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-xl border border-gray-200/80 bg-white shadow-sm" + (soldOut ? " opacity-70" : "");
                    card.innerHTML = `
                        <div class="flex items-start gap-3.5 min-w-0">
                            <a href="product?id=${item.id}" class="shrink-0">
                                <img src="${item.thumb || ('uploads/' + item.image)}" alt="${item.name}" class="w-16 h-16 object-cover rounded-lg border border-gray-100 shadow-sm" loading="lazy" decoding="async" width="64" height="64">
                            </a>
                            <div class="min-w-0 flex-1">
                                <a href="product?id=${item.id}" class="font-semibold text-gray-900 hover:text-amber-600 text-sm sm:text-base block break-words leading-snug">
                                    ${item.name}${soldOut ? ' <span class="text-rose-600 text-xs font-bold ml-1">Sold Out</span>' : ''}
                                </a>
                                <div class="flex flex-wrap items-center gap-2 mt-1.5 text-xs text-gray-500">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded bg-amber-50 text-amber-800 font-medium">${metalLabel}</span>
                                    <span>${parseFloat(item.weight).toFixed(2)} g</span>
                                    ${qty > 1 && !soldOut ? `<span>&bull; ₹${Math.round(unitPrice).toLocaleString('en-IN')} each</span>` : ''}
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between sm:justify-end gap-4 pt-3 sm:pt-0 border-t sm:border-t-0 border-gray-100">
                            <div class="inline-flex items-center border border-gray-200 rounded-lg bg-gray-50">
                                <button type="button" class="px-2.5 py-1 text-sm font-bold text-gray-700 hover:bg-gray-100 rounded-l-lg" onclick="changeCartQty(${item.id}, -1)" aria-label="Decrease quantity">&minus;</button>
                                <span class="px-3 py-1 text-xs font-bold text-gray-900">${qty}</span>
                                <button type="button" class="px-2.5 py-1 text-sm font-bold text-gray-700 hover:bg-gray-100 rounded-r-lg" onclick="changeCartQty(${item.id}, 1)" aria-label="Increase quantity">+</button>
                            </div>
                            <div class="text-right">
                                <div class="text-sm sm:text-base font-bold text-gray-900">${soldOut ? '—' : '₹ ' + Math.round(lineTotal).toLocaleString('en-IN')}</div>
                                <button type="button" class="text-xs text-rose-600 hover:text-rose-700 font-semibold mt-0.5" onclick="removeFromCart(${item.id})">Remove</button>
                            </div>
                        </div>
                    `;
                    cartList.appendChild(card);
                });

                document.getElementById('cart-subtotal').innerText = '₹ ' + Math.round(subtotal).toLocaleString('en-IN');
                document.getElementById('cart-total').innerText = '₹ ' + Math.round(subtotal).toLocaleString('en-IN');

                if (waBtn && waLines.length > 0) {
                    const waText = encodeURIComponent("Namaste ChandraKala Jewellers! I would like to enquire / book my cart:\n" + waLines.join("\n") + "\nEstimated Total: ₹" + Math.round(subtotal).toLocaleString('en-IN'));
                    waBtn.href = "https://wa.me/919427080359?text=" + waText;
                }

                const checkoutBtn = document.getElementById('proceed-checkout-btn');
                if (checkoutBtn) {
                    if (hasSoldOut || subtotal <= 0) {
                        checkoutBtn.disabled = true;
                        checkoutBtn.classList.add('opacity-50', 'cursor-not-allowed');
                        if (hasSoldOut) checkoutBtn.title = 'Remove sold-out items before checkout';
                    } else {
                        checkoutBtn.disabled = false;
                        checkoutBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                        checkoutBtn.removeAttribute('title');
                    }
                }
            }
        } catch (error) {
            console.error('Error fetching cart items:', error);
            showCustomAlert('Failed to load cart items. Please try again.');
            cartList.classList.add('hidden');
            summaryBox.classList.add('hidden');
            emptyCartMessage.classList.remove('hidden');
            emptyCartMessage.innerHTML = '<p class="text-red-500">Failed to load cart items. Please refresh the page.</p>';
        } finally {
            loadingMessage.classList.add('hidden');
        }
    }

    function changeCartQty(id, delta) {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        const pid = Number(id);
        if (delta > 0) {
            cart.push(pid);
            localStorage.setItem('cart', JSON.stringify(cart));
            if (typeof updateCartCount === 'function') updateCartCount();
            loadCartItems();
        } else if (delta < 0) {
            const idx = cart.findIndex(item => Number(item) === pid);
            if (idx === -1) return;
            const currentCount = cart.filter(item => Number(item) === pid).length;
            if (currentCount <= 1) {
                removeFromCart(id);
                return;
            }
            cart.splice(idx, 1);
            localStorage.setItem('cart', JSON.stringify(cart));
            if (typeof updateCartCount === 'function') updateCartCount();
            loadCartItems();
        }
    }

    function removeFromCart(id) {
        showCustomAlert('Are you sure you want to remove this item from your cart?', true, () => {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            cart = cart.filter(item => Number(item) !== Number(id));
            localStorage.setItem('cart', JSON.stringify(cart));
            if (typeof updateCartCount === 'function') updateCartCount();
            loadCartItems();
        });
    }

    function proceedToCheckout() {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        if (cart.length === 0) {
            showCustomAlert('Your cart is empty!');
        } else {
            window.location.href = 'checkout';
        }
    }

    window.onload = loadCartItems;
</script>
</body>
</html>
