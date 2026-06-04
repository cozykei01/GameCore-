document.addEventListener('DOMContentLoaded', () => {
    // -------------------------------------------------------------
    // Sound & Logging Helpers
    // -------------------------------------------------------------
    const playHoverSfx = () => {
        if (typeof window.playSfx === 'function') {
            window.playSfx('hover');
        }
    };

    const playClickSfx = () => {
        if (typeof window.playSfx === 'function') {
            window.playSfx('click');
        }
    };

    const playConfirmSfx = () => {
        if (typeof window.playSfx === 'function') {
            window.playSfx('confirm');
        }
    };

    const logToHud = (msg) => {
        if (typeof window.logTerminal === 'function') {
            window.logTerminal(msg);
        } else {
            console.log(`HUD LOG: ${msg}`);
        }
    };

    // -------------------------------------------------------------
    // State Management
    // -------------------------------------------------------------
    let cart = [];
    try {
        const storedCart = localStorage.getItem('gamecore_cart');
        if (storedCart) {
            cart = JSON.parse(storedCart);
        }
    } catch (e) {
        console.error('Failed to parse cart storage data.', e);
    }

    const saveCart = () => {
        localStorage.setItem('gamecore_cart', JSON.stringify(cart));
        renderCart();
        window.dispatchEvent(new CustomEvent('gamecore-cart-updated', { detail: cart }));
    };

    // -------------------------------------------------------------
    // DOM Elements
    // -------------------------------------------------------------
    const cartDrawer = document.getElementById('cart-drawer');
    const cartOverlay = document.getElementById('cart-drawer-overlay');
    const closeBtn = document.getElementById('cart-drawer-close');
    const cartTrigger = document.getElementById('cart-trigger');
    const cartItemsList = document.getElementById('cart-items-list');
    const subtotalText = document.getElementById('cart-subtotal');
    const taxText = document.getElementById('cart-tax');
    const totalText = document.getElementById('cart-total');
    const checkoutBtn = document.getElementById('cart-checkout-btn');

    // -------------------------------------------------------------
    // Open / Close Controls
    // -------------------------------------------------------------
    const openCartDrawer = () => {
        document.body.classList.add('cart-open');
        logToHud("ACCESSING CART INVENTORY BUFFER... PANEL OPENED.");
    };

    const closeCartDrawer = () => {
        document.body.classList.remove('cart-open');
        logToHud("INVENTORY PANEL MINIMIZED TO BACKGROUND.");
    };

    if (cartTrigger) {
        // Remove duplicate trigger listener from navbar.js
        cartTrigger.replaceWith(cartTrigger.cloneNode(true));
        const newCartTrigger = document.getElementById('cart-trigger');
        newCartTrigger.addEventListener('mouseenter', playHoverSfx);
        newCartTrigger.addEventListener('click', () => {
            playClickSfx();
            openCartDrawer();
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('mouseenter', playHoverSfx);
        closeBtn.addEventListener('click', () => {
            playClickSfx();
            closeCartDrawer();
        });
    }

    if (cartOverlay) {
        cartOverlay.addEventListener('click', closeCartDrawer);
    }

    // Esc key close helper
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && document.body.classList.contains('cart-open')) {
            closeCartDrawer();
        }
    });

    // -------------------------------------------------------------
    // Intercept "Add to Cart" Actions dynamically
    // -------------------------------------------------------------
    document.addEventListener('click', (e) => {
        const buyBtn = e.target.closest('.buy-btn');
        if (buyBtn) {
            e.preventDefault();
            e.stopPropagation();

            const card = buyBtn.closest('.game-card');
            if (card) {
                const title = card.querySelector('.card-title') ? card.querySelector('.card-title').textContent.trim() : 'UNKNOWN MODULE';
                const priceText = card.querySelector('.card-price') ? card.querySelector('.card-price').textContent : '$0.00';
                const priceVal = parseFloat(priceText.replace('$', '')) || 0.0;
                const imageUrl = card.querySelector('.card-media img') ? card.querySelector('.card-media img').src : '';
                const format = card.dataset.format ? card.dataset.format.split(',')[0].trim() : 'Digital Key';

                addToCart({
                    id: title,
                    title: title,
                    price: priceVal,
                    image: imageUrl,
                    quantity: 1,
                    version: 'Standard Edition',
                    format: format
                });
            }
        }

        const acquireBtn = e.target.closest('.acquire-btn');
        if (acquireBtn) {
            e.preventDefault();
            e.stopPropagation();

            const slide = acquireBtn.closest('.hero-slide');
            if (slide) {
                const title = slide.querySelector('.hero-title') ? slide.querySelector('.hero-title').textContent.trim() : 'UNKNOWN MODULE';
                const priceText = slide.querySelector('.hero-price') ? slide.querySelector('.hero-price').textContent : '$0.00';
                const priceVal = parseFloat(priceText.replace('$', '')) || 0.0;
                
                // Spotlights use background styles for image, let's use a default placeholder or standard image if none found
                const imageUrl = 'https://images.unsplash.com/photo-1614728894747-a83421e2b9c9?q=80&w=400&auto=format&fit=crop';

                addToCart({
                    id: title,
                    title: title,
                    price: priceVal,
                    image: imageUrl,
                    quantity: 1,
                    version: 'Standard Edition',
                    format: 'Digital Key'
                });
            }
        }
    });

    const addToCart = (item) => {
        playConfirmSfx();

        const existingItem = cart.find(i => i.id === item.id);
        if (existingItem) {
            existingItem.quantity += 1;
            logToHud(`COMPILING INCREMENT SIGNAL: [${item.title.toUpperCase()}] QTY IS NOW [${existingItem.quantity}]`);
        } else {
            cart.push(item);
            logToHud(`COMPILING MODULE ACQUISITION: [${item.title.toUpperCase()}] VAL: [$${item.price.toFixed(2)}]`);
        }

        saveCart();
        openCartDrawer();

        // Dispatch system notification
        window.dispatchEvent(new CustomEvent('gamecore-notification-add', {
            detail: {
                title: 'Cargo compiled',
                message: `[${item.title.toUpperCase()}] added to inventory buffer.`,
                type: 'success'
            }
        }));
    };

    // -------------------------------------------------------------
    // Render Cart HTML & Computations
    // -------------------------------------------------------------
    const renderCart = () => {
        if (!cartItemsList) return;

        if (cart.length === 0) {
            cartItemsList.innerHTML = `
                <div class="cart-empty-state">
                    <svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="rgba(0, 255, 213, 0.2)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="empty-cart-icon">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <p class="empty-text">NO ITEMS LOADED IN THE SHOPPING CART</p>
                </div>
            `;
            if (subtotalText) subtotalText.textContent = '$0.00';
            if (taxText) taxText.textContent = '$0.00';
            if (totalText) totalText.textContent = '$0.00';
            if (checkoutBtn) {
                checkoutBtn.disabled = true;
            }
            return;
        }

        if (checkoutBtn) {
            checkoutBtn.disabled = false;
        }

        let subtotal = 0;
        cartItemsList.innerHTML = '';

        cart.forEach((item, index) => {
            // Version Pricing surcharges:
            // Standard = +$0.00, Deluxe = +$10.00, Collector's = +$20.00
            let surcharge = 0;
            if (item.version === 'Deluxe Edition') surcharge = 10.00;
            if (item.version === 'Collector\'s Edition') surcharge = 20.00;

            const basePrice = item.price;
            const singlePriceTotal = basePrice + surcharge;
            const itemTotal = singlePriceTotal * item.quantity;
            subtotal += itemTotal;

            const cartItemDiv = document.createElement('div');
            cartItemDiv.className = 'cart-item';
            cartItemDiv.innerHTML = `
                <div class="cart-item-media">
                    <img src="${item.image}" alt="${item.title}">
                </div>
                <div class="cart-item-details">
                    <div class="cart-item-title-row">
                        <h4 class="cart-item-title">${item.title}</h4>
                    </div>
                    
                    <!-- Version Selection -->
                    <div style="position: relative;">
                        <select class="cart-item-version-select" data-index="${index}">
                            <option value="Standard Edition" ${item.version === 'Standard Edition' ? 'selected' : ''}>Standard Edition (+$0.00)</option>
                            <option value="Deluxe Edition" ${item.version === 'Deluxe Edition' ? 'selected' : ''}>Deluxe Edition (+$10.00)</option>
                            <option value="Collector's Edition" ${item.version === 'Collector\'s Edition' ? 'selected' : ''}>Collector's Edition (+$20.00)</option>
                        </select>
                    </div>

                    <div class="cart-item-qty-row">
                        <div class="qty-selector">
                            <button type="button" class="qty-btn qty-minus" data-index="${index}">-</button>
                            <span class="qty-value">${item.quantity}</span>
                            <button type="button" class="qty-btn qty-plus" data-index="${index}">+</button>
                        </div>
                        <span class="label-dim" style="font-size: 0.75rem;">${item.format}</span>
                    </div>
                </div>
                <div class="cart-item-price-col">
                    <span class="cart-item-price">$${itemTotal.toFixed(2)}</span>
                    <button type="button" class="cart-item-remove" data-index="${index}" aria-label="Remove Item">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            <line x1="10" y1="11" x2="10" y2="17"></line>
                            <line x1="14" y1="11" x2="14" y2="17"></line>
                        </svg>
                    </button>
                </div>
            `;
            cartItemsList.appendChild(cartItemDiv);
        });

        // Compute Subtotal, Tax/Fee (5%), and Grand Total
        const taxVal = subtotal * 0.05;
        const totalVal = subtotal + taxVal;

        if (subtotalText) subtotalText.textContent = `$${subtotal.toFixed(2)}`;
        if (taxText) taxText.textContent = `$${taxVal.toFixed(2)}`;
        if (totalText) totalText.textContent = `$${totalVal.toFixed(2)}`;

        // Attach listeners inside drawer
        attachCartItemListeners();
    };

    const attachCartItemListeners = () => {
        // Quantity Plus
        document.querySelectorAll('.qty-plus').forEach(btn => {
            btn.addEventListener('mouseenter', playHoverSfx);
            btn.addEventListener('click', (e) => {
                playClickSfx();
                const index = parseInt(btn.dataset.index);
                cart[index].quantity += 1;
                logToHud(`QTY INCREMENTED FOR: [${cart[index].title.toUpperCase()}]`);
                saveCart();
            });
        });

        // Quantity Minus
        document.querySelectorAll('.qty-minus').forEach(btn => {
            btn.addEventListener('mouseenter', playHoverSfx);
            btn.addEventListener('click', (e) => {
                const index = parseInt(btn.dataset.index);
                if (cart[index].quantity > 1) {
                    playClickSfx();
                    cart[index].quantity -= 1;
                    logToHud(`QTY DECREMENTED FOR: [${cart[index].title.toUpperCase()}]`);
                    saveCart();
                } else {
                    playClickSfx();
                }
            });
        });

        // Remove Item
        document.querySelectorAll('.cart-item-remove').forEach(btn => {
            btn.addEventListener('mouseenter', playHoverSfx);
            btn.addEventListener('click', (e) => {
                playClickSfx();
                const index = parseInt(btn.dataset.index);
                const title = cart[index].title;
                logToHud(`DECOMPILING CARGO MODULE: [${title.toUpperCase()}] DISCARDED.`);
                cart.splice(index, 1);
                saveCart();
            });
        });

        // Version Selection
        document.querySelectorAll('.cart-item-version-select').forEach(select => {
            select.addEventListener('mouseenter', playHoverSfx);
            select.addEventListener('change', (e) => {
                playConfirmSfx();
                const index = parseInt(select.dataset.index);
                const oldVer = cart[index].version;
                const newVer = select.value;
                cart[index].version = newVer;
                logToHud(`UPDATED VERSION: [${cart[index].title.toUpperCase()}] FROM [${oldVer.toUpperCase()}] TO [${newVer.toUpperCase()}]`);
                saveCart();
            });
        });
    };

    // -------------------------------------------------------------
    // Checkout Action Trigger
    // -------------------------------------------------------------
    if (checkoutBtn) {
        checkoutBtn.addEventListener('mouseenter', playHoverSfx);
        checkoutBtn.addEventListener('click', () => {
            playConfirmSfx();
            const totalVal = totalText ? totalText.textContent : '$0.00';
            logToHud(`ORDER PROTOCOL COMPILED! TRANSMITTING TO CENTRAL HOST DATABANK...`);
            logToHud(`TRANSACTION COMPLETED SUCCESSFULLY. VAL: [${totalVal}]`);

            // Dispatch system notification
            window.dispatchEvent(new CustomEvent('gamecore-notification-add', {
                detail: {
                    title: 'Transaction completed',
                    message: `Order compiled successfully. Total checkout value: ${totalVal}`,
                    type: 'success'
                }
            }));

            // Play checkout flash effect
            checkoutBtn.innerHTML = 'COMPILE COMPLETE';
            checkoutBtn.style.color = 'var(--neon-cyan)';
            checkoutBtn.style.borderColor = 'var(--neon-cyan)';

            setTimeout(() => {
                // Clear cart state
                cart = [];
                saveCart();
                closeCartDrawer();
                checkoutBtn.innerHTML = 'COMPILE ORDER & CHECKOUT';
                checkoutBtn.style.color = '';
                checkoutBtn.style.borderColor = '';
            }, 2500);
        });
    }

    // Initial render call on page load
    renderCart();
});
