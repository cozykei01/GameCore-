@extends('layouts.customer_view.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/customer_view/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/customer_view/categories.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/customer_view/categories.js') }}" defer></script>
@endpush

@section('content')
<div class="storefront-container">

    <!-- Categories Split Layout -->
    <div class="categories-layout">
        <!-- Top Horizontal Filter Bar -->
        <div class="categories-filter-bar hud-panel">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <div class="filter-columns">
                <!-- Column 1: Search Database -->
                <div class="filter-col main-col">
                    <div class="filter-group">
                        <label class="filter-label">SEARCH DATABASE</label>
                        <div class="searchbar-container hud-panel">
                            <div class="tech-corner top-left"></div>
                            <div class="tech-corner bottom-right"></div>
                            <input type="text" id="categories-search" placeholder="SEARCH DATABASE..." aria-label="Search Database">
                            <svg class="search-icon-svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Column 2: Format -->
                <div class="filter-col">
                    <div class="filter-group">
                        <label class="filter-label">Format</label>
                        <div class="select-wrapper">
                            <select id="filter-format">
                                <option value="">Select Format</option>
                                <option value="Digital Key">Digital Key</option>
                                <option value="Physical CD">Physical CD</option>
                            </select>
                            <span class="select-arrow"></span>
                        </div>
                    </div>
                </div>

                <!-- Column 3: Devices -->
                <div class="filter-col">
                    <div class="filter-group">
                        <label class="filter-label">Devices</label>
                        <div class="select-wrapper">
                            <select id="filter-device">
                                <option value="">Select Device</option>
                                <option value="Desktop">Desktop</option>
                                <option value="laptop">laptop</option>
                                <option value="mobile">mobile</option>
                                <option value="consoles">consoles</option>
                            </select>
                            <span class="select-arrow"></span>
                        </div>
                    </div>
                </div>
                
                <!-- Column 4: OS -->
                <div class="filter-col">
                    <div class="filter-group">
                        <label class="filter-label">OS</label>
                        <div class="select-wrapper">
                            <select id="filter-os">
                                <option value="">Select OS</option>
                                <option value="window">window</option>
                                <option value="Linux">Linux</option>
                                <option value="iOS">iOS</option>
                                <option value="Android">Android</option>
                                <option value="PlayStation">PlayStation</option>
                                <option value="x-box">x-box</option>
                            </select>
                            <span class="select-arrow"></span>
                        </div>
                    </div>
                </div>
                
                <!-- Column 5: Game Types -->
                <div class="filter-col">
                    <div class="filter-group">
                        <label class="filter-label">Game Types</label>
                        <div class="select-wrapper">
                            <select id="filter-gametype">
                                <option value="">Select Type</option>
                                <option value="Single-player">Single-player</option>
                                <option value="Multi-player">Multi-player</option>
                                <option value="Co-op">Co-op</option>
                            </select>
                            <span class="select-arrow"></span>
                        </div>
                    </div>
                </div>
                
                <!-- Column 6: Genres -->
                <div class="filter-col">
                    <div class="filter-group">
                        <label class="filter-label">Game Genres</label>
                        <div class="select-wrapper">
                            <select id="filter-genre">
                                <option value="">Select Genre</option>
                                <option value="Action">Action</option>
                                <option value="Adventure">Adventure</option>
                                <option value="RPG">RPG</option>
                                <option value="Strategy">Strategy</option>
                                <option value="Simulation">Simulation</option>
                                <option value="Sports & Racing">Sports & Racing</option>
                                <option value="Horror">Horror</option>
                                <option value="Survival">Survival</option>
                                <option value="Casual/party">Casual/party</option>
                                <option value="platformer">platformer</option>
                                <option value="Otome">Otome</option>
                            </select>
                            <span class="select-arrow"></span>
                        </div>
                    </div>
                </div>

                <!-- Column 7: Price Tier -->
                <div class="filter-col">
                    <div class="filter-group">
                        <label class="filter-label">PRICE TIER</label>
                        <div class="select-wrapper">
                            <select id="filter-price">
                                <option value="">Any Price</option>
                                <option value="under20">Under $20.00</option>
                                <option value="under30">Under $30.00</option>
                                <option value="under40">Under $40.00</option>
                                <option value="above40">$40.00 & Above</option>
                            </select>
                            <span class="select-arrow"></span>
                        </div>
                    </div>
                </div>

                <!-- Column 8: Year -->
                <div class="filter-col">
                    <div class="filter-group">
                        <label class="filter-label">Year</label>
                        <div class="select-wrapper">
                            <select id="filter-year">
                                <option value="">Any year</option>
                                <option value="2025">2025</option>
                                <option value="2026">2026</option>
                            </select>
                            <span class="select-arrow"></span>
                        </div>
                    </div>
                </div>

                <!-- Column 9: Status -->
                <div class="filter-col">
                    <div class="filter-group">
                        <label class="filter-label">Status</label>
                        <div class="select-wrapper">
                            <select id="filter-status">
                                <option value="">Any Status</option>
                                <option value="Available">Available</option>
                                <option value="Pre-Order">Pre-Order</option>
                            </select>
                            <span class="select-arrow"></span>
                        </div>
                    </div>
                </div>

                <!-- Column 10: Actions -->
                <div class="filter-col">
                    <div class="filter-group">
                        <div class="filter-actions-labels">
                            <span>APPLY</span>
                            <span>RESET</span>
                        </div>
                        <div class="filter-actions-group">
                            <button type="button" class="filter-btn-segment filter-apply-btn" id="btn-apply-filters" aria-label="Apply Filters">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                                </svg>
                            </button>
                            <button type="button" class="filter-btn-segment filter-reset-btn" id="btn-reset-filters" aria-label="Reset Filters">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M23 4v6h-6"></path>
                                    <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Content Section -->
        <div class="categories-main">
            <!-- Games Grid -->
            <div class="game-grid">
                <!-- Game Card 1 -->
                <div class="game-card hud-panel" data-genre="Action" data-device="Desktop, laptop" data-os="window, Linux, iOS" data-gametype="Single-player" data-year="2025" data-status="Available" data-format="Digital Key">
                    <div class="tech-corner top-left"></div>
                    <div class="tech-corner bottom-right"></div>
                    <div class="card-media">
                        <img src="https://images.unsplash.com/photo-1614728894747-a83421e2b9c9?q=80&w=400&auto=format&fit=crop" alt="VOID RUNNER">
                        <div class="media-deco"></div>
                    </div>
                    <div class="card-details">
                        <div class="card-header-row">
                            <h4 class="card-title">VOID RUNNER</h4>
                            <span class="card-genre">NEW</span>
                        </div>
                        <p class="card-desc">Pilot a custom interstellar fighter through unstable quantum anomaly fields.</p>
                    </div>
                    <div class="card-footer-flex">
                        <span class="card-price">$29.99</span>
                        <div class="card-actions-row">
                            <button type="button" class="buy-btn action-btn" aria-label="Add to Cart">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="cart-icon">
                                    <circle cx="9" cy="21" r="1"></circle>
                                    <circle cx="20" cy="21" r="1"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                            </button>
                            <button type="button" class="action-btn more-btn" aria-label="More Details">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="more-icon">
                                    <circle cx="5" cy="12" r="1"></circle>
                                    <circle cx="12" cy="12" r="1"></circle>
                                    <circle cx="19" cy="12" r="1"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Game Card 2 -->
                <div class="game-card hud-panel" data-genre="Action" data-device="Desktop, laptop, mobile" data-os="window, Linux, iOS, Android" data-gametype="Multi-player" data-year="2026" data-status="Available" data-format="Physical CD">
                    <div class="tech-corner top-left"></div>
                    <div class="tech-corner bottom-right"></div>
                    <div class="card-media">
                        <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=400&auto=format&fit=crop" alt="NEON HEIST">
                        <div class="media-deco"></div>
                    </div>
                    <div class="card-details">
                        <div class="card-header-row">
                            <h4 class="card-title">NEON HEIST</h4>
                            <span class="card-genre">RECOMMENDED</span>
                        </div>
                        <p class="card-desc">Formulate tactical intrusion plans to infiltrate corporate secure servers.</p>
                    </div>
                    <div class="card-footer-flex">
                        <span class="card-price">$19.99</span>
                        <div class="card-actions-row">
                            <button type="button" class="buy-btn action-btn" aria-label="Add to Cart">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="cart-icon">
                                    <circle cx="9" cy="21" r="1"></circle>
                                    <circle cx="20" cy="21" r="1"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                            </button>
                            <button type="button" class="action-btn more-btn" aria-label="More Details">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="more-icon">
                                    <circle cx="5" cy="12" r="1"></circle>
                                    <circle cx="12" cy="12" r="1"></circle>
                                    <circle cx="19" cy="12" r="1"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Game Card 3 -->
                <div class="game-card hud-panel" data-genre="RPG" data-device="Desktop, laptop, consoles" data-os="window, Linux, iOS, PlayStation, x-box" data-gametype="Single-player" data-year="2026" data-status="Pre-Order" data-format="Digital Key">
                    <div class="tech-corner top-left"></div>
                    <div class="tech-corner bottom-right"></div>
                    <div class="card-media">
                        <img src="https://images.unsplash.com/photo-1511512578047-dfb367046420?q=80&w=400&auto=format&fit=crop" alt="CHRONO TRIGGER II">
                        <div class="media-deco"></div>
                    </div>
                    <div class="card-details">
                        <div class="card-header-row">
                            <h4 class="card-title">CHRONO TRIGGER II</h4>
                            <span class="card-genre">NEW</span>
                        </div>
                        <p class="card-desc">Navigate timeline shifts to prevent global chronological collapses.</p>
                    </div>
                    <div class="card-footer-flex">
                        <span class="card-price">$39.99</span>
                        <div class="card-actions-row">
                            <button type="button" class="buy-btn action-btn" aria-label="Add to Cart">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="cart-icon">
                                    <circle cx="9" cy="21" r="1"></circle>
                                    <circle cx="20" cy="21" r="1"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                            </button>
                            <button type="button" class="action-btn more-btn" aria-label="More Details">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="more-icon">
                                    <circle cx="5" cy="12" r="1"></circle>
                                    <circle cx="12" cy="12" r="1"></circle>
                                    <circle cx="19" cy="12" r="1"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Game Card 4 -->
                <div class="game-card hud-panel" data-genre="Strategy" data-device="Desktop, laptop" data-os="window, Linux, iOS" data-gametype="Multi-player" data-year="2025" data-status="Available" data-format="Physical CD">
                    <div class="tech-corner top-left"></div>
                    <div class="tech-corner bottom-right"></div>
                    <div class="card-media">
                        <img src="https://images.unsplash.com/photo-1506703719100-a0f3a48c0f86?q=80&w=400&auto=format&fit=crop" alt="STAR CITADEL">
                        <div class="media-deco"></div>
                    </div>
                    <div class="card-details">
                        <div class="card-header-row">
                            <h4 class="card-title">STAR CITADEL</h4>
                            <span class="card-genre">RECOMMENDED</span>
                        </div>
                        <p class="card-desc">Build a orbital defense sector to protect planets from asteroid strikes.</p>
                    </div>
                    <div class="card-footer-flex">
                        <span class="card-price">$49.99</span>
                        <div class="card-actions-row">
                            <button type="button" class="buy-btn action-btn" aria-label="Add to Cart">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="cart-icon">
                                    <circle cx="9" cy="21" r="1"></circle>
                                    <circle cx="20" cy="21" r="1"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                            </button>
                            <button type="button" class="action-btn more-btn" aria-label="More Details">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="more-icon">
                                    <circle cx="5" cy="12" r="1"></circle>
                                    <circle cx="12" cy="12" r="1"></circle>
                                    <circle cx="19" cy="12" r="1"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Game Card 5 -->
                <div class="game-card hud-panel" data-genre="Action" data-device="Desktop, consoles" data-os="window, Linux, iOS, PlayStation, x-box" data-gametype="Co-op" data-year="2025" data-status="Available" data-format="Digital Key">
                    <div class="tech-corner top-left"></div>
                    <div class="tech-corner bottom-right"></div>
                    <div class="card-media">
                        <img src="https://images.unsplash.com/photo-1550745165-9bc0b252726f?q=80&w=400&auto=format&fit=crop" alt="MECH DEFENSE">
                        <div class="media-deco"></div>
                    </div>
                    <div class="card-details">
                        <div class="card-header-row">
                            <h4 class="card-title">MECH DEFENSE</h4>
                            <span class="card-genre">NEW</span>
                        </div>
                        <p class="card-desc">Execute heavy artillery defense protocols inside giant cybernetic iron suits.</p>
                    </div>
                    <div class="card-footer-flex">
                        <span class="card-price">$24.99</span>
                        <div class="card-actions-row">
                            <button type="button" class="buy-btn action-btn" aria-label="Add to Cart">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="cart-icon">
                                    <circle cx="9" cy="21" r="1"></circle>
                                    <circle cx="20" cy="21" r="1"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                            </button>
                            <button type="button" class="action-btn more-btn" aria-label="More Details">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="more-icon">
                                    <circle cx="5" cy="12" r="1"></circle>
                                    <circle cx="12" cy="12" r="1"></circle>
                                    <circle cx="19" cy="12" r="1"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Game Card 6 -->
                <div class="game-card hud-panel" data-genre="Survival" data-device="Desktop, laptop, consoles" data-os="window, Linux, iOS, PlayStation, x-box" data-gametype="Single-player" data-year="2026" data-status="Pre-Order" data-format="Digital Key, Physical CD">
                    <div class="tech-corner top-left"></div>
                    <div class="tech-corner bottom-right"></div>
                    <div class="card-media">
                        <img src="https://images.unsplash.com/photo-1538481199705-c710c4e965fc?q=80&w=400&auto=format&fit=crop" alt="FALLOUT METRO">
                        <div class="media-deco"></div>
                    </div>
                    <div class="card-details">
                        <div class="card-header-row">
                            <h4 class="card-title">FALLOUT METRO</h4>
                            <span class="card-genre">RECOMMENDED</span>
                        </div>
                        <p class="card-desc">Explore radioactive fallout metro lines and trade valuable fusion cells.</p>
                    </div>
                    <div class="card-footer-flex">
                        <span class="card-price">$34.99</span>
                        <div class="card-actions-row">
                            <button type="button" class="buy-btn action-btn" aria-label="Add to Cart">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="cart-icon">
                                    <circle cx="9" cy="21" r="1"></circle>
                                    <circle cx="20" cy="21" r="1"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                            </button>
                            <button type="button" class="action-btn more-btn" aria-label="More Details">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="more-icon">
                                    <circle cx="5" cy="12" r="1"></circle>
                                    <circle cx="12" cy="12" r="1"></circle>
                                    <circle cx="19" cy="12" r="1"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
