<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>ValoPOS | Modern Sales Terminal</title>
    <!-- Google Fonts + Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Bootstrap 5 (only grid and modal, no extra modules) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f0f4f9;
            overflow: hidden;
            height: 100vh;
        }

        /* custom scrollbar */
        ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }
        ::-webkit-scrollbar-track {
            background: #eef2f6;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        /* main terminal layout – full width sale screen (no sidebar, no extra modules) */
        .terminal-container {
            display: flex;
            height: 100vh;
            width: 100%;
            background: #f7fafc;
        }

        /* LEFT PANEL: scanning & product reference (display-only) */
        .scan-panel {
            flex: 7;
            display: flex;
            flex-direction: column;
            padding: 28px 28px 24px 32px;
            overflow-y: auto;
            background: #f7fafc;
        }

        /* prominent scanner card */
        .scanner-card {
            background: #ffffff;
            border-radius: 32px;
            padding: 24px 28px;
            margin-bottom: 28px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.02), 0 1px 3px rgba(0, 0, 0, 0.03);
            border: 1px solid #eef3fa;
            transition: all 0.2s;
        }
        .scanner-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }
        .scanner-header i {
            font-size: 1.8rem;
            color: #2c6e5c;
        }
        .scanner-header h3 {
            font-weight: 700;
            font-size: 1.3rem;
            margin: 0;
            color: #1e2f3a;
        }
        .barcode-input-wrapper {
            background: #ffffff;
            border-radius: 80px;
            border: 1.5px solid #e0eaf1;
            transition: 0.2s;
            display: flex;
            align-items: center;
        }
        .barcode-input-wrapper:focus-within {
            border-color: #5a9e8f;
            box-shadow: 0 0 0 3px rgba(90, 158, 143, 0.2);
        }
        .barcode-input-wrapper span {
            background: transparent;
            padding-left: 22px;
            color: #7f95aa;
            font-size: 1.2rem;
        }
        .barcode-input-wrapper input {
            border: none;
            padding: 16px 18px;
            font-size: 1rem;
            font-family: 'Inter', monospace;
            font-weight: 500;
            letter-spacing: 0.3px;
            background: transparent;
            width: 100%;
            outline: none;
        }
        .hint-text {
            margin-top: 14px;
            font-size: 0.7rem;
            color: #8198ab;
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        /* product catalog – reference only, no click-to-add */
        .catalog-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 20px 0 18px 0;
            flex-wrap: wrap;
            gap: 12px;
        }
        .catalog-header h4 {
            font-weight: 600;
            font-size: 1rem;
            color: #2a4a55;
            margin: 0;
        }
        .search-input-group {
            background: white;
            border-radius: 60px;
            border: 1px solid #e2eaf2;
            padding: 4px 8px;
            display: flex;
            align-items: center;
            width: 260px;
        }
        .search-input-group i {
            padding-left: 14px;
            color: #8aa4b5;
        }
        .search-input-group input {
            border: none;
            padding: 10px 12px;
            font-size: 0.85rem;
            width: 100%;
            background: transparent;
            outline: none;
        }
        .category-filters {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .chip {
            background: white;
            border: 1px solid #e2eaf1;
            padding: 6px 18px;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 500;
            color: #2b5563;
            cursor: pointer;
            transition: 0.15s;
        }
        .chip i {
            margin-right: 6px;
            font-size: 0.75rem;
        }
        .chip.active {
            background: #2c6e5c;
            border-color: #2c6e5c;
            color: white;
        }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .product-card {
            background: white;
            border-radius: 28px;
            padding: 18px 12px 16px;
            text-align: center;
            border: 1px solid #eef3fa;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            transition: 0.1s;
            cursor: default;
        }
        .product-icon {
            font-size: 2.5rem;
            color: #417e6e;
            margin-bottom: 8px;
        }
        .product-name {
            font-weight: 700;
            font-size: 0.9rem;
            margin-bottom: 4px;
            color: #1a2e38;
        }
        .product-price {
            font-weight: 700;
            font-size: 1.1rem;
            color: #2d6a4f;
        }
        .product-sku {
            font-size: 0.65rem;
            background: #f0f5fa;
            display: inline-block;
            padding: 4px 12px;
            border-radius: 50px;
            margin-top: 8px;
            color: #4e6f7e;
        }
        .stock-badge {
            font-size: 0.65rem;
            margin-top: 6px;
            color: #7493a3;
        }

        /* RIGHT PANEL – CART (transaction core) */
        .cart-panel {
            flex: 3.2;
            background: #ffffff;
            border-left: 1px solid #edf2f8;
            display: flex;
            flex-direction: column;
            box-shadow: -6px 0 18px rgba(0, 0, 0, 0.02);
            height: 100vh;
        }
        .cart-header {
            padding: 24px 22px 12px 22px;
            border-bottom: 1px solid #eff4fa;
        }
        .cart-header h3 {
            font-weight: 700;
            font-size: 1.2rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 16px 18px;
        }
        .cart-item {
            background: #fefefe;
            border-radius: 24px;
            padding: 16px;
            margin-bottom: 14px;
            border: 1px solid #eff3f8;
            transition: 0.1s;
        }
        .item-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        .item-name {
            font-weight: 700;
            font-size: 0.95rem;
        }
        .item-total {
            font-weight: 700;
            color: #2c6e5c;
        }
        .item-details small {
            color: #7e95a5;
            font-size: 0.7rem;
        }
        .qty-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 8px;
        }
        .qty-btn {
            background: #eff3f8;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 32px;
            font-weight: 700;
            transition: 0.1s;
        }
        .qty-btn:hover {
            background: #e2e8f0;
        }
        .remove-item {
            color: #a7bbc9;
            cursor: pointer;
            margin-left: auto;
            font-size: 0.9rem;
        }
        .remove-item:hover {
            color: #dd6b6b;
        }

        /* cart summary */
        .cart-summary {
            border-top: 1px solid #eef3fc;
            padding: 20px 24px 28px;
            background: white;
        }
        .summary-line {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 0.9rem;
            color: #2c4b5a;
        }
        .total-line {
            font-size: 1.6rem;
            font-weight: 800;
            color: #1b4b5c;
            margin: 12px 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: baseline;
        }
        .btn-checkout {
            background: #2c6e5c;
            border: none;
            border-radius: 60px;
            padding: 15px;
            font-weight: 700;
            width: 100%;
            font-size: 1rem;
            transition: 0.2s;
        }
        .btn-checkout:hover:not(:disabled) {
            background: #1a5949;
            transform: translateY(-1px);
        }
        .btn-clear {
            border-radius: 60px;
            padding: 12px;
            font-weight: 500;
            width: 100%;
            border: 1px solid #dfe8f0;
            background: white;
            margin-top: 12px;
        }
        .btn-clear:hover {
            background: #fef6f5;
            border-color: #f0cac2;
        }

        /* payment modal (minimal, modern) */
        .numpad-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 16px;
        }
        .notification {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 9999;
            border-radius: 60px;
            padding: 12px 26px;
            font-weight: 500;
            background: #1f2e3a;
            color: white;
            box-shadow: 0 12px 22px rgba(0,0,0,0.1);
            font-size: 0.85rem;
        }
        /* hidden global scanner input */
        #global-barcode-scanner {
            position: fixed;
            top: -200px;
            left: -200px;
            opacity: 0;
            pointer-events: none;
        }
        @media (max-width: 960px) {
            .terminal-container {
                flex-direction: column;
            }
            .scan-panel, .cart-panel {
                flex: auto;
                height: 50%;
            }
            .cart-panel {
                border-left: none;
                border-top: 1px solid #e7edf4;
            }
            .product-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }
        }
        button:active {
            transform: scale(0.98);
        }
    </style>
</head>
<body>
    <!-- hidden global barcode input (always in focus) -->
    <input type="text" id="global-barcode-scanner" autofocus>

    <div class="terminal-container">
        <!-- LEFT: scanning & product reference area (barcode first) -->
        <div class="scan-panel">
            <div class="scanner-card">
                <div class="scanner-header">
                    <i class="fas fa-qrcode"></i>
                    <h3>Scan items</h3>
                </div>
                <div class="barcode-input-wrapper">
                    <span class="input-group-text bg-transparent border-0"><i class="fas fa-upc-scan"></i></span>
                    <input type="text" id="barcode-manual-input" placeholder="Scan or type SKU / barcode" autocomplete="off">
                </div>
                <div class="hint-text">
                    <span><i class="fas fa-barcode"></i> Supported: BEV001, BEV002, BEV003, FOOD001, FOOD002, FOOD003, SNK001, SNK002, SNK003</span>
                </div>
            </div>

            <div class="catalog-header">
                <h4><i class="fas fa-cube"></i> Product reference catalog (display only)</h4>
                <div class="search-input-group">
                    <i class="fas fa-search"></i>
                    <input type="text" id="search-catalog" placeholder="Find by name or SKU">
                </div>
            </div>
            <div class="category-filters" id="category-filters"></div>
            <div class="product-grid" id="product-grid"></div>
        </div>

        <!-- RIGHT: Sales cart / transaction panel -->
        <div class="cart-panel">
            <div class="cart-header">
                <h3><i class="fas fa-shopping-basket"></i> Current sale</h3>
            </div>
            <div class="cart-items" id="cart-items-container">
                <div class="text-center text-muted mt-5">
                    <i class="fas fa-receipt fa-3x mb-3 opacity-50"></i>
                    <p>No items scanned</p>
                    <small>Use barcode scanner to add products</small>
                </div>
            </div>
            <div class="cart-summary">
                <div class="summary-line"><span>Subtotal</span><span id="subtotal-amount">$0.00</span></div>
                <div class="summary-line"><span>Tax (10%)</span><span id="tax-amount">$0.00</span></div>
                <div class="total-line"><span>Total</span><strong id="total-amount">$0.00</strong></div>
                <button class="btn-checkout text-white" id="checkout-button" disabled><i class="fas fa-credit-card me-2"></i> Checkout</button>
                <button class="btn-clear" id="clear-cart-button"><i class="fas fa-trash-alt me-2"></i> Clear cart</button>
            </div>
        </div>
    </div>

    <!-- PAYMENT MODAL (simple and efficient) -->
    <div class="modal fade" id="paymentModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 36px;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Complete payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body pt-2">
                    <div class="text-center mb-3">
                        <span class="text-secondary">Total due</span>
                        <h2 class="fw-bold" id="modal-total-due">$0.00</h2>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Payment method</label>
                        <select class="form-select" id="payment-method" style="border-radius: 60px;">
                            <option value="cash">Cash</option>
                            <option value="card">Credit / Debit Card</option>
                            <option value="mobile">Mobile wallet</option>
                        </select>
                    </div>
                    <div id="cash-payment-section">
                        <label class="form-label">Amount received</label>
                        <input type="number" id="paid-amount-input" class="form-control form-control-lg" placeholder="0.00" step="0.01">
                        <div id="change-preview" class="mt-3 p-3 bg-light rounded-4" style="display: none;">
                            <strong>Change due:</strong>
                            <h3 class="text-success mt-1" id="change-value">$0.00</h3>
                        </div>
                        <div class="numpad-grid mt-3">
                            <button class="btn btn-outline-secondary numpad-key" data-val="1">1</button>
                            <button class="btn btn-outline-secondary numpad-key" data-val="2">2</button>
                            <button class="btn btn-outline-secondary numpad-key" data-val="3">3</button>
                            <button class="btn btn-outline-secondary numpad-key" data-val="4">4</button>
                            <button class="btn btn-outline-secondary numpad-key" data-val="5">5</button>
                            <button class="btn btn-outline-secondary numpad-key" data-val="6">6</button>
                            <button class="btn btn-outline-secondary numpad-key" data-val="7">7</button>
                            <button class="btn btn-outline-secondary numpad-key" data-val="8">8</button>
                            <button class="btn btn-outline-secondary numpad-key" data-val="9">9</button>
                            <button class="btn btn-outline-secondary numpad-key" data-val="0">0</button>
                            <button class="btn btn-outline-secondary numpad-key" data-val=".">.</button>
                            <button class="btn btn-danger" id="clear-numpad-btn">C</button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-dark px-4" id="finalize-payment-btn"><i class="fas fa-check-circle me-1"></i> Complete Sale</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // product catalog
        const productCatalog = [
            { id: 1, name: 'Coffee', price: 2.50, category: 'beverages', sku: 'BEV001', stock: 50, icon: 'fa-mug-hot' },
            { id: 2, name: 'Tea', price: 2.00, category: 'beverages', sku: 'BEV002', stock: 45, icon: 'fa-mug-saucer' },
            { id: 3, name: 'Hot Chocolate', price: 3.00, category: 'beverages', sku: 'BEV003', stock: 30, icon: 'fa-mug-hot' },
            { id: 4, name: 'Sandwich', price: 5.99, category: 'food', sku: 'FOOD001', stock: 25, icon: 'fa-bread-slice' },
            { id: 5, name: 'Burger', price: 7.99, category: 'food', sku: 'FOOD002', stock: 20, icon: 'fa-hamburger' },
            { id: 6, name: 'Salad', price: 6.99, category: 'food', sku: 'FOOD003', stock: 15, icon: 'fa-leaf' },
            { id: 7, name: 'Chips', price: 1.99, category: 'snacks', sku: 'SNK001', stock: 100, icon: 'fa-cookie-bite' },
            { id: 8, name: 'Chocolate Bar', price: 1.50, category: 'snacks', sku: 'SNK002', stock: 80, icon: 'fa-candy-cane' },
            { id: 9, name: 'Nuts', price: 2.49, category: 'snacks', sku: 'SNK003', stock: 60, icon: 'fa-seedling' }
        ];

        let cartItems = [];
        let activeCategory = 'all';
        let paymentModal = null;

        // Helper notifications
        function showFloatingMessage(msg, type = 'info') {
            const bgMap = { success: '#2c6e5c', danger: '#c05a5a', warning: '#e6b422', info: '#2b6a8f' };
            const $note = $(`<div class="notification"><i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-info-circle'} me-2"></i>${msg}</div>`);
            $note.css('background', bgMap[type] || '#2c6e5c');
            $('body').append($note);
            setTimeout(() => $note.fadeOut(() => $note.remove()), 2500);
        }

        // add product via barcode scanning
        function addProductBySku(sku) {
            const product = productCatalog.find(p => p.sku === sku);
            if (!product) {
                showFloatingMessage(`SKU ${sku} not found`, 'danger');
                return false;
            }
            const existing = cartItems.find(i => i.id === product.id);
            if (existing) {
                if (existing.quantity + 1 > product.stock) {
                    showFloatingMessage(`Only ${product.stock} available`, 'warning');
                    return false;
                }
                existing.quantity++;
                existing.total = existing.price * existing.quantity;
            } else {
                cartItems.push({
                    id: product.id,
                    name: product.name,
                    price: product.price,
                    quantity: 1,
                    total: product.price
                });
            }
            renderCart();
            showFloatingMessage(`${product.name} added`, 'success');
            return true;
        }

        // cart functions
        function updateCartItemQuantity(id, delta) {
            const idx = cartItems.findIndex(i => i.id === id);
            if (idx === -1) return;
            const item = cartItems[idx];
            const productStock = productCatalog.find(p => p.id === id).stock;
            const newQty = item.quantity + delta;
            if (newQty <= 0) {
                cartItems.splice(idx, 1);
            } else if (newQty <= productStock) {
                item.quantity = newQty;
                item.total = item.price * newQty;
            } else {
                showFloatingMessage('Stock limit reached', 'warning');
                return;
            }
            renderCart();
        }

        function removeCartItem(id) {
            cartItems = cartItems.filter(i => i.id !== id);
            renderCart();
            showFloatingMessage('Item removed', 'info');
        }

        function renderCart() {
            const $container = $('#cart-items-container');
            if (cartItems.length === 0) {
                $container.html(`<div class="text-center text-muted mt-5"><i class="fas fa-receipt fa-3x mb-3 opacity-50"></i><p>No items scanned</p><small>Use barcode scanner to add products</small></div>`);
                $('#checkout-button').prop('disabled', true);
            } else {
                let html = '';
                cartItems.forEach(item => {
                    html += `
                        <div class="cart-item">
                            <div class="item-info">
                                <span class="item-name">${escapeHtml(item.name)}</span>
                                <span class="item-total">$${item.total.toFixed(2)}</span>
                            </div>
                            <div class="item-details"><small>$${item.price.toFixed(2)} each</small></div>
                            <div class="qty-actions">
                                <button class="qty-btn" data-action="decr" data-id="${item.id}">-</button>
                                <span class="fw-bold">${item.quantity}</span>
                                <button class="qty-btn" data-action="incr" data-id="${item.id}">+</button>
                                <i class="fas fa-trash-alt remove-item" data-id="${item.id}"></i>
                            </div>
                        </div>
                    `;
                });
                $container.html(html);
                $('#checkout-button').prop('disabled', false);
                // attach dynamic events
                $('.qty-btn[data-action="decr"]').click(function() { updateCartItemQuantity(parseInt($(this).data('id')), -1); });
                $('.qty-btn[data-action="incr"]').click(function() { updateCartItemQuantity(parseInt($(this).data('id')), 1); });
                $('.remove-item').click(function() { removeCartItem(parseInt($(this).data('id'))); });
            }
            const subtotal = cartItems.reduce((sum, i) => sum + i.total, 0);
            const tax = subtotal * 0.1;
            const total = subtotal + tax;
            $('#subtotal-amount').text(`$${subtotal.toFixed(2)}`);
            $('#tax-amount').text(`$${tax.toFixed(2)}`);
            $('#total-amount').text(`$${total.toFixed(2)}`);
        }

        function clearCart() {
            if (cartItems.length && confirm('Clear all items from cart?')) {
                cartItems = [];
                renderCart();
                showFloatingMessage('Cart cleared', 'info');
            } else if (cartItems.length === 0) {
                showFloatingMessage('Cart already empty', 'info');
            }
        }

        // product reference UI  (display only)
        function renderReferenceProducts() {
            let filtered = productCatalog;
            if (activeCategory !== 'all') filtered = productCatalog.filter(p => p.category === activeCategory);
            const searchTerm = $('#search-catalog').val().toLowerCase();
            if (searchTerm) filtered = filtered.filter(p => p.name.toLowerCase().includes(searchTerm) || p.sku.toLowerCase().includes(searchTerm));
            const $grid = $('#product-grid');
            $grid.empty();
            filtered.forEach(prod => {
                $grid.append(`
                    <div class="product-card">
                        <div class="product-icon"><i class="fas ${prod.icon}"></i></div>
                        <div class="product-name">${prod.name}</div>
                        <div class="product-price">$${prod.price.toFixed(2)}</div>
                        <div class="product-sku">SKU: ${prod.sku}</div>
                        <div class="stock-badge"><i class="fas fa-boxes"></i> ${prod.stock} left</div>
                    </div>
                `);
            });
        }

        function buildCategoryFilters() {
            const cats = [
                { key: 'all', label: 'All', icon: 'fa-th' },
                { key: 'beverages', label: 'Beverages', icon: 'fa-coffee' },
                { key: 'food', label: 'Food', icon: 'fa-utensils' },
                { key: 'snacks', label: 'Snacks', icon: 'fa-cookie' }
            ];
            const $container = $('#category-filters');
            $container.empty();
            cats.forEach(c => {
                const activeClass = activeCategory === c.key ? 'active' : '';
                $container.append(`<div class="chip ${activeClass}" data-cat="${c.key}"><i class="fas ${c.icon}"></i> ${c.label}</div>`);
            });
            $('.chip').click(function() {
                activeCategory = $(this).data('cat');
                buildCategoryFilters();
                renderReferenceProducts();
            });
        }

        function escapeHtml(str) {
            return str.replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }

        // checkout & payment
        function openPaymentModal() {
            if (cartItems.length === 0) {
                showFloatingMessage('No items to checkout', 'warning');
                return;
            }
            const totalRaw = cartItems.reduce((s,i) => s + i.total, 0);
            const finalTotal = totalRaw + totalRaw * 0.1;
            $('#modal-total-due').text(`$${finalTotal.toFixed(2)}`);
            $('#paid-amount-input').val('');
            $('#change-preview').hide();
            paymentModal.show();
        }

        function finalizeSale() {
            const totalDue = parseFloat($('#total-amount').text().replace('$', ''));
            const method = $('#payment-method').val();
            let paidAmount = parseFloat($('#paid-amount-input').val());
            if (method === 'cash') {
                if (isNaN(paidAmount) || paidAmount < totalDue) {
                    showFloatingMessage('Insufficient amount', 'danger');
                    return;
                }
            } else {
                paidAmount = totalDue;
            }
            const change = paidAmount - totalDue;
            showFloatingMessage(`Payment completed. Change: $${change.toFixed(2)}`, 'success');
            cartItems = [];
            renderCart();
            paymentModal.hide();
        }

        $(document).ready(function() {
            renderReferenceProducts();
            buildCategoryFilters();
            renderCart();
            paymentModal = new bootstrap.Modal($('#paymentModal')[0]);

            // barcode scanner logic (global hidden + visible input)
            const processBarcode = (rawValue) => {
                const code = rawValue.trim();
                if (code) addProductBySku(code);
            };
            $('#global-barcode-scanner').on('keypress', function(e) {
                if (e.which === 13) {
                    const val = $(this).val().trim();
                    if (val) processBarcode(val);
                    $(this).val('');
                    e.preventDefault();
                }
            });
            $('#barcode-manual-input').on('keypress', function(e) {
                if (e.which === 13) {
                    const val = $(this).val().trim();
                    if (val) processBarcode(val);
                    $(this).val('');
                    e.preventDefault();
                }
            });
            $('#search-catalog').on('input', renderReferenceProducts);
            $('#checkout-button').click(openPaymentModal);
            $('#clear-cart-button').click(clearCart);

            // payment modal handlers
            $('#payment-method').change(function() {
                if ($(this).val() === 'cash') $('#cash-payment-section').show();
                else { $('#cash-payment-section').hide(); $('#paid-amount-input').val($('#modal-total-due').text().replace('$', '')); }
            });
            $('#paid-amount-input').on('input', function() {
                const paid = parseFloat($(this).val()) || 0;
                const total = parseFloat($('#modal-total-due').text().replace('$', ''));
                const diff = paid - total;
                if (diff >= 0) { $('#change-value').text(`$${diff.toFixed(2)}`); $('#change-preview').show(); }
                else { $('#change-value').text(`$${Math.abs(diff).toFixed(2)} short`); $('#change-preview').show(); }
            });
            $('.numpad-key').click(function() {
                const val = $(this).data('val');
                const current = $('#paid-amount-input').val();
                $('#paid-amount-input').val(current + val);
                $('#paid-amount-input').trigger('input');
            });
            $('#clear-numpad-btn').click(() => { $('#paid-amount-input').val(''); $('#paid-amount-input').trigger('input'); });
            $('#finalize-payment-btn').click(finalizeSale);
            $(document).click(() => $('#global-barcode-scanner').focus());
        });
    </script>
</body>
</html>