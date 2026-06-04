<div id="cart-drawer-overlay" class="cart-drawer-overlay"></div>
<div id="cart-drawer" class="cart-drawer hud-panel">
    <!-- Corner Tech Decos -->
    <div class="tech-corner top-left"></div>
    <div class="tech-corner bottom-right"></div>
    
    <!-- Drawer Header -->
    <div class="cart-drawer-header">
        <h3 class="cart-drawer-title text-glow">INVENTORY CART</h3>
        <button type="button" id="cart-drawer-close" class="cart-close-btn" aria-label="Close Cart">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>
    
    <!-- Cyber Decors line -->
    <div class="tech-line-double" style="margin-bottom: 20px; height: 3px; background: repeating-linear-gradient(90deg, var(--neon-cyan) 0px, var(--neon-cyan) 10px, transparent 10px, transparent 15px);"></div>
    
    <!-- Scrollable Items Area -->
    <div class="cart-items-container" id="cart-items-list">
        <!-- Empty State (Fallback HTML) -->
        <div class="cart-empty-state">
            <svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="rgba(0, 255, 213, 0.2)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="empty-cart-icon">
                <circle cx="9" cy="21" r="1"></circle>
                <circle cx="20" cy="21" r="1"></circle>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
            </svg>
            <p class="empty-text">NO ITEMS LOADED IN THE SHOPPING CART</p>
        </div>
    </div>
    
    <!-- Cart Summary Block -->
    <div class="cart-summary-block">
        <div class="tech-line-dashed" style="border-top: 1px dashed var(--border-color); margin-bottom: 15px;"></div>
        
        <div class="summary-row">
            <span class="label-dim">SUBTOTAL</span>
            <span class="value-bright" id="cart-subtotal">$0.00</span>
        </div>
        
        <div class="summary-row">
            <span class="label-dim">TRANSACTION FEE (5%)</span>
            <span class="value-bright" id="cart-tax">$0.00</span>
        </div>
        
        <div class="summary-row total-row" style="margin-top: 10px; padding-top: 10px; border-top: 1px solid rgba(0, 255, 213, 0.15);">
            <span class="label-dim text-glow" style="font-size: 1rem;">TOTAL COMPILATION</span>
            <span class="value-bright text-glow-green" id="cart-total" style="font-size: 1.3rem;">$0.00</span>
        </div>
        
        <div class="cart-drawer-actions" style="margin-top: 20px;">
            <button type="button" id="cart-checkout-btn" class="checkout-btn text-glow" disabled>
                <span class="btn-scanlines"></span>
                COMPILE ORDER & CHECKOUT
            </button>
        </div>
    </div>
</div>
