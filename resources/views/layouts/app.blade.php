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
    
    <script src="{{ asset('js/layouts/app.js') }}" defer></script>
    <script src="{{ asset('js/layouts/navbar.js') }}" defer></script>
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

    @stack('scripts')
</body>
</html>
