@extends('layouts.customer_view.app')

@section('content')
<div class="storefront-container" style="padding-top: 10px;">
    <!-- Title / Header Row -->
    <div class="library-header-section" style="margin-bottom: 30px;">
        <div class="library-title-row" style="display: flex; align-items: center; gap: 15px; margin-bottom: 8px;">
            <div class="library-title-indicator" style="width: 6px; height: 32px; background-color: var(--neon-cyan); box-shadow: 0 0 12px var(--neon-cyan);"></div>
            <h1 class="library-page-title" style="font-size: 2rem; font-weight: bold; color: var(--neon-cyan); letter-spacing: 2px; margin: 0; font-family: 'Share Tech Mono', monospace; text-shadow: 0 0 10px rgba(0, 255, 213, 0.3);">DATABASE // MY LIBRARY</h1>
        </div>
        <p class="library-page-subtitle" style="font-size: 1rem; color: var(--text-dim); letter-spacing: 1px; margin: 0 0 0 21px; font-family: 'Share Tech Mono', monospace;">Your acquired software licenses and activation keys.</p>
    </div>

    <!-- Main Container -->
    <div class="hud-panel" style="padding: 40px; text-align: center; position: relative;">
        <div class="tech-corner top-left"></div>
        <div class="tech-corner bottom-right"></div>
        
        <div style="margin-bottom: 20px;">
            <svg viewBox="0 0 24 24" width="64" height="64" fill="none" stroke="var(--neon-cyan)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="filter: drop-shadow(0 0 10px rgba(0, 255, 213, 0.5));">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
            </svg>
        </div>
        <h3 class="text-glow" style="font-size: 1.5rem; letter-spacing: 2px; color: var(--neon-cyan); margin-bottom: 15px; font-family: 'Share Tech Mono', monospace;">LIBRARY ARCHIVE EMPTY</h3>
        <p style="color: var(--text-dim); max-width: 500px; margin: 0 auto 30px auto; line-height: 1.6; font-size: 1rem; font-family: 'Share Tech Mono', monospace;">
            You have not compiled any game database licenses on this network node. Access storefront modules to purchase activation keys.
        </p>
        <div style="display: flex; justify-content: center; gap: 20px;">
            <a href="{{ url('/categories') }}" class="apply-btn text-glow" style="text-decoration: none; padding: 12px 30px; font-size: 1rem; background-color: var(--neon-cyan); border: 1px solid var(--neon-cyan); color: var(--bg-dark); font-family: 'Share Tech Mono', monospace; font-weight: bold; letter-spacing: 2px; box-shadow: 0 0 15px rgba(0, 255, 213, 0.35);">
                GET GAME LICENSES
            </a>
        </div>
    </div>
</div>
@endsection
