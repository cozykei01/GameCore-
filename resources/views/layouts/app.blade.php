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
        @include('layouts.navbar')
        
        <!-- Main Content Slot -->
        <main class="hud-main-content">
            @yield('content')
        </main>
    </div>

    <!-- Background Cyber Grid Effect -->
    <div class="cyber-grid"></div>
    @stack('scripts')
</body>
</html>
