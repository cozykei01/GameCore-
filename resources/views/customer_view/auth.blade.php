@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/customer_view/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layouts/loading.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/layouts/loading.js') }}" defer></script>
    <script src="{{ asset('js/customer_view/auth.js') }}" defer></script>
@endpush

@section('content')
<div class="auth-wrapper">
    <!-- Full-screen Loading Overlay -->
    <div class="auth-loading-overlay" id="auth-loading">
        <div class="loading-panel hud-panel">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <h2 class="loading-title text-glow">INITIALIZING SECURE LINK...</h2>
            <div class="loading-bar-wrapper">
                <div class="loading-bar-progress" id="loading-bar"></div>
                <div class="loading-bar-scanlines"></div>
            </div>
            <div class="loading-stats">
                <span class="loading-status" id="loading-status">ESTABLISHING QUANTUM LINK...</span>
                <span class="loading-percentage" id="loading-percentage">0%</span>
            </div>
        </div>
    </div>

    <div class="auth-container hud-panel" id="auth-main-panel">
        <div class="tech-corner top-left"></div>
        <div class="tech-corner bottom-right"></div>
        
        <!-- Auth Header / Tabs -->
        <div class="auth-header">
            <button type="button" class="auth-tab active" id="tab-login" data-target="form-login">
                <span class="tab-num">01 //</span> ACCESS_LOGIN
            </button>
            <button type="button" class="auth-tab" id="tab-register" data-target="form-register">
                <span class="tab-num">02 //</span> PLAYER_REGISTER
            </button>
        </div>

        <div class="auth-body">
            <!-- Login Form -->
            <form id="form-login" class="auth-form active" onsubmit="return false;">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="login-email">EMAIL</label>
                    <input type="email" id="login-email" class="form-input" placeholder="ENTER SECURE EMAIL..." required autocomplete="username">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="login-password">PASSWORD</label>
                    <div class="password-wrapper">
                        <input type="password" id="login-password" class="form-input" placeholder="ENTER ACCESS PASSWORD..." required autocomplete="current-password">
                        <button type="button" class="password-toggle-btn" aria-label="Toggle Password Visibility">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="checkbox-container">
                        <input type="checkbox" id="login-remember">
                        <span class="checkbox-checkmark"></span>
                        KEEP ONLINE // REMEMBER ME
                    </label>
                </div>

                <div class="form-action-row">
                    <button type="submit" class="auth-submit-btn text-glow">
                        <span class="btn-scanlines"></span>
                        ESTABLISH CONNECTION
                    </button>
                </div>
            </form>

            <!-- Register Form -->
            <form id="form-register" class="auth-form" onsubmit="return false;">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="register-username">PLAYER NAME // USERNAME</label>
                    <input type="text" id="register-username" class="form-input" placeholder="ENTER PLAYER NAME..." required autocomplete="nickname">
                </div>

                <div class="form-group">
                    <label class="form-label" for="register-email">EMAIL</label>
                    <input type="email" id="register-email" class="form-input" placeholder="ENTER SECURE EMAIL..." required autocomplete="email">
                </div>

                <div class="form-group">
                    <label class="form-label" for="register-password">PASSWORD</label>
                    <div class="password-wrapper">
                        <input type="password" id="register-password" class="form-input" placeholder="CREATE PASSWORD..." required autocomplete="new-password">
                        <button type="button" class="password-toggle-btn" aria-label="Toggle Password Visibility">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="register-confirm">CONFIRM PASSWORD</label>
                    <div class="password-wrapper">
                        <input type="password" id="register-confirm" class="form-input" placeholder="RE-ENTER PASSWORD..." required autocomplete="new-password">
                        <button type="button" class="password-toggle-btn" aria-label="Toggle Password Visibility">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="form-action-row">
                    <button type="submit" class="auth-submit-btn text-glow">
                        <span class="btn-scanlines"></span>
                        CREATE PLAYER PROTOCOL
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
