@extends('layouts.admin_view.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin_view/dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin_view/banners.css') }}">
@endpush

@section('content')
<div class="dashboard-container">
    <!-- Header Title -->
    <div class="dashboard-title-row">
        <div class="title-indicator"></div>
        <div>
            <h2 class="dashboard-title text-glow">CAMPAIGN_BANNERS // SLIDER_CONTROL</h2>
            <div class="dashboard-subtitle text-dim" style="font-size: 0.85rem; margin-top: 4px; letter-spacing: 1px;">Manage store homepage sliders, deployment sequences, and automated expiration.</div>
        </div>
    </div>

    <!-- Main Grid Layout (Left: Form, Right: Slider list) -->
    <div class="banners-grid">
        
        <!-- Left Panel: Deploy New Banner -->
        <div class="details-panel hud-panel deploy-form-panel">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <div class="panel-header" style="margin-bottom: 20px; border-bottom: 1px dashed var(--border-color); padding-bottom: 10px;">
                <span class="panel-title" id="form-panel-title">DEPLOY NEW BANNER</span>
            </div>
            
            <form id="banner-form" style="display: flex; flex-direction: column; gap: 18px;">
                <input type="hidden" id="edit-banner-id">
                
                <!-- Custom File Upload / Drag & Drop Area -->
                <div class="upload-zone" id="upload-zone">
                    <div class="tech-corner top-left"></div>
                    <div class="tech-corner bottom-right"></div>
                    <input type="file" id="banner-image-file" accept="image/*" style="display: none;">
                    
                    <div class="upload-zone-content">
                        <!-- Preview Image overlay -->
                        <img id="banner-image-preview" src="" style="display: none;">
                        <div class="preview-overlay" id="preview-overlay">
                            <span class="change-img-text">CLICK TO REPLACE IMAGE</span>
                        </div>
                        
                        <div class="upload-prompt" id="upload-prompt">
                            <svg viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="var(--neon-cyan)" stroke-width="1.5" class="upload-icon-svg">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4m4-5l5-5 5 5m-5-5v12"/>
                            </svg>
                            <span class="upload-text">DRAG & DROP IMAGE OR<br>CLICK TO BROWSE</span>
                            <span class="upload-limits">1920x1080 (MAX 2MB)</span>
                        </div>
                    </div>
                </div>
                
                <!-- Campaign Title -->
                <div class="input-group">
                    <label for="banner-title" class="filter-label">CAMPAIGN TITLE</label>
                    <input type="text" id="banner-title" placeholder="E.g., Summer Sale 2026." required>
                </div>
                
                <!-- Target Link (URL) -->
                <div class="input-group">
                    <label for="banner-url" class="filter-label">TARGET LINK (URL)</label>
                    <input type="text" id="banner-url" placeholder="/store/campaign-xyz" required>
                </div>
                
                <!-- Expiration Date & Time -->
                <div class="input-group">
                    <label for="banner-expires" class="filter-label">EXPIRATION DATE & TIME</label>
                    <input type="datetime-local" id="banner-expires" required onclick="this.showPicker()">
                </div>
                
                <!-- Buttons -->
                <div style="display: flex; gap: 10px; margin-top: 5px;">
                    <button type="button" id="cancel-edit-btn" class="cancel-deploy-btn" style="display: none; flex: 1; padding: 12px;" data-sound="click">RETURN</button>
                    <button type="submit" id="submit-banner-btn" class="deploy-btn" style="flex: 2; padding: 12px; display: flex; align-items: center; justify-content: center; gap: 8px;" data-sound="confirm">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" class="submit-icon-svg">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                        </svg>
                        <span id="submit-btn-text">DEPLOY TO SERVER</span>
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Right Panel: Active Sliders Sequence -->
        <div class="details-panel hud-panel list-display-panel">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <div class="panel-header" style="margin-bottom: 20px; border-bottom: 1px dashed var(--border-color); padding-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
                <span class="panel-title">ACTIVE SLIDERS SEQUENCE</span>
                <span class="text-dim" style="font-size: 0.85rem; font-family: 'Share Tech Mono', monospace;"><span id="active-count" class="text-glow" style="color: var(--neon-cyan);">0</span> ITEMS ACTIVE</span>
            </div>
            
            <!-- List of Sliders -->
            <div class="sliders-list" id="sliders-list">
                <!-- Generated dynamically via JS -->
            </div>
        </div>
        
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/admin_view/banners.js') }}"></script>
@endpush
