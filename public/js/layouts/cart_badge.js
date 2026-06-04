document.addEventListener('DOMContentLoaded', () => {
    const updateBadge = (customCart) => {
        const badge = document.getElementById('cart-badge-counter');
        if (badge) {
            try {
                const cart = customCart || JSON.parse(localStorage.getItem('gamecore_cart') || '[]');
                let totalQty = 0;
                cart.forEach(item => {
                    totalQty += item.quantity;
                });
                if (totalQty > 0) {
                    badge.textContent = totalQty;
                    badge.style.display = 'flex';
                } else {
                    badge.style.display = 'none';
                }
            } catch (e) {
                console.error("Failed to parse cart inside badge manager", e);
            }
        }
    };

    // Initial load update
    updateBadge();

    // Listen to custom update event
    window.addEventListener('gamecore-cart-updated', (e) => {
        updateBadge(e.detail);
    });
});
