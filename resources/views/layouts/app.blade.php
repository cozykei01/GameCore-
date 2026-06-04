<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GAMECORE - SYS_CONFIG</title>
    
    <!-- Google Fonts for Retro Sci-Fi Monospace Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&display=swap" rel="stylesheet">
    
    <!-- Scripts & Styles -->
    <link rel="stylesheet" href="{{ asset('css/layouts/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layouts/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layouts/cart_drawer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layouts/cart_badge.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layouts/notification_drawer.css') }}">
    
    <script src="{{ asset('js/layouts/app.js') }}" defer></script>
    <script src="{{ asset('js/layouts/navbar.js') }}" defer></script>
    <script src="{{ asset('js/layouts/cart_drawer.js') }}" defer></script>
    <script src="{{ asset('js/layouts/cart_badge.js') }}" defer></script>
    <script src="{{ asset('js/layouts/notification_drawer.js') }}" defer></script>
    @stack('styles')
</head>
<body class="crt-screen">
    <!-- Scanline & Noise Overlays -->
    <div class="crt-overlay"></div>
    <div class="crt-flicker"></div>
    
    <div class="hud-main-wrapper">
        <!-- Navbar Layout Component -->
        @if(!Request::is('auth'))
            @include('layouts.navbar')
        @endif
        
        <!-- Main Content Slot -->
        <main class="hud-main-content">
            @yield('content')
        </main>
    </div>

    <!-- Global Cart Drawer Component -->
    @if(!Request::is('auth'))
        @include('layouts.cart_drawer')
        @include('layouts.notification_drawer')
    @endif

    <!-- Background Cyber Grid Effect -->
    <div class="cyber-grid"></div>

    <!-- Unauthorized Warning Modal Dialog -->
    @if(!Request::is('auth'))
    <div id="unauthorized-warning-modal" class="warning-modal-overlay">
        <div class="warning-modal-box hud-panel">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner top-right"></div>
            <div class="tech-corner bottom-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <div class="warning-header">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="var(--neon-red)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="warning-alert-icon">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0zM12 9v4M12 17h.01"/>
                </svg>
                <span class="warning-title text-glow-red">SECURITY ALERT</span>
            </div>
            
            <div class="warning-body">
                <p class="warning-desc">UNAUTHORIZED PLAYER DETECTED</p>
                <p class="warning-subtext">Access restricted. Please log in or establish a new profile to access central gaming modules.</p>
            </div>
            
            <div class="warning-footer">
                <a href="{{ url('/auth') }}" class="warning-btn primary-btn clickable">CONNECT PROTOCOL</a>
                <button class="warning-btn secondary-btn clickable" id="warning-dismiss-btn">BYPASS GUEST ACCESS</button>
            </div>
        </div>
    </div>
    @endif

    <!-- Welcome Modal Dialog -->
    @if(!Request::is('auth'))
    <div id="welcome-modal" class="warning-modal-overlay" style="background-color: rgba(2, 11, 10, 0.9);">
        <div class="warning-modal-box hud-panel" style="border-color: var(--neon-cyan) !important; box-shadow: 0 0 25px rgba(0, 255, 213, 0.25), inset 0 0 15px rgba(0, 255, 213, 0.15) !important;">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner top-right"></div>
            <div class="tech-corner bottom-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <div class="warning-header">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="var(--neon-cyan)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="filter: drop-shadow(0 0 4px var(--neon-cyan));">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                <span class="warning-title text-glow" style="color: var(--neon-cyan) !important;">LINK ESTABLISHED</span>
            </div>
            
            <div class="warning-body">
                <p class="warning-desc" id="welcome-modal-message">WELCOME PLAYER</p>
                <p class="warning-subtext">Operative authentication protocol compiled successfully. Network data synchronization ready.</p>
            </div>
            
            <div class="warning-footer">
                <button class="warning-btn clickable" id="welcome-modal-btn" style="background-color: var(--neon-cyan); border-color: var(--neon-cyan); color: var(--bg-dark); width: 100%; box-shadow: 0 0 10px rgba(0, 255, 213, 0.3);">
                    INITIALIZE SYSTEM
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- Wishlist Confirmation Modal Dialog -->
    @if(!Request::is('auth'))
    <div id="wishlist-confirm-modal" class="warning-modal-overlay" style="display: none; background-color: rgba(2, 11, 10, 0.95); position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; justify-content: center; align-items: center; z-index: 9999;">
        <div class="warning-modal-box hud-panel" style="max-width: 450px; width: 90%; padding: 30px; background: var(--bg-dark); position: relative;">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner top-right"></div>
            <div class="tech-corner bottom-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <div class="warning-header" style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="var(--neon-cyan)" stroke-width="2.5" style="filter: drop-shadow(0 0 4px var(--neon-cyan));">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
                <span class="warning-title text-glow" style="color: var(--neon-cyan) !important; font-size: 1.2rem; font-weight: bold; letter-spacing: 1.5px; font-family: 'Share Tech Mono', monospace; text-transform: uppercase;">WISHLIST PROTOCOL</span>
            </div>
            
            <div class="warning-body" style="margin-bottom: 25px;">
                <p class="warning-desc" id="wishlist-confirm-desc" style="font-size: 1.1rem; color: var(--text-color); font-weight: bold; margin-bottom: 10px; font-family: 'Share Tech Mono', monospace; text-transform: uppercase;">ADD TO WISHLIST?</p>
                <p class="warning-subtext" id="wishlist-confirm-subtext" style="font-size: 0.9rem; color: var(--text-dim); line-height: 1.5; font-family: 'Share Tech Mono', monospace;">Do you want to add this title to your local database records?</p>
            </div>
            
            <div class="warning-footer" style="display: flex; gap: 15px;">
                <button class="warning-btn clickable" id="wishlist-confirm-accept" style="background-color: var(--neon-cyan); border-color: var(--neon-cyan); color: var(--bg-dark); flex: 1; box-shadow: 0 0 10px rgba(0, 255, 213, 0.3); font-family: 'Share Tech Mono', monospace; font-weight: bold; padding: 10px; cursor: pointer; border: 1px solid var(--neon-cyan); outline: none;">
                    CONFIRM LINK
                </button>
                <button class="warning-btn clickable" id="wishlist-confirm-cancel" style="background-color: transparent; border-color: var(--border-color); color: var(--text-dim); flex: 1; font-family: 'Share Tech Mono', monospace; font-weight: bold; padding: 10px; cursor: pointer; border: 1px solid var(--border-color); outline: none;">
                    ABORT
                </button>
            </div>
        </div>
    </div>
    @endif

    @stack('scripts')
</body>
</html>
