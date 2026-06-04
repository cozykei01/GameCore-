@extends('layouts.customer_view.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/customer_view/support.css') }}">
@endpush

@section('content')
<div class="storefront-container" style="padding-top: 10px;">
    
    <!-- Title / Header Row -->
    <div class="support-header-section" style="margin-bottom: 30px;">
        <div class="support-title-row" style="display: flex; align-items: center; gap: 15px; margin-bottom: 8px;">
            <div class="support-title-indicator" style="width: 6px; height: 32px; background-color: var(--neon-cyan); box-shadow: 0 0 12px var(--neon-cyan);"></div>
            <h1 class="support-page-title" style="font-size: 2rem; font-weight: bold; color: var(--neon-cyan); letter-spacing: 2px; margin: 0; font-family: 'Share Tech Mono', monospace; text-shadow: 0 0 10px rgba(0, 255, 213, 0.3);">COMMS_LINK // SUPPORT UNIT</h1>
        </div>
        <p class="support-page-subtitle" style="font-size: 1rem; color: var(--text-dim); letter-spacing: 1px; margin: 0 0 0 21px; font-family: 'Share Tech Mono', monospace;">Establish direct connection with GameCore administrators.</p>
    </div>

    <!-- Main Grid Layout -->
    <div class="support-layout-grid">
        
        <!-- Left Panel: Transmit Message -->
        <div class="hud-panel transmit-panel" style="padding: 30px; position: relative;">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <h2 class="panel-heading text-glow" style="font-size: 1.25rem; font-weight: bold; color: var(--neon-cyan); letter-spacing: 2px; margin-bottom: 25px; text-transform: uppercase; text-shadow: 0 0 8px rgba(0, 255, 213, 0.4); font-family: 'Share Tech Mono', monospace;">TRANSMIT MESSAGE</h2>
            
            <div style="border-bottom: 1px solid rgba(0, 255, 213, 0.15); margin-bottom: 25px;"></div>

            <form id="support-ticket-form" class="cyber-form">
                <div class="form-row-2col" style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 30px; margin-bottom: 25px;">
                    <div class="form-group" style="display: flex; flex-direction: column; gap: 8px;">
                        <label class="cyber-label" style="font-size: 0.75rem; color: var(--neon-cyan); opacity: 0.7; letter-spacing: 1.5px; font-weight: bold; font-family: 'Share Tech Mono', monospace;">EMAIL ADDRESS</label>
                        <input type="text" id="operative-id" class="support-input" value="SUPPORTER_01" readonly required>
                    </div>
                    <div class="form-group" style="display: flex; flex-direction: column; gap: 8px;">
                        <label class="cyber-label" style="font-size: 0.75rem; color: var(--neon-cyan); opacity: 0.7; letter-spacing: 1.5px; font-weight: bold; font-family: 'Share Tech Mono', monospace;">SUPPORT CATEGORY</label>
                        <div class="combobox-wrapper">
                            <input type="text" id="signal-type" class="support-input combobox-input" value="Technical Issue" placeholder="Select or type..." autocomplete="off" required>
                            <span class="select-arrow-support combobox-toggle"></span>
                            <div id="signal-type-dropdown" class="cyber-combobox-dropdown">
                                <div class="combobox-option" data-value="Technical Issue">Technical Issue</div>
                                <div class="combobox-option" data-value="Billing Inquiry">Billing Inquiry</div>
                                <div class="combobox-option" data-value="Bug Report">Bug Report</div>
                                <div class="combobox-option" data-value="Account Recovery">Account Recovery</div>
                                <div class="combobox-option" data-value="Refund Request">Refund Request</div>
                                <div class="combobox-option" data-value="License Activation">License Activation</div>
                                <div class="combobox-option" data-value="Key Decryption">Key Decryption</div>
                                <div class="combobox-option" data-value="Server Connection">Server Connection</div>
                                <div class="combobox-option" data-value="Payment Gateway Failure">Payment Gateway Failure</div>
                                <div class="combobox-option" data-value="Cart Item Discrepancy">Cart Item Discrepancy</div>
                                <div class="combobox-option" data-value="Profile Synchronization">Profile Synchronization</div>
                                <div class="combobox-option" data-value="Audio Synthesis Glitch">Audio Synthesis Glitch</div>
                                <div class="combobox-option" data-value="UI Visual Scanline Error">UI Visual Scanline Error</div>
                                <div class="combobox-option" data-value="Operative Level Promotion">Operative Level Promotion</div>
                                <div class="combobox-option" data-value="Download Stream Timeout">Download Stream Timeout</div>
                                <div class="combobox-option" data-value="Security Breach Report">Security Breach Report</div>
                                <div class="combobox-option" data-value="Controller Sync Interface">Controller Sync Interface</div>
                                <div class="combobox-option" data-value="Achievement Verification">Achievement Verification</div>
                                <div class="combobox-option" data-value="Mainframe Latency Lag">Mainframe Latency Lag</div>
                                <div class="combobox-option" data-value="Hardware Decouple Error">Hardware Decouple Error</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-group" style="display: flex; flex-direction: column; gap: 8px; margin-bottom: 25px;">
                    <label class="cyber-label" style="font-size: 0.75rem; color: var(--neon-cyan); opacity: 0.7; letter-spacing: 1.5px; font-weight: bold; font-family: 'Share Tech Mono', monospace;">MESSAGE LOG / DETAILS</label>
                    <textarea id="message-log" class="support-textarea" placeholder="Describe your situation clearly..." required style="height: 180px;"></textarea>
                </div>
                
                <div style="display: flex; justify-content: flex-end;">
                    <button type="submit" class="cyber-submit-btn" data-sound="confirm" style="background-color: rgba(0, 255, 213, 0.03); color: var(--neon-cyan); border: 1px solid var(--neon-cyan); font-family: 'Share Tech Mono', monospace; font-size: 0.95rem; font-weight: bold; letter-spacing: 1.5px; cursor: pointer; padding: 12px 30px; transition: all 0.25s ease; display: flex; align-items: center; justify-content: center; gap: 10px; outline: none;">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" class="send-icon">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                        </svg>
                        SEND MESSAGE
                    </button>
                </div>
            </form>
        </div>

        <!-- Right Side: Status and FAQs -->
        <div class="support-sidebar" style="display: flex; flex-direction: column; gap: 30px;">
            
            <!-- System Status Panel -->
            <div class="hud-panel status-panel" style="padding: 25px; position: relative;">
                <div class="tech-corner top-left"></div>
                <div class="tech-corner bottom-right"></div>
                
                <h2 class="panel-heading text-glow" style="font-size: 1.1rem; font-weight: bold; color: var(--neon-cyan); letter-spacing: 2px; margin-bottom: 20px; text-transform: uppercase; text-shadow: 0 0 8px rgba(0, 255, 213, 0.4); font-family: 'Share Tech Mono', monospace;">SYSTEM STATUS</h2>
                
                <div style="border-bottom: 1px solid rgba(0, 255, 213, 0.15); margin-bottom: 20px;"></div>

                <div class="status-list" style="display: flex; flex-direction: column; gap: 15px;">
                    <div class="status-item" style="display: flex; justify-content: space-between; align-items: center; font-size: 0.95rem; font-family: 'Share Tech Mono', monospace;">
                        <span class="status-label" style="color: var(--text-dim); letter-spacing: 1px;">Mainframe</span>
                        <span class="status-value online" style="color: var(--neon-green); font-weight: bold; text-shadow: 0 0 8px rgba(0, 255, 100, 0.4);">ONLINE</span>
                    </div>
                    <div class="status-item" style="display: flex; justify-content: space-between; align-items: center; font-size: 0.95rem; font-family: 'Share Tech Mono', monospace;">
                        <span class="status-label" style="color: var(--text-dim); letter-spacing: 1px;">Payment Gateway</span>
                        <span class="status-value online" style="color: var(--neon-green); font-weight: bold; text-shadow: 0 0 8px rgba(0, 255, 100, 0.4);">ONLINE</span>
                    </div>
                    <div class="status-item" style="display: flex; justify-content: space-between; align-items: center; font-size: 0.95rem; font-family: 'Share Tech Mono', monospace;">
                        <span class="status-label" style="color: var(--text-dim); letter-spacing: 1px;">Key Distribution</span>
                        <span class="status-value optimal" style="color: var(--neon-cyan); font-weight: bold; text-shadow: 0 0 8px rgba(0, 255, 213, 0.4);">OPTIMAL</span>
                    </div>
                </div>
            </div>

            <!-- Common Logs FAQ Panel -->
            <div class="hud-panel faq-panel" style="padding: 25px; position: relative;">
                <div class="tech-corner top-left"></div>
                <div class="tech-corner bottom-right"></div>
                
                <h2 class="panel-heading text-glow" style="font-size: 1.1rem; font-weight: bold; color: var(--neon-cyan); letter-spacing: 2px; margin-bottom: 20px; text-transform: uppercase; text-shadow: 0 0 8px rgba(0, 255, 213, 0.4); font-family: 'Share Tech Mono', monospace;">COMMON LOGS (FAQ)</h2>
                
                <div style="border-bottom: 1px solid rgba(0, 255, 213, 0.15); margin-bottom: 20px;"></div>

                <div class="faq-list" style="display: flex; flex-direction: column; gap: 25px;">
                    <!-- FAQ 1 -->
                    <div class="faq-item-simple" style="display: flex; flex-direction: column; gap: 8px;">
                        <div class="faq-question-row" style="display: flex; align-items: center; gap: 10px;">
                            <svg class="faq-question-icon" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="var(--neon-cyan)" stroke-width="2.5" style="filter: drop-shadow(0 0 3px var(--neon-cyan));">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                                <line x1="12" y1="17" x2="12.01" y2="17"></line>
                            </svg>
                            <h3 class="faq-question-text" style="font-size: 1rem; font-weight: bold; color: var(--neon-cyan); letter-spacing: 1px; margin: 0; font-family: 'Share Tech Mono', monospace;">Key Delivery Time?</h3>
                        </div>
                        <p class="faq-answer-text" style="font-size: 0.88rem; color: var(--text-dim); line-height: 1.5; margin: 0 0 0 26px; font-family: 'Share Tech Mono', monospace;">Keys are deployed instantly to your linked comms channel upon payment verification.</p>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="faq-item-simple" style="display: flex; flex-direction: column; gap: 8px;">
                        <div class="faq-question-row" style="display: flex; align-items: center; gap: 10px;">
                            <svg class="faq-question-icon" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="var(--neon-cyan)" stroke-width="2.5" style="filter: drop-shadow(0 0 3px var(--neon-cyan));">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                                <line x1="12" y1="17" x2="12.01" y2="17"></line>
                            </svg>
                            <h3 class="faq-question-text" style="font-size: 1rem; font-weight: bold; color: var(--neon-cyan); letter-spacing: 1px; margin: 0; font-family: 'Share Tech Mono', monospace;">Invalid Region Code?</h3>
                        </div>
                        <p class="faq-answer-text" style="font-size: 0.88rem; color: var(--text-dim); line-height: 1.5; margin: 0 0 0 26px; font-family: 'Share Tech Mono', monospace;">Ensure your terminal is connected to the matching region network before claiming.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Transmission Success Modal -->
<div id="success-modal" class="warning-modal-overlay" style="display: none; background-color: rgba(2, 11, 10, 0.95); position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; justify-content: center; align-items: center; z-index: 9999;">
    <div class="warning-modal-box hud-panel" style="border-color: var(--neon-cyan) !important; box-shadow: 0 0 25px rgba(0, 255, 213, 0.25), inset 0 0 15px rgba(0, 255, 213, 0.15) !important; max-width: 500px; width: 90%; padding: 30px; background: var(--bg-dark); relative;">
        <div class="tech-corner top-left"></div>
        <div class="tech-corner top-right"></div>
        <div class="tech-corner bottom-left"></div>
        <div class="tech-corner bottom-right"></div>
        
        <div class="warning-header" style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="var(--neon-cyan)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="filter: drop-shadow(0 0 4px var(--neon-cyan));">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <span class="warning-title text-glow" style="color: var(--neon-cyan) !important; font-size: 1.2rem; font-weight: bold; letter-spacing: 1.5px; font-family: 'Share Tech Mono', monospace;">LINK ESTABLISHED</span>
        </div>
        
        <div class="warning-body" style="margin-bottom: 25px;">
            <p class="warning-desc" style="font-size: 1.1rem; color: var(--text-color); font-weight: bold; margin-bottom: 10px; font-family: 'Share Tech Mono', monospace;">MESSAGE TRANSMITTED</p>
            <p class="warning-subtext" style="font-size: 0.9rem; color: var(--text-dim); line-height: 1.5; font-family: 'Share Tech Mono', monospace;">Your support signal has been encrypted and transmitted to central administration. Central mainframe will process your query shortly.</p>
        </div>
        
        <div class="warning-footer">
            <button class="warning-btn clickable" id="success-modal-btn" style="background-color: var(--neon-cyan); border-color: var(--neon-cyan); color: var(--bg-dark); width: 100%; box-shadow: 0 0 10px rgba(0, 255, 213, 0.3); font-family: 'Share Tech Mono', monospace; font-weight: bold; padding: 12px; cursor: pointer; border: 1px solid var(--neon-cyan); outline: none; transition: all 0.25s ease;">
                RETURN TO SYSTEM
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/customer_view/support.js') }}" defer></script>
@endpush
