@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin_view/dashboard.css') }}">
@endpush

@section('content')
<div class="admin-dashboard-container">
    <!-- Header Block -->
    <div class="admin-header">
        <h1 class="admin-title text-glow-yellow">COMMAND_CENTER // ROOT ACCESS</h1>
        <p class="admin-subtitle text-yellow">Warning: Level 5 Clearance Active. Proceed with caution.</p>
    </div>

    <!-- Stat Cards Row -->
    <div class="admin-stats-row">
        <!-- Total Sales Card -->
        <div class="stat-card hud-panel" data-sound="hover">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner top-right"></div>
            <div class="tech-corner bottom-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <span class="stat-label">TOTAL SALES</span>
            <span class="stat-value text-glow-cyan">84,302</span>
            <span class="stat-sub">LIFETIME UNITS SOLD</span>
        </div>

        <!-- Daily Revenue Card -->
        <div class="stat-card hud-panel" data-sound="hover">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner top-right"></div>
            <div class="tech-corner bottom-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <span class="stat-label">DAILY REVENUE</span>
            <span class="stat-value text-glow-cyan">$4,289.00</span>
            <span class="stat-sub text-glow-green">+12.4% FROM YESTERDAY</span>
        </div>

        <!-- Active Users Card -->
        <div class="stat-card hud-panel" data-sound="hover">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner top-right"></div>
            <div class="tech-corner bottom-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <span class="stat-label">ACTIVE USERS</span>
            <span class="stat-value text-glow-cyan">1,402</span>
            <span class="stat-sub">SERVER LOAD STABLE</span>
        </div>

        <!-- Support Requests Card (Alert Gold theme) -->
        <div class="stat-card hud-panel alert-gold" data-sound="hover">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner top-right"></div>
            <div class="tech-corner bottom-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <span class="stat-label">SUPPORT REQUESTS</span>
            <span class="stat-value text-glow-yellow">12 PENDING</span>
            <span class="stat-sub">ACTION REQUIRED</span>
        </div>
    </div>

    <!-- Bottom Detail Columns -->
    <div class="admin-details-grid">
        <!-- Left Panel: Recent Transactions -->
        <div class="details-panel recent-transactions-panel hud-panel">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner top-right"></div>
            <div class="tech-corner bottom-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <div class="panel-header">
                <h2 class="panel-title text-glow-cyan">RECENT TRANSACTIONS</h2>
                <button type="button" class="export-log-btn text-glow-cyan" id="export-log-trigger" data-sound="click">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" class="download-icon">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    EXPORT LOG
                </button>
            </div>
            
            <div class="transactions-list">
                <!-- Transaction Row 1 -->
                <div class="transaction-row success-border" data-sound="hover">
                    <span class="trx-time">14:02:11</span>
                    <span class="trx-id">TRX-992A-CYBER</span>
                    <span class="trx-item">CYBERPUNK OMNI</span>
                    <span class="trx-status text-glow-green">SUCCESS</span>
                </div>
                
                <!-- Transaction Row 2 -->
                <div class="transaction-row success-border" data-sound="hover">
                    <span class="trx-time">13:58:44</span>
                    <span class="trx-id">TRX-992B-VOID</span>
                    <span class="trx-item">VOID RUNNER</span>
                    <span class="trx-status text-glow-green">SUCCESS</span>
                </div>
                
                <!-- Transaction Row 3 -->
                <div class="transaction-row failed-border" data-sound="hover">
                    <span class="trx-time">13:45:09</span>
                    <span class="trx-id">TRX-992C-ERR</span>
                    <span class="trx-item text-dim">UNKNOWN KEY</span>
                    <span class="trx-status text-glow-red">FAILED</span>
                </div>
                
                <!-- Transaction Row 4 -->
                <div class="transaction-row success-border" data-sound="hover">
                    <span class="trx-time">13:30:00</span>
                    <span class="trx-id">TRX-992D-MECH</span>
                    <span class="trx-item">MECH DEFENSE</span>
                    <span class="trx-status text-glow-green">SUCCESS</span>
                </div>
            </div>
        </div>

        <!-- Right Panel: Admin FAQ / Protocols -->
        <div class="details-panel admin-protocols-panel hud-panel">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner top-right"></div>
            <div class="tech-corner bottom-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <div class="panel-header">
                <h2 class="panel-title text-glow-cyan">ADMIN FAQ // PROTOCOLS</h2>
            </div>
            
            <div class="protocols-list">
                <!-- Protocol Item 1 -->
                <div class="protocol-item" data-sound="hover">
                    <div class="protocol-question">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" class="question-icon">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                        </svg>
                        <span>Refund Protocol?</span>
                    </div>
                    <p class="protocol-answer">Verify operative ID and transaction hash before authorizing credit reversal.</p>
                </div>
                
                <!-- Protocol Item 2 -->
                <div class="protocol-item" data-sound="hover">
                    <div class="protocol-question">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" class="question-icon">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                        </svg>
                        <span>Manual Ban?</span>
                    </div>
                    <p class="protocol-answer">Navigate to system backend, locate target ID, and initiate Level 5 Lockdown to block access.</p>
                </div>
                
                <!-- Protocol Item 3 -->
                <div class="protocol-item" data-sound="hover">
                    <div class="protocol-question">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" class="question-icon">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                        </svg>
                        <span>Support Tickets?</span>
                    </div>
                    <p class="protocol-answer">Pending requests are automatically queued in the comms network. Prioritize billing errors.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/admin_view/dashboard.js') }}" defer></script>
@endpush
