@extends('layouts.customer_view.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/customer_view/home.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/customer_view/home.js') }}" defer></script>
@endpush

@section('content')
<div class="storefront-container">
    <!-- Hero Spotlight Slider Module -->
    <div class="hero-spotlight hud-panel" id="hero-slider">
        <div class="tech-corner top-left"></div>
        <div class="tech-corner top-right"></div>
        <div class="tech-corner bottom-left"></div>
        <div class="tech-corner bottom-right"></div>
        
        <!-- Slides Container -->
        <div class="slides-container">
            <!-- Slide 1 -->
            <div class="hero-slide active" data-index="0">
                <div class="hero-details">
                    <span class="hero-tag text-glow">SPOTLIGHT RELEASE [01/03]</span>
                    <h2 class="hero-title text-glow">CYBERPUNK OMNI</h2>
                    <p class="hero-desc">
                        Infiltrate megacity databases as a rogue decker. Hack terminal mainframes, bypass security firewalls, and unlock classified research documents in this ultimate neon sandbox simulation.
                    </p>
                    <div class="hero-meta">
                        <span class="hero-price">$59.99</span>
                    </div>
                </div>
                <div class="hero-actions">
                    <button type="button" class="acquire-btn text-glow">
                        ACQUIRE LICENSE
                    </button>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="hero-slide" data-index="1">
                <div class="hero-details">
                    <span class="hero-tag text-glow">SPOTLIGHT RELEASE [02/03]</span>
                    <h2 class="hero-title text-glow">VOID RUNNER: ASCENSION</h2>
                    <p class="hero-desc">
                        Pilot a custom interstellar fighter through unstable quantum anomaly fields and defend the outer rim borders from cosmic anomalies.
                    </p>
                    <div class="hero-meta">
                        <span class="hero-price">$34.99</span>
                    </div>
                </div>
                <div class="hero-actions">
                    <button type="button" class="acquire-btn text-glow">
                        ACQUIRE LICENSE
                    </button>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="hero-slide" data-index="2">
                <div class="hero-details">
                    <span class="hero-tag text-glow">SPOTLIGHT RELEASE [03/03]</span>
                    <h2 class="hero-title text-glow">NEON HEIST: SYNDICATE</h2>
                    <p class="hero-desc">
                        Formulate tactical intrusion plans to infiltrate corporate secure servers. Coordinate a team of elite shadow agents to pull off the ultimate cyber heist.
                    </p>
                    <div class="hero-meta">
                        <span class="hero-price">$24.99</span>
                    </div>
                </div>
                <div class="hero-actions">
                    <button type="button" class="acquire-btn text-glow">
                        ACQUIRE LICENSE
                    </button>
                </div>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <button class="slider-btn prev-btn" id="slider-prev" aria-label="Previous Slide">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
        </button>
        <button class="slider-btn next-btn" id="slider-next" aria-label="Next Slide">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </button>

        <!-- Slide Indicators -->
        <div class="slider-indicators">
            <span class="indicator-dot active" data-slide="0"></span>
            <span class="indicator-dot" data-slide="1"></span>
            <span class="indicator-dot" data-slide="2"></span>
        </div>
    </div>

    <!-- ==================== ALL GAMES CAROUSEL ==================== -->
    <div class="carousel-header">
        <h2 class="carousel-title text-glow">ALL GAMES</h2>
        <div class="carousel-nav-buttons">
            <button class="nav-arrow-btn" id="carousel-prev-all" aria-label="Scroll Left">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
            </button>
            <button class="nav-arrow-btn" id="carousel-next-all" aria-label="Scroll Right">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            </button>
        </div>
    </div>

    <div class="carousel-container">
        <div class="carousel-track" id="carousel-track-all">
            <!-- Game Card 1 -->
            <div class="game-card hud-panel" data-genre="sci-fi">
                <div class="tech-corner top-left"></div>
                <div class="tech-corner bottom-right"></div>
                <div class="card-media">
                    <img src="https://images.unsplash.com/photo-1614728894747-a83421e2b9c9?q=80&w=400&auto=format&fit=crop" alt="VOID RUNNER">
                    <div class="media-deco"></div>
                    </div>
                <div class="card-details">
                    <div class="card-header-row">
                        <h4 class="card-title">VOID RUNNER</h4>
                        <span class="card-genre">SCI-FI</span>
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
            <div class="game-card hud-panel" data-genre="action">
                <div class="tech-corner top-left"></div>
                <div class="tech-corner bottom-right"></div>
                <div class="card-media">
                    <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=400&auto=format&fit=crop" alt="NEON HEIST">
                    <div class="media-deco"></div>
                    </div>
                <div class="card-details">
                    <div class="card-header-row">
                        <h4 class="card-title">NEON HEIST</h4>
                        <span class="card-genre">ACTION</span>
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
            <div class="game-card hud-panel" data-genre="rpg">
                <div class="tech-corner top-left"></div>
                <div class="tech-corner bottom-right"></div>
                <div class="card-media">
                    <img src="https://images.unsplash.com/photo-1511512578047-dfb367046420?q=80&w=400&auto=format&fit=crop" alt="CHRONO TRIGGER II">
                    <div class="media-deco"></div>
                    </div>
                <div class="card-details">
                    <div class="card-header-row">
                        <h4 class="card-title">CHRONO TRIGGER II</h4>
                        <span class="card-genre">RPG</span>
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
            <div class="game-card hud-panel" data-genre="sci-fi">
                <div class="tech-corner top-left"></div>
                <div class="tech-corner bottom-right"></div>
                <div class="card-media">
                    <img src="https://images.unsplash.com/photo-1506703719100-a0f3a48c0f86?q=80&w=400&auto=format&fit=crop" alt="STAR CITADEL">
                    <div class="media-deco"></div>
                    </div>
                <div class="card-details">
                    <div class="card-header-row">
                        <h4 class="card-title">STAR CITADEL</h4>
                        <span class="card-genre">SCI-FI</span>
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
            <div class="game-card hud-panel" data-genre="action">
                <div class="tech-corner top-left"></div>
                <div class="tech-corner bottom-right"></div>
                <div class="card-media">
                    <img src="https://images.unsplash.com/photo-1550745165-9bc0b252726f?q=80&w=400&auto=format&fit=crop" alt="MECH DEFENSE">
                    <div class="media-deco"></div>
                    </div>
                <div class="card-details">
                    <div class="card-header-row">
                        <h4 class="card-title">MECH DEFENSE</h4>
                        <span class="card-genre">ACTION</span>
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
            <div class="game-card hud-panel" data-genre="rpg">
                <div class="tech-corner top-left"></div>
                <div class="tech-corner bottom-right"></div>
                <div class="card-media">
                    <img src="https://images.unsplash.com/photo-1538481199705-c710c4e965fc?q=80&w=400&auto=format&fit=crop" alt="FALLOUT METRO">
                    <div class="media-deco"></div>
                    </div>
                <div class="card-details">
                    <div class="card-header-row">
                        <h4 class="card-title">FALLOUT METRO</h4>
                        <span class="card-genre">RPG</span>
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

    <!-- ==================== RECOMMENDATIONS CAROUSEL ==================== -->
    <div class="carousel-header">
        <h2 class="carousel-title text-glow">RECOMMENDATIONS</h2>
        <div class="carousel-nav-buttons">
            <button class="nav-arrow-btn" id="carousel-prev-recommendations" aria-label="Scroll Left">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
            </button>
            <button class="nav-arrow-btn" id="carousel-next-recommendations" aria-label="Scroll Right">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            </button>
        </div>
    </div>

    <div class="carousel-container">
        <div class="carousel-track" id="carousel-track-recommendations">
            <!-- Game Card 2 -->
            <div class="game-card hud-panel" data-genre="action">
                <div class="tech-corner top-left"></div>
                <div class="tech-corner bottom-right"></div>
                <div class="card-media">
                    <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=400&auto=format&fit=crop" alt="NEON HEIST">
                    <div class="media-deco"></div>
                    </div>
                <div class="card-details">
                    <div class="card-header-row">
                        <h4 class="card-title">NEON HEIST</h4>
                        <span class="card-genre">ACTION</span>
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

            <!-- Game Card 4 -->
            <div class="game-card hud-panel" data-genre="sci-fi">
                <div class="tech-corner top-left"></div>
                <div class="tech-corner bottom-right"></div>
                <div class="card-media">
                    <img src="https://images.unsplash.com/photo-1506703719100-a0f3a48c0f86?q=80&w=400&auto=format&fit=crop" alt="STAR CITADEL">
                    <div class="media-deco"></div>
                    </div>
                <div class="card-details">
                    <div class="card-header-row">
                        <h4 class="card-title">STAR CITADEL</h4>
                        <span class="card-genre">SCI-FI</span>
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

            <!-- Game Card 6 -->
            <div class="game-card hud-panel" data-genre="rpg">
                <div class="tech-corner top-left"></div>
                <div class="tech-corner bottom-right"></div>
                <div class="card-media">
                    <img src="https://images.unsplash.com/photo-1538481199705-c710c4e965fc?q=80&w=400&auto=format&fit=crop" alt="FALLOUT METRO">
                    <div class="media-deco"></div>
                    </div>
                <div class="card-details">
                    <div class="card-header-row">
                        <h4 class="card-title">FALLOUT METRO</h4>
                        <span class="card-genre">RPG</span>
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

    <!-- ==================== NEW ARRIVALS CAROUSEL ==================== -->
    <div class="carousel-header">
        <h2 class="carousel-title text-glow">NEW ARRIVALS</h2>
        <div class="carousel-nav-buttons">
            <button class="nav-arrow-btn" id="carousel-prev-new" aria-label="Scroll Left">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
            </button>
            <button class="nav-arrow-btn" id="carousel-next-new" aria-label="Scroll Right">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            </button>
        </div>
    </div>

    <div class="carousel-container">
        <div class="carousel-track" id="carousel-track-new">
            <!-- Game Card 1 -->
            <div class="game-card hud-panel" data-genre="sci-fi">
                <div class="tech-corner top-left"></div>
                <div class="tech-corner bottom-right"></div>
                <div class="card-media">
                    <img src="https://images.unsplash.com/photo-1614728894747-a83421e2b9c9?q=80&w=400&auto=format&fit=crop" alt="VOID RUNNER">
                    <div class="media-deco"></div>
                    </div>
                <div class="card-details">
                    <div class="card-header-row">
                        <h4 class="card-title">VOID RUNNER</h4>
                        <span class="card-genre">SCI-FI</span>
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

            <!-- Game Card 3 -->
            <div class="game-card hud-panel" data-genre="rpg">
                <div class="tech-corner top-left"></div>
                <div class="tech-corner bottom-right"></div>
                <div class="card-media">
                    <img src="https://images.unsplash.com/photo-1511512578047-dfb367046420?q=80&w=400&auto=format&fit=crop" alt="CHRONO TRIGGER II">
                    <div class="media-deco"></div>
                    </div>
                <div class="card-details">
                    <div class="card-header-row">
                        <h4 class="card-title">CHRONO TRIGGER II</h4>
                        <span class="card-genre">RPG</span>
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

            <!-- Game Card 5 -->
            <div class="game-card hud-panel" data-genre="action">
                <div class="tech-corner top-left"></div>
                <div class="tech-corner bottom-right"></div>
                <div class="card-media">
                    <img src="https://images.unsplash.com/photo-1550745165-9bc0b252726f?q=80&w=400&auto=format&fit=crop" alt="MECH DEFENSE">
                    <div class="media-deco"></div>
                    </div>
                <div class="card-details">
                    <div class="card-header-row">
                        <h4 class="card-title">MECH DEFENSE</h4>
                        <span class="card-genre">ACTION</span>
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
        </div>
    </div>
</div>
@endsection
