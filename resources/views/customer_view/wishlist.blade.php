@extends('layouts.customer_view.app')

@section('content')
<div class="storefront-container" style="padding-top: 10px;">
    <!-- Title / Header Row -->
    <div class="wishlist-header-section" style="margin-bottom: 30px;">
        <div class="wishlist-title-row" style="display: flex; align-items: center; gap: 15px; margin-bottom: 8px;">
            <div class="wishlist-title-indicator" style="width: 6px; height: 32px; background-color: var(--neon-cyan); box-shadow: 0 0 12px var(--neon-cyan);"></div>
            <h1 class="wishlist-page-title" style="font-size: 2rem; font-weight: bold; color: var(--neon-cyan); letter-spacing: 2px; margin: 0; font-family: 'Share Tech Mono', monospace; text-shadow: 0 0 10px rgba(0, 255, 213, 0.3);">DATABASE // WISHLIST</h1>
        </div>
        <p class="wishlist-page-subtitle" style="font-size: 1rem; color: var(--text-dim); letter-spacing: 1px; margin: 0 0 0 21px; font-family: 'Share Tech Mono', monospace;">Your saved database records will appear here.</p>
    </div>

    <!-- Main Container -->
    <div class="hud-panel" style="padding: 40px; text-align: center; position: relative;">
        <div class="tech-corner top-left"></div>
        <div class="tech-corner bottom-right"></div>
        
        <div style="margin-bottom: 20px;">
            <svg viewBox="0 0 24 24" width="64" height="64" fill="none" stroke="var(--neon-cyan)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="filter: drop-shadow(0 0 10px rgba(0, 255, 213, 0.5));">
                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
            </svg>
        </div>
        <h3 class="text-glow" style="font-size: 1.5rem; letter-spacing: 2px; color: var(--neon-cyan); margin-bottom: 15px; font-family: 'Share Tech Mono', monospace;">WISHLIST PROTOCOL OFFLINE</h3>
        <p style="color: var(--text-dim); max-width: 500px; margin: 0 auto 30px auto; line-height: 1.6; font-size: 1rem; font-family: 'Share Tech Mono', monospace;">
            The Wishlist Database Module is currently under construction. Future updates will compile and link saved titles to this node.
        </p>
        <div style="display: flex; justify-content: center; gap: 20px;">
            <a href="{{ url('/categories') }}" class="apply-btn text-glow" style="text-decoration: none; padding: 12px 30px; font-size: 1rem; background-color: var(--neon-cyan); border: 1px solid var(--neon-cyan); color: var(--bg-dark); font-family: 'Share Tech Mono', monospace; font-weight: bold; letter-spacing: 2px; box-shadow: 0 0 15px rgba(0, 255, 213, 0.35);">
                EXPLORE CATALOG
            </a>
        </div>
    </div>
</div>
@endsection
