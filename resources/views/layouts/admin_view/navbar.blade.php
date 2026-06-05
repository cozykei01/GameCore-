<header class="admin-navbar hud-panel">
    <!-- Tech Corners -->
    <div class="tech-corner top-left"></div>
    <div class="tech-corner top-right"></div>
    <div class="tech-corner bottom-left"></div>
    <div class="tech-corner bottom-right"></div>

    <!-- Left section: System Path Breadcrumbs -->
    <div class="navbar-path">
        <span class="path-root text-dim">SYSTEM</span>
        <span class="path-divider">/</span>
        <span class="path-current text-glow" id="admin-path-current">
            @if(Request::is('admin/analytics'))
                ANALYTICS
            @elseif(Request::is('admin/players'))
                PLAYERS
            @elseif(Request::is('admin/staff') || Request::is('admin/staff/*'))
                STAFF
            @else
                DASHBOARD
            @endif
        </span>
    </div>

    <!-- Right section: Host profile and System Status -->
    <div class="navbar-controls">
        <!-- Operative Profile Info -->
        <div class="navbar-user">
            <div class="user-icon">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="var(--text-dim)">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                </svg>
            </div>
            <div class="user-text">
                <span class="user-label text-dim">OPERATIVE</span>
                <span class="user-name text-glow">HOST</span>
            </div>
        </div>

        <div class="vertical-divider"></div>

        <!-- System State Badge -->
        <div class="system-status-badge">
            <span class="status-dot"></span>
            <span class="status-badge-text">ACTIVE</span>
        </div>
    </div>
</header>
