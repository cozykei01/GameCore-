<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GAMECORE - ADMIN COMMAND CENTER</title>
    
    <!-- Google Fonts for Retro Sci-Fi Monospace Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&display=swap" rel="stylesheet">
    
    <!-- Scripts & Styles -->
    <link rel="stylesheet" href="{{ asset('css/layouts/customer_view/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layouts/admin_view/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layouts/admin_view/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layouts/admin_view/navbar.css') }}">
    
    <script src="{{ asset('js/layouts/customer_view/app.js') }}" defer></script>
    <script src="{{ asset('js/layouts/admin_view/app.js') }}" defer></script>
    <script src="{{ asset('js/layouts/admin_view/sidebar.js') }}" defer></script>
    @stack('styles')
</head>
<body class="crt-screen">
    <!-- Scanline & Noise Overlays -->
    <div class="crt-overlay"></div>
    <div class="crt-flicker"></div>
    
    <div class="admin-hud-wrapper">
        <!-- Sidebar layout on the left -->
        @include('layouts.admin_view.sidebar')
        
        <!-- Right side container for Navbar & Main Content -->
        <div class="admin-main-container">
            @include('layouts.admin_view.navbar')
            
            <main class="admin-content-slot">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Background Cyber Grid Effect -->
    <div class="cyber-grid"></div>

    @stack('scripts')
</body>
</html>
