<div id="noti-drawer-overlay" class="noti-drawer-overlay"></div>
<div id="noti-drawer" class="noti-drawer hud-panel">
    <!-- Corner Tech Decos -->
    <div class="tech-corner top-left"></div>
    <div class="tech-corner bottom-right"></div>
    
    <!-- Drawer Header -->
    <div class="noti-drawer-header">
        <h3 class="noti-drawer-title text-glow">SYSTEM NOTIFICATIONS</h3>
        <button type="button" id="noti-drawer-close" class="noti-close-btn" aria-label="Close Notifications">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>
    
    <!-- Cyber Decors line -->
    <div class="tech-line-double" style="margin-bottom: 20px; height: 3px; background: repeating-linear-gradient(90deg, var(--neon-cyan) 0px, var(--neon-cyan) 10px, transparent 10px, transparent 15px);"></div>
    
    <!-- Scrollable Items Area -->
    <div class="noti-items-container" id="noti-items-list">
        <!-- Empty State (Fallback HTML) -->
        <div class="noti-empty-state">
            <svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="rgba(0, 255, 213, 0.2)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="empty-noti-icon">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
            </svg>
            <p class="empty-text">NO INCOMING SIGNALS DETECTED // SECURE</p>
        </div>
    </div>
    
    <!-- Notification Actions Block -->
    <div class="noti-summary-block">
        <div class="tech-line-dashed" style="border-top: 1px dashed var(--border-color); margin-bottom: 15px;"></div>
        
        <div class="noti-drawer-actions">
            <button type="button" id="noti-clear-btn" class="noti-clear-btn text-glow" disabled>
                <span class="btn-scanlines"></span>
                MARK ALL AS READ
            </button>
        </div>
    </div>
</div>
