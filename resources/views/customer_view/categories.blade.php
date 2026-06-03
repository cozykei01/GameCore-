@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/customer_view/home.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/customer_view/home.js') }}" defer></script>
@endpush

@section('content')
<div class="storefront-container">
    <!-- Categories Title Header -->
    <div class="config-header">
        <h2 class="config-title text-glow">MODULE // DATABASE CATALOG</h2>
        <div class="tech-line-double"></div>
    </div>

    <!-- Categories Split Layout -->
    <div class="categories-layout">
        <!-- Left Sidebar inside Content Section -->
        <aside class="categories-sidebar hud-panel">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <h3 class="column-subtitle" style="margin-bottom: 15px;">CATEGORIES</h3>
            
            <div class="sidebar-filters">
                <button class="filter-tab vertical active" data-filter="all">
                    <span class="tab-bullet"></span>
                    ALL GAMES
                </button>
                <button class="filter-tab vertical" data-filter="recommendations">
                    <span class="tab-bullet"></span>
                    RECOMMENDATIONS
                </button>
                <button class="filter-tab vertical" data-filter="new">
                    <span class="tab-bullet"></span>
                    NEW GAMES
                </button>
            </div>
        </aside>

        <!-- Right Content Section -->
        <div class="categories-main">
            <!-- Games Grid -->
            <div class="game-grid">
                <!-- Game Card 1 -->
                <div class="game-card hud-panel" data-genre="new">
                    <div class="tech-corner top-left"></div>
                    <div class="tech-corner bottom-right"></div>
                    <div class="card-media">
                        <img src="https://images.unsplash.com/photo-1614728894747-a83421e2b9c9?q=80&w=400&auto=format&fit=crop" alt="VOID RUNNER">
                        <div class="media-deco"></div>
                        <span class="media-logo">VOID_RUNNER</span>
                    </div>
                    <div class="card-details">
                        <div class="card-header-row">
                            <h4 class="card-title">VOID RUNNER</h4>
                            <span class="card-genre">NEW</span>
                        </div>
                        <p class="card-desc">Pilot a custom interstellar fighter through unstable quantum anomaly fields.</p>
                    </div>
                    <div class="card-footer">
                        <span class="card-price">$29.99</span>
                        <button type="button" class="buy-btn">BUY</button>
                    </div>
                </div>

                <!-- Game Card 2 -->
                <div class="game-card hud-panel" data-genre="recommendations">
                    <div class="tech-corner top-left"></div>
                    <div class="tech-corner bottom-right"></div>
                    <div class="card-media">
                        <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=400&auto=format&fit=crop" alt="NEON HEIST">
                        <div class="media-deco"></div>
                        <span class="media-logo">NEON_HEIST</span>
                    </div>
                    <div class="card-details">
                        <div class="card-header-row">
                            <h4 class="card-title">NEON HEIST</h4>
                            <span class="card-genre">RECOMMENDED</span>
                        </div>
                        <p class="card-desc">Formulate tactical intrusion plans to infiltrate corporate secure servers.</p>
                    </div>
                    <div class="card-footer">
                        <span class="card-price">$19.99</span>
                        <button type="button" class="buy-btn">BUY</button>
                    </div>
                </div>

                <!-- Game Card 3 -->
                <div class="game-card hud-panel" data-genre="new">
                    <div class="tech-corner top-left"></div>
                    <div class="tech-corner bottom-right"></div>
                    <div class="card-media">
                        <img src="https://images.unsplash.com/photo-1511512578047-dfb367046420?q=80&w=400&auto=format&fit=crop" alt="CHRONO TRIGGER II">
                        <div class="media-deco"></div>
                        <span class="media-logo">CHRONO_II</span>
                    </div>
                    <div class="card-details">
                        <div class="card-header-row">
                            <h4 class="card-title">CHRONO TRIGGER II</h4>
                            <span class="card-genre">NEW</span>
                        </div>
                        <p class="card-desc">Navigate timeline shifts to prevent global chronological collapses.</p>
                    </div>
                    <div class="card-footer">
                        <span class="card-price">$39.99</span>
                        <button type="button" class="buy-btn">BUY</button>
                    </div>
                </div>

                <!-- Game Card 4 -->
                <div class="game-card hud-panel" data-genre="recommendations">
                    <div class="tech-corner top-left"></div>
                    <div class="tech-corner bottom-right"></div>
                    <div class="card-media">
                        <img src="https://images.unsplash.com/photo-1506703719100-a0f3a48c0f86?q=80&w=400&auto=format&fit=crop" alt="STAR CITADEL">
                        <div class="media-deco"></div>
                        <span class="media-logo">STAR_CITADEL</span>
                    </div>
                    <div class="card-details">
                        <div class="card-header-row">
                            <h4 class="card-title">STAR CITADEL</h4>
                            <span class="card-genre">RECOMMENDED</span>
                        </div>
                        <p class="card-desc">Build a orbital defense sector to protect planets from asteroid strikes.</p>
                    </div>
                    <div class="card-footer">
                        <span class="card-price">$49.99</span>
                        <button type="button" class="buy-btn">BUY</button>
                    </div>
                </div>

                <!-- Game Card 5 -->
                <div class="game-card hud-panel" data-genre="new">
                    <div class="tech-corner top-left"></div>
                    <div class="tech-corner bottom-right"></div>
                    <div class="card-media">
                        <img src="https://images.unsplash.com/photo-1550745165-9bc0b252726f?q=80&w=400&auto=format&fit=crop" alt="MECH DEFENSE">
                        <div class="media-deco"></div>
                        <span class="media-logo">MECH_DEF</span>
                    </div>
                    <div class="card-details">
                        <div class="card-header-row">
                            <h4 class="card-title">MECH DEFENSE</h4>
                            <span class="card-genre">NEW</span>
                        </div>
                        <p class="card-desc">Execute heavy artillery defense protocols inside giant cybernetic iron suits.</p>
                    </div>
                    <div class="card-footer">
                        <span class="card-price">$24.99</span>
                        <button type="button" class="buy-btn">BUY</button>
                    </div>
                </div>

                <!-- Game Card 6 -->
                <div class="game-card hud-panel" data-genre="recommendations">
                    <div class="tech-corner top-left"></div>
                    <div class="tech-corner bottom-right"></div>
                    <div class="card-media">
                        <img src="https://images.unsplash.com/photo-1538481199705-c710c4e965fc?q=80&w=400&auto=format&fit=crop" alt="FALLOUT METRO">
                        <div class="media-deco"></div>
                        <span class="media-logo">FALLOUT_M</span>
                    </div>
                    <div class="card-details">
                        <div class="card-header-row">
                            <h4 class="card-title">FALLOUT METRO</h4>
                            <span class="card-genre">RECOMMENDED</span>
                        </div>
                        <p class="card-desc">Explore radioactive fallout metro lines and trade valuable fusion cells.</p>
                    </div>
                    <div class="card-footer">
                        <span class="card-price">$34.99</span>
                        <button type="button" class="buy-btn">BUY</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
