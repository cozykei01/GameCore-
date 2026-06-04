@extends('layouts.customer_view.app')

@push('styles')
<link href="{{ asset('css/customer_view/account.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="system-config-container hud-panel" id="account-panel">
    <!-- Corner Tech Deco -->
    <div class="tech-corner top-left"></div>
    <div class="tech-corner top-right"></div>
    <div class="tech-corner bottom-left"></div>
    <div class="tech-corner bottom-right"></div>

    <div class="config-header">
        <div style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
            <h2 class="config-title text-glow" style="margin: 0;">PLAYER PROFILE</h2>
            <button type="button" id="acc-edit-btn" class="clickable">EDIT PROFILE</button>
        </div>
        <div class="tech-line-double"></div>
    </div>

    <!-- Authorized Content (Visible when logged in) -->
    <div id="account-auth-content" style="display: none;">
        <div class="config-grid account-grid">
            <!-- Profile Image Column -->
            <div class="config-column">
                <h3 class="column-subtitle">PROFILE IMAGE</h3>
                
                <div class="profile-image-container" style="width: 100%; height: 220px; display: flex; align-items: center; justify-content: center; position: relative;">
                    <!-- Circular Profile Avatar Frame (Fills space) -->
                    <div class="profile-circle-frame" id="acc-pfp-frame" style="width: 185px; height: 185px; border-radius: 50%; border: 2.5px solid var(--neon-cyan); display: flex; align-items: center; justify-content: center; background: rgba(0, 255, 213, 0.04); box-shadow: 0 0 20px rgba(0, 255, 213, 0.25), inset 0 0 15px rgba(0, 255, 213, 0.15); position: relative; overflow: hidden;">
                        
                        <!-- PFP Change Overlay (hidden by default) -->
                        <div id="pfp-edit-overlay" style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 255, 213, 0.25); backdrop-filter: blur(2px); flex-direction: column; align-items: center; justify-content: center; color: #ffffff; font-size: 0.75rem; font-weight: bold; letter-spacing: 1.5px; text-shadow: 0 0 5px #000000; pointer-events: none; transition: opacity 0.2s ease; z-index: 10;">
                            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 4px; filter: drop-shadow(0 0 4px rgba(255,255,255,0.6));">
                                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                                <circle cx="12" cy="13" r="4"/>
                            </svg>
                            CHANGE
                        </div>

                        <!-- Human Default Profile Image SVG -->
                        <div id="pfp-svg-container" style="display: flex; align-items: center; justify-content: center; width: 100%; height: 100%;">
                            <svg viewBox="0 0 24 24" width="90" height="90" fill="var(--neon-cyan)" style="filter: drop-shadow(0 0 8px rgba(0, 255, 213, 0.4)); margin-top: 12px;">
                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Secure Identification Column -->
            <div class="config-column">
                <h3 class="column-subtitle">SECURE IDENTIFICATION</h3>
                
                <div class="secure-identification-grid">
                    <!-- Left Sub-column -->
                    <div class="config-column" style="gap: 15px;">
                        <div class="form-group">
                            <label class="form-label">PLAYER NAME</label>
                            <input type="text" id="acc-username-input" class="hud-input" value="PLAYER" readonly>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">EMAIL ADDRESS</label>
                            <input type="email" id="acc-email-input" class="hud-input" value="N/A" readonly>
                        </div>

                        <div class="form-group">
                            <label class="form-label">PHONE NUMBER</label>
                            <input type="tel" id="acc-phone-input" class="hud-input" value="N/A" readonly>
                        </div>

                        <div class="form-group">
                            <label class="form-label">DATE OF BIRTH</label>
                            <input type="date" id="acc-dob-input" class="hud-input" value="" readonly style="color-scheme: dark; cursor: default;">
                        </div>
                    </div>
                    
                    <!-- Right Sub-column -->
                    <div class="config-column" style="gap: 15px;">
                        <div class="form-group">
                            <label class="form-label">PASSWORD</label>
                            <div class="password-wrapper" style="position: relative; width: 100%;">
                                <input type="password" id="acc-password-input" class="hud-input" value="••••••••" readonly style="padding-right: 45px;">
                                <button type="button" id="acc-password-toggle" class="password-toggle-btn">
                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="var(--neon-cyan)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="eye-icon">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                        <line x1="1" y1="1" x2="23" y2="23" class="eye-slash" style="display: none; stroke: var(--neon-cyan); stroke-width: 2;" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">ACCOUNT STATUS</label>
                            <input type="text" id="acc-status-input" class="hud-input" value="ACTIVE" readonly style="color: var(--neon-green); text-shadow: 0 0 5px var(--neon-green-glow); font-weight: bold;">
                        </div>

                        <div class="form-group">
                            <label class="form-label">GENDER</label>
                            <div class="select-wrapper">
                                <select id="acc-gender-select" class="hud-input" disabled style="padding-right: 35px; appearance: none; -webkit-appearance: none; -moz-appearance: none;">
                                    <option value="" disabled style="background-color: var(--bg-dark); color: rgba(0, 255, 213, 0.25);">SELECT GENDER...</option>
                                    <option value="MALE">MALE</option>
                                    <option value="FEMALE">FEMALE</option>
                                    <option value="NON-BINARY">NON-BINARY</option>
                                    <option value="OTHER">OTHER</option>
                                </select>
                                <span class="select-arrow"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">ADDRESS</label>
                            <input type="text" id="acc-address-input" class="hud-input" value="N/A" readonly>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="config-actions" style="margin-top: 30px;">
            <button type="button" class="apply-btn text-glow" id="acc-disconnect-btn" data-sound="confirm" style="background-color: var(--neon-red); border-color: var(--neon-red); box-shadow: 0 0 15px rgba(255, 0, 85, 0.4);">
                <span class="btn-scanlines"></span>
                DISCONNECT PROTOCOL
            </button>
        </div>
    </div>

    <!-- Unauthorized Content (Visible when guest) -->
    <div id="account-guest-content" style="display: none; text-align: center; padding: 40px 0;">
        <div style="margin-bottom: 20px;">
            <svg viewBox="0 0 24 24" width="64" height="64" fill="none" stroke="var(--neon-red)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="filter: drop-shadow(0 0 10px var(--neon-red));">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0zM12 9v4M12 17h.01"/>
            </svg>
        </div>
        <h3 class="text-glow-red" style="font-size: 1.8rem; letter-spacing: 2px; margin-bottom: 15px;">ACCESS DENIED // SECURITY VIOLATION</h3>
        <p style="color: var(--text-dim); max-width: 500px; margin: 0 auto 30px auto; line-height: 1.6; font-size: 1rem;">
            You have attempted to load secure operative profiles without authorization. Establish a secure gate link or create a player profile.
        </p>
        <div style="display: flex; justify-content: center; gap: 20px;">
            <a href="{{ url('/auth') }}" class="apply-btn text-glow" style="text-decoration: none; padding: 12px 30px; font-size: 1rem;">
                <span class="btn-scanlines"></span>
                CONNECT PROFILE
            </a>
        </div>
    </div>

    <!-- Console Logging Feedback HUD -->
    <div class="terminal-log-overlay" id="terminal-logger">
        <span class="log-line">> SECURE PROFILE DATABASE MODULE ENGAGED...</span>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/customer_view/account.js') }}" defer></script>
@endpush
