@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/customer_view/settings.css') }}">
@endpush

@section('content')
<div class="system-config-container hud-panel">
    <!-- Corner Tech Deco -->
    <div class="tech-corner top-left"></div>
    <div class="tech-corner top-right"></div>
    <div class="tech-corner bottom-left"></div>
    <div class="tech-corner bottom-right"></div>

    <div class="config-header">
        <h2 class="config-title text-glow">SYSTEM CONFIGURATIONS</h2>
        <div class="tech-line-double"></div>
    </div>

    <div class="config-grid">
        <!-- Visuals Column -->
        <div class="config-column">
            <h3 class="column-subtitle">VISUALS</h3>
            
            <!-- CRT Scanlines Control -->
            <div class="control-row clickable js-control-toggle" data-target="crt" data-sound="click">
                <span class="control-label">CRT SCANLINES</span>
                <div class="toggle-indicator-box">
                    <div class="toggle-cell filled active" id="crt-cell-1"></div>
                    <div class="toggle-cell filled active" id="crt-cell-2"></div>
                    <div class="toggle-cell" id="crt-cell-3"></div>
                </div>
            </div>

            <!-- Neon Glow Intensity Control -->
            <div class="control-row clickable js-control-cycle" data-target="glow" data-sound="click">
                <span class="control-label">NEON GLOW INTENSITY</span>
                <div class="bar-indicator-box" id="glow-bar-container">
                    <div class="bar-segment filled" data-val="1"></div>
                    <div class="bar-segment filled" data-val="2"></div>
                    <div class="bar-segment filled" data-val="3"></div>
                    <div class="bar-segment" data-val="4"></div>
                </div>
            </div>
        </div>

        <!-- Audio Column -->
        <div class="config-column">
            <h3 class="column-subtitle">AUDIO</h3>
            
            <!-- Master Volume Control -->
            <div class="control-row clickable js-control-volume" data-sound="click">
                <span class="control-label">MASTER VOLUME</span>
                <span class="volume-value text-glow" id="volume-val-display">85%</span>
            </div>

            <!-- Interface SFX Control -->
            <div class="control-row clickable js-control-toggle" data-target="sfx" data-sound="click">
                <span class="control-label">INTERFACE SFX</span>
                <div class="toggle-indicator-box">
                    <div class="toggle-cell filled active" id="sfx-cell-1"></div>
                    <div class="toggle-cell filled active" id="sfx-cell-2"></div>
                    <div class="toggle-cell" id="sfx-cell-3"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Apply Changes Action -->
    <div class="config-actions">
        <button type="button" class="apply-btn text-glow js-apply-btn" data-sound="confirm">
            <span class="btn-scanlines"></span>
            APPLY CHANGES
        </button>
    </div>

    <!-- Console Logging Feedback HUD -->
    <div class="terminal-log-overlay" id="terminal-logger">
        <span class="log-line">> INITIALIZING SYSTEM CONTROL MODULE...</span>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/customer_view/settings.js') }}" defer></script>
@endpush
