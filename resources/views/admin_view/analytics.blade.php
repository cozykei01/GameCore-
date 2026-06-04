@extends('layouts.admin_view.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin_view/dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin_view/analytics.css') }}">
@endpush

@section('content')
<div class="dashboard-container">
    <!-- Header Title -->
    <div class="dashboard-title-row">
        <div class="title-indicator"></div>
        <h2 class="dashboard-title text-glow">ANALYTICS SYSTEM</h2>
    </div>

    <!-- 4 Metrics Grid -->
    <div class="metrics-grid">
        <!-- Card 1: Conversion Rate -->
        <div class="metric-card hud-panel">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            <span class="metric-title">CONVERSION RATE</span>
            <h3 class="metric-value text-glow" style="color: var(--neon-cyan); text-shadow: 0 0 8px var(--neon-cyan-dim);">3.42%</h3>
            <span class="metric-subtext">VISITOR TO CUSTOMER RATIO</span>
        </div>

        <!-- Card 2: Average Order Value -->
        <div class="metric-card hud-panel">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            <span class="metric-title">AVG ORDER VALUE</span>
            <h3 class="metric-value text-glow-green" style="color: var(--neon-green); text-shadow: 0 0 8px var(--neon-green-glow);">$35.20</h3>
            <span class="metric-subtext">PER COMPLETED CHECKOUT</span>
        </div>

        <!-- Card 3: Bounce Rate -->
        <div class="metric-card hud-panel">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            <span class="metric-title">BOUNCE RATE</span>
            <h3 class="metric-value text-glow" style="color: var(--neon-cyan); text-shadow: 0 0 8px var(--neon-cyan-dim);">24.8%</h3>
            <span class="metric-subtext">RETENTION RATIO STABLE</span>
        </div>

        <!-- Card 4: Repeat Purchase Rate -->
        <div class="metric-card hud-panel">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            <span class="metric-title">REPEAT ORDER RATE</span>
            <h3 class="metric-value text-glow" style="color: #ffaa00; text-shadow: 0 0 8px rgba(255, 170, 0, 0.45);">45.3%</h3>
            <span class="metric-subtext">MULTIPLY BUYERS ACTIVE</span>
        </div>
    </div>

    <!-- Charts Grid (2 Columns) -->
    <div class="details-section" style="margin-bottom: 25px;">
        <!-- Monthly Revenue Trend (Line Chart) -->
        <div class="details-panel hud-panel" style="min-height: auto; height: 400px;">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <div class="panel-header">
                <span class="panel-title">REVENUE OVERVIEW</span>
                <div class="time-filter-buttons">
                    <button type="button" class="filter-btn active" data-filter="day" data-sound="click">DAY</button>
                    <button type="button" class="filter-btn" data-filter="week" data-sound="click">WEEK</button>
                    <button type="button" class="filter-btn" data-filter="month" data-sound="click">MONTH</button>
                    <button type="button" class="filter-btn" data-filter="year" data-sound="click">YEAR</button>
                </div>
            </div>

            <div class="chart-container" style="position: relative; height: 290px; width: 100%; display: flex; justify-content: center; align-items: center; margin-top: 10px;">
                <canvas id="revenue-line-chart"></canvas>
            </div>
        </div>

        <!-- Top Categories (Pie/Doughnut Chart) -->
        <div class="details-panel hud-panel" style="min-height: auto; height: 400px;">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <div class="panel-header">
                <span class="panel-title">GENRE DOWNLOAD RATE (%)</span>
            </div>

            <div class="chart-container" style="position: relative; height: 290px; width: 100%; display: flex; justify-content: center; align-items: center; margin-top: 10px;">
                <canvas id="category-doughnut-chart"></canvas>
            </div>
        </div>
    </div>

    <!-- Sales & Traffic Details (Lower Section) -->
    <div class="details-section">
        <!-- Top Selling Products Table -->
        <div class="details-panel hud-panel" style="height: 380px;">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <div class="panel-header">
                <span class="panel-title">TOP ACQUIRED ENTITIES</span>
            </div>

            <div class="transactions-table-wrapper">
                <table class="transactions-table">
                    <thead>
                        <tr>
                            <th>RANK</th>
                            <th>PRODUCT</th>
                            <th>UNITS SOLD</th>
                            <th>TOTAL REVENUE</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#01</td>
                            <td class="status-success">CYBERPUNK OMNI</td>
                            <td>2,450</td>
                            <td>$73,500.00</td>
                        </tr>
                        <tr>
                            <td>#02</td>
                            <td>VOID RUNNER</td>
                            <td>1,840</td>
                            <td>$46,000.00</td>
                        </tr>
                        <tr>
                            <td>#03</td>
                            <td>MECH DEFENSE</td>
                            <td>1,210</td>
                            <td>$30,250.00</td>
                        </tr>
                        <tr>
                            <td>#04</td>
                            <td>NEON HORIZON</td>
                            <td>950</td>
                            <td>$19,000.00</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Traffic Source Breakdown (Bar Chart) -->
        <div class="details-panel hud-panel" style="height: 380px;">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <div class="panel-header">
                <span class="panel-title">TRAFFIC ORIGINS</span>
            </div>

            <div class="chart-container" style="position: relative; height: 270px; width: 100%; display: flex; justify-content: center; align-items: center; margin-top: 10px;">
                <canvas id="traffic-bar-chart"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/admin_view/chart.js') }}" defer></script>
<script src="{{ asset('js/admin_view/analytics.js') }}" defer></script>
@endpush
