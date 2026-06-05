<aside class="admin-sidebar hud-panel">
    <!-- Corner Tech Deco -->
    <div class="tech-corner top-left"></div>
    <div class="tech-corner top-right"></div>
    <div class="tech-corner bottom-left"></div>
    <div class="tech-corner bottom-right"></div>

    <!-- Sidebar Header -->
    <div class="sidebar-header">
        <div class="brand-row">
            <div class="brand-logo">
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="var(--neon-cyan)" stroke-width="2" style="filter: drop-shadow(0 0 5px var(--neon-cyan));">
                    <circle cx="12" cy="12" r="3"></circle>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                </svg>
            </div>
            <div class="brand-text">
                <span class="brand-title text-glow">GAMECORE</span>
            </div>
        </div>

    </div>

    <div class="tech-line-double"></div>

    <!-- Sidebar Menu -->
    <div class="sidebar-menu">
        <span class="menu-label text-dim">MAIN MENU</span>
        <nav class="sidebar-nav">
            <ul class="nav-list">
                <li class="menu-item {{ Request::is('admin') ? 'active' : '' }}">
                    <a href="{{ url('/admin') }}" class="menu-link js-admin-nav-link" data-sound="hover">
                        <span class="bullet-square {{ Request::is('admin') ? 'filled' : '' }}"></span>
                        <span class="link-text">DASHBOARD</span>
                    </a>
                </li>
                <li class="menu-item {{ Request::is('admin/banners') ? 'active' : '' }}">
                    <a href="{{ url('/admin/banners') }}" class="menu-link js-admin-nav-link" data-sound="hover">
                        <span class="bullet-square {{ Request::is('admin/banners') ? 'filled' : '' }}"></span>
                        <span class="link-text">BANNERS</span>
                    </a>
                </li>
                <li class="menu-item {{ Request::is('admin/analytics') ? 'active' : '' }}">
                    <a href="{{ url('/admin/analytics') }}" class="menu-link js-admin-nav-link" data-sound="hover">
                        <span class="bullet-square {{ Request::is('admin/analytics') ? 'filled' : '' }}"></span>
                        <span class="link-text">ANALYTICS</span>
                    </a>
                </li>
                <li class="menu-item {{ Request::is('admin/players') ? 'active' : '' }}">
                    <a href="{{ url('/admin/players') }}" class="menu-link js-admin-nav-link" data-sound="hover">
                        <span class="bullet-square {{ Request::is('admin/players') ? 'filled' : '' }}"></span>
                        <span class="link-text">PLAYERS</span>
                    </a>
                </li>
                <li class="menu-item {{ (Request::is('admin/staff') || Request::is('admin/staff/*')) ? 'active' : '' }}">
                    <a href="{{ url('/admin/staff') }}" class="menu-link js-admin-nav-link" data-sound="hover">
                        <span class="bullet-square {{ (Request::is('admin/staff') || Request::is('admin/staff/*')) ? 'filled' : '' }}"></span>
                        <span class="link-text">STAFF</span>
                    </a>
                </li>

            </ul>
        </nav>
    </div>

</aside>
