@extends('layouts.app')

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
        <!-- Left Sidebar inside Content Section -->
        <aside class="categories-sidebar hud-panel">
            <div class="tech-corner top-left"></div>
            <div class="tech-corner bottom-right"></div>
            
            <h3 class="column-subtitle font-glow">| FILTERS</h3>
            
            <div class="sidebar-filters">
                <!-- Search Group -->
                <div class="filter-group">
                    <label class="filter-label">SEARCH</label>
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

                <!-- Dropdown 1: GAME TYPE -->
                <div class="filter-group">
                    <label class="filter-label">GAME TYPE</label>
                    <div class="select-wrapper">
                        <select id="filter-type">
                            <option value="">Select Type</option>
                            <option value="Base Game">Base Game</option>
                            <option value="DLC">DLC</option>
                            <option value="Bundle">Bundle</option>
                        </select>
                        <span class="select-arrow"></span>
                    </div>
                </div>

                <!-- Dropdown 2: GENRES -->
                <div class="filter-group">
                    <label class="filter-label">GENRES</label>
                    <div class="select-wrapper">
                        <select id="filter-genre">
                            <option value="">Select Genres</option>
                            <option value="Sci-Fi">Sci-Fi</option>
                            <option value="Action">Action</option>
                            <option value="RPG">RPG</option>
                        </select>
                        <span class="select-arrow"></span>
                    </div>
                </div>

                <!-- Dropdown 3: TAGS -->
                <div class="filter-group">
                    <label class="filter-label">TAGS</label>
                    <div class="select-wrapper">
                        <select id="filter-tag">
                            <option value="">Select Tags</option>
                            <option value="Singleplayer">Singleplayer</option>
                            <option value="Multiplayer">Multiplayer</option>
                            <option value="Co-Op">Co-Op</option>
                            <option value="Stealth">Stealth</option>
                            <option value="Strategy">Strategy</option>
                            <option value="Survival">Survival</option>
                        </select>
                        <span class="select-arrow"></span>
                    </div>
                </div>

                <!-- Dropdown 4: YEAR -->
                <div class="filter-group">
                    <label class="filter-label">YEAR</label>
                    <div class="select-wrapper">
                        <select id="filter-year">
                            <option value="">Any year</option>
                            <option value="2025">2025</option>
                            <option value="2026">2026</option>
                        </select>
                        <span class="select-arrow"></span>
                    </div>
                </div>

                <!-- Dropdown 5: STATUS -->
                <div class="filter-group">
                    <label class="filter-label">STATUS</label>
                    <div class="select-wrapper">
                        <select id="filter-status">
                            <option value="">Any Status</option>
                            <option value="Available">Available</option>
                            <option value="Pre-Order">Pre-Order</option>
                        </select>
                        <span class="select-arrow"></span>
                    </div>
                </div>

                <!-- Dropdown 6: PRICE -->
                <div class="filter-group">
                    <label class="filter-label">PRICE</label>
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

                <!-- Action Buttons -->
                <div class="filter-actions-row">
                    <div class="action-btn-col">
                        <span class="action-btn-label">APPLY</span>
                        <button type="button" class="sidebar-action-btn apply-btn" id="btn-apply-filters" aria-label="Apply Filters">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                            </svg>
                        </button>
                    </div>
                    <div class="action-btn-col">
                        <span class="action-btn-label">RESET</span>
                        <button type="button" class="sidebar-action-btn reset-btn" id="btn-reset-filters" aria-label="Reset Filters">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M23 4v6h-6"></path>
                                <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Right Content Section -->
        <div class="categories-main">
            <!-- Games Grid -->
            <div class="game-grid">
                <!-- Game Card 1 -->
                <div class="game-card hud-panel" data-genre="Sci-Fi" data-type="Base Game" data-tags="Singleplayer, Space" data-year="2025" data-status="Available">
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
                <div class="game-card hud-panel" data-genre="Action" data-type="DLC" data-tags="Multiplayer, Stealth" data-year="2026" data-status="Available">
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
                <div class="game-card hud-panel" data-genre="RPG" data-type="Base Game" data-tags="Singleplayer, Classic" data-year="2026" data-status="Pre-Order">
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
                <div class="game-card hud-panel" data-genre="Sci-Fi" data-type="Base Game" data-tags="Multiplayer, Strategy" data-year="2025" data-status="Available">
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
                <div class="game-card hud-panel" data-genre="Action" data-type="Base Game" data-tags="Singleplayer, Co-Op" data-year="2025" data-status="Available">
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
                <div class="game-card hud-panel" data-genre="RPG" data-type="Bundle" data-tags="Singleplayer, Survival" data-year="2026" data-status="Pre-Order">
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
