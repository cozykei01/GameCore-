<aside class="sidebar-hud">
    <!-- Corner Tech Deco -->
    <div class="tech-corner top-left"></div>
    <div class="tech-corner top-right"></div>
    <div class="tech-corner bottom-left"></div>
    <div class="tech-corner bottom-right"></div>

    <!-- Sidebar Header -->
    <div class="sidebar-header">
        <div class="logo-wrapper">
            <svg class="reticle-icon" viewBox="0 0 100 100" width="44" height="44">
                <circle cx="50" cy="50" r="36" stroke="var(--neon-cyan)" stroke-width="2" fill="none" stroke-dasharray="8 6" />
                <circle cx="50" cy="50" r="18" stroke="var(--neon-cyan)" stroke-width="1.5" fill="none" stroke-dasharray="3 3" />
                <circle cx="50" cy="50" r="4" fill="var(--neon-cyan)" />
                <line x1="50" y1="2" x2="50" y2="20" stroke="var(--neon-cyan)" stroke-width="2.5" />
                <line x1="50" y1="80" x2="50" y2="98" stroke="var(--neon-cyan)" stroke-width="2.5" />
                <line x1="2" y1="50" x2="20" y2="50" stroke="var(--neon-cyan)" stroke-width="2.5" />
                <line x1="80" y1="50" x2="98" y2="50" stroke="var(--neon-cyan)" stroke-width="2.5" />
                <!-- Angled corner tick details -->
                <path d="M 28 28 L 22 22" stroke="var(--neon-cyan)" stroke-width="2" />
                <path d="M 72 28 L 78 22" stroke="var(--neon-cyan)" stroke-width="2" />
                <path d="M 28 72 L 22 78" stroke="var(--neon-cyan)" stroke-width="2" />
                <path d="M 72 72 L 78 78" stroke="var(--neon-cyan)" stroke-width="2" />
            </svg>
            <div class="logo-text">
                <h1 class="logo-title">GAMECORE</h1>
            </div>
    </div>

    <!-- Tech Divider -->
    <div class="tech-divider">
        <div class="divider-line"></div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="sidebar-nav">
        <div class="menu-section-title">MAIN MENU</div>
        <ul class="menu-list">
            <li class="menu-item {{ Request::is('/') ? 'active' : '' }}">
                <a href="{{ url('/') }}" class="nav-link" data-sound="hover">
                    <span class="bullet-square {{ Request::is('/') ? 'filled' : '' }}"></span>
                    <span class="link-text">HOME</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#market" class="nav-link" data-sound="hover">
                    <span class="bullet-square"></span>
                    <span class="link-text">MARKET</span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('settings') ? 'active' : '' }}">
                <a href="{{ url('/settings') }}" class="nav-link" data-sound="hover">
                    <span class="bullet-square {{ Request::is('settings') ? 'filled' : '' }}"></span>
                    <span class="link-text">SETTINGS</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <div class="footer-grid">
            <span class="footer-label">TIMELINE</span>
            <span class="footer-status text-glow-green" id="hud-clock">00:00:00</span>
        </div>
    </div>
</aside>
