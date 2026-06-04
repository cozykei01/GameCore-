@extends('layouts.customer_view.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/customer_view/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layouts/customer_view/loading.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/layouts/customer_view/loading.js') }}" defer></script>
    <script src="{{ asset('js/messages/login/welcome.js') }}" defer></script>
    <script src="{{ asset('js/messages/register/welcome.js') }}" defer></script>
    <script src="{{ asset('js/customer_view/auth.js') }}" defer></script>
@endpush

@section('content')
<div class="auth-wrapper">
    @include('layouts.customer_view.loading')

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
                <div class="form-grid">
                    <!-- Left Column: Core Credentials -->
                    <div class="form-grid-col">
                        <div class="form-group">
                            <label class="form-label" for="register-username">PLAYER NAME / USERNAME</label>
                            <input type="text" id="register-username" class="form-input" placeholder="ENTER PLAYER NAME..." required autocomplete="nickname">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="register-email">EMAIL ADDRESS</label>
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
                    </div>

                    <!-- Right Column: Profile Info -->
                    <div class="form-grid-col">
                        <div class="form-group">
                            <label class="form-label" for="register-phone">PHONE NUMBER</label>
                            <input type="tel" id="register-phone" class="form-input" placeholder="ENTER PHONE NUMBER..." required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="register-gender">GENDER</label>
                            <div class="select-wrapper">
                                <select id="register-gender" class="form-input" required>
                                    <option value="" disabled selected style="background-color: var(--bg-dark); color: rgba(0, 255, 213, 0.25);">SELECT GENDER...</option>
                                    <option value="MALE">MALE</option>
                                    <option value="FEMALE">FEMALE</option>
                                    <option value="NON-BINARY">NON-BINARY</option>
                                    <option value="OTHER">OTHER</option>
                                </select>
                                <span class="select-arrow"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="register-dob">DATE OF BIRTH</label>
                            <input type="date" id="register-dob" class="form-input" required style="color-scheme: dark; cursor: pointer;">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="register-address">ADDRESS</label>
                            <input type="text" id="register-address" class="form-input" placeholder="ENTER SECTOR ADDRESS..." required>
                        </div>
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
