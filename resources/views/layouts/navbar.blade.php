<header class="navbar-hud">
    <!-- Left Section: Tech Branding/Logo -->
    <div class="navbar-left">
        <svg class="reticle-icon" viewBox="0 0 100 100" width="34" height="34">
            <circle cx="50" cy="50" r="36" stroke="var(--neon-cyan)" stroke-width="2" fill="none" stroke-dasharray="8 6" />
            <circle cx="50" cy="50" r="18" stroke="var(--neon-cyan)" stroke-width="1.5" fill="none" stroke-dasharray="3 3" />
            <circle cx="50" cy="50" r="4" fill="var(--neon-cyan)" />
            <line x1="50" y1="2" x2="50" y2="18" stroke="var(--neon-cyan)" stroke-width="2.5" />
            <line x1="50" y1="82" x2="50" y2="98" stroke="var(--neon-cyan)" stroke-width="2.5" />
            <line x1="2" y1="50" x2="18" y2="50" stroke="var(--neon-cyan)" stroke-width="2.5" />
            <line x1="82" y1="50" x2="98" y2="50" stroke="var(--neon-cyan)" stroke-width="2.5" />
        </svg>
        <div class="logo-text">
            <h1 class="logo-title text-glow">GAMECORE</h1>
        </div>
    </div>

    <!-- Center Section: Horizontal Nav Links (Without Settings Link) -->
    <nav class="navbar-nav">
        <ul class="nav-tabs">
            <li class="tab-item {{ Request::is('/') ? 'active' : '' }}">
                <a href="{{ url('/') }}" class="tab-link" data-sound="hover">
                    <span class="tab-bullet {{ Request::is('/') ? 'filled' : '' }}"></span>
                    <span class="link-text">HOME</span>
                </a>
            </li>
            <li class="tab-item {{ Request::is('categories') ? 'active' : '' }}">
                <a href="{{ url('/categories') }}" class="tab-link" data-sound="hover">
                    <span class="tab-bullet {{ Request::is('categories') ? 'filled' : '' }}"></span>
                    <span class="link-text">CATEGORIES</span>
                </a>
            </li>
            <li class="tab-item {{ Request::is('wishlist') ? 'active' : '' }}">
                <a href="{{ url('/wishlist') }}" class="tab-link" data-sound="hover">
                    <span class="tab-bullet {{ Request::is('wishlist') ? 'filled' : '' }}"></span>
                    <span class="link-text">WISHLIST</span>
                </a>
            </li>
            <li class="tab-item {{ Request::is('support') ? 'active' : '' }}">
                <a href="{{ url('/support') }}" class="tab-link" data-sound="hover">
                    <span class="tab-bullet {{ Request::is('support') ? 'filled' : '' }}"></span>
                    <span class="link-text">SUPPORT</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Right Section: User & Realtime Clock -->
    <div class="navbar-right">
        <!-- Cart Block -->
        <div class="cart-block hud-panel clickable" id="cart-trigger" data-sound="click" style="position: relative;">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="var(--neon-cyan)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="cart-icon-nav">
                <circle cx="9" cy="21" r="1"></circle>
                <circle cx="20" cy="21" r="1"></circle>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
            </svg>
            <span class="cart-badge-counter" id="cart-badge-counter">0</span>
        </div>

        <!-- Notification Block -->
        <div class="noti-block hud-panel clickable" id="noti-trigger" data-sound="click" style="position: relative;">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="var(--neon-cyan)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="noti-icon-nav">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
            </svg>
            <span class="noti-badge-counter" id="noti-badge-counter">0</span>
        </div>

        <!-- Search Block -->
        <div class="search-block hud-panel clickable" id="search-trigger" data-sound="click">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="var(--neon-cyan)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="search-icon">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
        </div>

        <!-- Ticking Timeline Clock Block -->
        <div class="clock-block hud-panel">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            <span class="label-dim">TIMELINE</span>
            <span class="value-bright text-glow-green" id="hud-clock">00:00:00</span>
        </div>

        <!-- Profile Dropdown Wrapper -->
        <div class="profile-dropdown-wrapper">
            <!-- Operative Profile Block (Trigger) -->
            <div class="operative-block hud-panel clickable" id="profile-trigger" data-sound="click">
                <div class="tech-corner top-left"></div>
                <div class="tech-corner bottom-right"></div>
                <div class="avatar-box">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="var(--neon-cyan)">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                    </svg>
                </div>
                <div class="operative-text">
                    <span class="label-dim">OPERATIVE</span>
                    <span class="value-bright text-glow">HOST</span>
                </div>
            </div>
            
            <!-- Dropdown Menu Box -->
            <div class="profile-dropdown hud-panel" id="profile-dropdown">
                <div class="tech-corner top-left"></div>
                <div class="tech-corner bottom-right"></div>
                
                <ul class="dropdown-list">
                    <li class="dropdown-item {{ Request::is('account') ? 'active' : '' }}">
                        <a href="{{ url('/account') }}" class="dropdown-link" data-sound="hover">
                            <span class="tab-bullet {{ Request::is('account') ? 'filled' : '' }}"></span>
                            ACCOUNT
                        </a>
                    </li>
                    <li class="dropdown-item {{ Request::is('library') ? 'active' : '' }}">
                        <a href="{{ url('/library') }}" class="dropdown-link" data-sound="hover">
                            <span class="tab-bullet {{ Request::is('library') ? 'filled' : '' }}"></span>
                            MY LIBRARY
                        </a>
                    </li>
                    <li class="dropdown-item {{ Request::is('settings') ? 'active' : '' }}">
                        <a href="{{ url('/settings') }}" class="dropdown-link" data-sound="hover">
                            <span class="tab-bullet {{ Request::is('settings') ? 'filled' : '' }}"></span>
                            SETTINGS
                        </a>
                    </li>
                    <li class="dropdown-item">
                        <a href="{{ url('/auth') }}" class="dropdown-link" data-sound="hover">
                            <span class="tab-bullet"></span>
                            DISCONNECT
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>
