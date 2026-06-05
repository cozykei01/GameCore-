@extends('layouts.admin_view.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin_view/dashboard.css') }}">
@endpush

@section('content')
<div class="dashboard-container">
    <!-- Header Title -->
    <div class="dashboard-title-row">
        <div class="title-indicator"></div>
        <h2 class="dashboard-title text-glow">DASHBOARD MONITOR</h2>
    </div>

    <!-- 4 Metrics Grid -->
    <div class="metrics-grid">
        <!-- Card 1 (Daily Sales) -->
        <div class="metric-card hud-panel green">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            <span class="metric-title">DAILY SALES</span>
            <h3 class="metric-value">$4,289.00</h3>
            <span class="metric-subtext">+12.4% FROM YESTERDAY</span>
        </div>

        <!-- Card 2 (Total Orders) -->
        <div class="metric-card hud-panel">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            <span class="metric-title">TOTAL ORDERS</span>
            <h3 class="metric-value text-glow">12,450</h3>
            <span class="metric-subtext">LIFETIME ORDERS PROCESSED</span>
        </div>

        <!-- Card 3 (New Accounts) -->
        <div class="metric-card hud-panel pink">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            <span class="metric-title">NEW ACCOUNTS</span>
            <h3 class="metric-value">142</h3>
            <span class="metric-subtext">REGISTERED TODAY</span>
        </div>

        <!-- Card 4 (Low Stock Alerts) -->
        <div class="metric-card hud-panel alert">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            <span class="metric-title">LOW STOCK ALERTS</span>
            <h3 class="metric-value">5 ITEMS</h3>
            <span class="metric-subtext">DIGITAL KEYS CRITICAL</span>
        </div>
    </div>

    <!-- Player Directory & Status Breakdown section -->
    <div class="details-section" style="margin-bottom: 10px;">
        <!-- Access Mode Distribution -->
        <div class="details-panel hud-panel" style="min-height: auto; height: 350px;">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <div class="panel-header">
                <span class="panel-title">ACCESS METHOD DISTRIBUTION</span>
            </div>

            <div class="chart-container" style="position: relative; height: 240px; width: 100%; display: flex; justify-content: center; align-items: center; margin-top: 10px;">
                <canvas id="access-line-chart"></canvas>
            </div>
        </div>

        <!-- Status Breakdown Chart -->
        <div class="details-panel hud-panel" style="min-height: auto; height: 350px;">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <div class="panel-header">
                <span class="panel-title">CLEARANCE DISTRIBUTION</span>
            </div>

            <div class="chart-container" style="position: relative; height: 240px; width: 100%; display: flex; justify-content: center; align-items: center; margin-top: 10px;">
                <canvas id="status-pie-chart"></canvas>
            </div>
        </div>
    </div>

    <!-- Relocated Details section (Recent Transactions & Reports & Requests) -->
    <div class="details-section">
        <!-- Transactions Table -->
        <div class="details-panel hud-panel" style="height: 380px;">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <div class="panel-header">
                <span class="panel-title">RECENT TRANSACTIONS</span>
                <button type="button" class="export-btn" data-sound="click">
                    <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    EXPORT
                </button>
            </div>

            <div class="transactions-table-wrapper">
                <table class="transactions-table">
                    <thead>
                        <tr>
                            <th>TIME</th>
                            <th>TXID</th>
                            <th>PRODUCT</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>14:02:11</td>
                            <td class="text-dim">TRX-992A-CYBER</td>
                            <td>CYBERPUNK OMNI</td>
                            <td class="status-success">SUCCESS</td>
                        </tr>
                        <tr>
                            <td>13:58:44</td>
                            <td class="text-dim">TRX-992B-VOID</td>
                            <td>VOID RUNNER</td>
                            <td class="status-success">SUCCESS</td>
                        </tr>
                        <tr>
                            <td>13:45:09</td>
                            <td class="text-dim">TRX-992C-ERR</td>
                            <td>UNKNOWN KEY</td>
                            <td class="status-failed">FAILED</td>
                        </tr>
                        <tr>
                            <td>13:30:00</td>
                            <td class="text-dim">TRX-992D-MECH</td>
                            <td>MECH DEFENSE</td>
                            <td class="status-success">SUCCESS</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Reports & Requests -->
        <div class="details-panel hud-panel" style="height: 380px;">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <div class="panel-header">
                <span class="panel-title">REPORTS & REQUESTS</span>
            </div>

            <div class="tickets-list">
                <!-- Ticket 1 -->
                <div class="ticket-item">
                    <div class="ticket-header">
                        <span class="ticket-id">#1042</span>
                        <span class="ticket-badge pending">PENDING</span>
                    </div>
                    <p class="ticket-content">"I bought the Cyberpunk Omni Steam key but it says already used..."</p>
                    <span class="ticket-author">- ZeroCool</span>
                </div>

                <!-- Ticket 2 -->
                <div class="ticket-item">
                    <div class="ticket-header">
                        <span class="ticket-id">#1041</span>
                        <span class="ticket-badge urgent">URGENT</span>
                    </div>
                    <p class="ticket-content">"Top-up for PUBG Mobile UC hasn't arrived after 3 hours..."</p>
                    <span class="ticket-author">- SniperX</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/admin_view/chart.js') }}" defer></script>
<script src="{{ asset('js/admin_view/dashboard.js') }}" defer></script>
@endpush
