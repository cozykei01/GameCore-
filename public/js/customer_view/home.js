document.addEventListener('DOMContentLoaded', () => {
    // -------------------------------------------------------------
    // Sound Trigger Helpers
    // -------------------------------------------------------------
    const playHoverSfx = () => {
        if (typeof window.playSfx === 'function') {
            window.playSfx('hover');
        }
    };

    const playClickSfx = () => {
        if (typeof window.playSfx === 'function') {
            window.playSfx('click');
        }
    };

    const playConfirmSfx = () => {
        if (typeof window.playSfx === 'function') {
            window.playSfx('confirm');
        }
    };

    const logToHud = (msg) => {
        if (typeof window.logTerminal === 'function') {
            window.logTerminal(msg);
        }
    };

    // Attach hover sfx listeners to dynamic elements
    const attachHoverSoundListeners = () => {
        document.querySelectorAll('.filter-tab, .acquire-btn, .buy-btn, .nav-arrow-btn, .more-btn').forEach(el => {
            el.removeEventListener('mouseenter', playHoverSfx); // prevent double listeners
            el.addEventListener('mouseenter', playHoverSfx);
        });
    };
    attachHoverSoundListeners();

    // -------------------------------------------------------------
    // Storefront Tab Filters Logic
    // -------------------------------------------------------------
    const filterTabs = document.querySelectorAll('.filter-tab');
    const gameCards = document.querySelectorAll('.game-card');

    filterTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            playClickSfx();

            // Toggle active class on tabs
            filterTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');

            const filterVal = tab.dataset.filter; // e.g., 'all', 'action', 'rpg', 'sci-fi'
            logToHud(`FILTERING STOREFRONT DATABASE BY CATEGORY: [${filterVal.toUpperCase()}]`);

            // Filter cards with subtle scale/fade transition
            gameCards.forEach(card => {
                const cardGenre = card.dataset.genre;

                if (filterVal === 'all' || cardGenre === filterVal) {
                    card.style.display = 'flex';
                    // Trigger reflow for animation
                    void card.offsetWidth;
                    card.style.opacity = '1';
                    card.style.transform = 'scale(1)';
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'scale(0.95)';
                    // Delay display:none until transition finishes
                    setTimeout(() => {
                        if (card.style.opacity === '0') {
                            card.style.display = 'none';
                        }
                    }, 200);
                }
            });
        });
    });

    // -------------------------------------------------------------
    // Purchase & More Buttons Event Handlers
    // -------------------------------------------------------------
    const buyButtons = document.querySelectorAll('.buy-btn');
    buyButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation(); // Prevent card hover events from firing
            playConfirmSfx();

            const card = btn.closest('.game-card');
            const title = card ? card.querySelector('.card-title').textContent : 'UNKNOWN MODULE';
            const price = card ? card.querySelector('.card-price').textContent : 'N/A';

            logToHud(`ACQUISITION INITIATED: [${title}] // VAL: [${price}] // GENERATING LICENSE KEY...`);

            // Check if it's an icon-based button or text-based button
            const hasIcon = btn.querySelector('svg');
            if (hasIcon) {
                const originalColor = btn.style.color;
                const originalBorderColor = btn.style.borderColor;
                const originalBg = btn.style.backgroundColor;

                btn.style.color = 'var(--neon-green)';
                btn.style.borderColor = 'var(--neon-green)';
                btn.style.backgroundColor = 'rgba(0, 255, 100, 0.1)';

                setTimeout(() => {
                    btn.style.color = originalColor;
                    btn.style.borderColor = originalBorderColor;
                    btn.style.backgroundColor = originalBg;
                }, 2500);
            } else {
                const originalText = btn.textContent;
                btn.textContent = 'LICENSED';
                btn.style.color = 'var(--neon-green)';
                btn.style.borderColor = 'var(--neon-green)';

                setTimeout(() => {
                    btn.textContent = originalText;
                    btn.style.color = '';
                    btn.style.borderColor = '';
                }, 2500);
            }
        });
    });

    const moreButtons = document.querySelectorAll('.more-btn');
    moreButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation(); // Prevent card hover events from firing
            playClickSfx();

            const card = btn.closest('.game-card');
            const title = card ? card.querySelector('.card-title').textContent : 'UNKNOWN MODULE';
            logToHud(`RETRIEVING DATA PROFILE FOR MODULE: [${title.toUpperCase()}] // CONNECTING TO SERVER...`);
        });
    });

    // -------------------------------------------------------------
    // Hero Spotlight Slider Interaction
    // -------------------------------------------------------------
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.indicator-dot');
    const nextBtn = document.getElementById('slider-next');
    const prevBtn = document.getElementById('slider-prev');
    let activeIndex = 0;
    let slideInterval;

    if (slides.length > 0) {
        const showSlide = (index) => {
            let nextIndex = index;
            if (index < 0) nextIndex = slides.length - 1;
            if (index >= slides.length) nextIndex = 0;

            slides.forEach((slide, i) => {
                if (i === nextIndex) {
                    slide.classList.add('active');
                } else {
                    slide.classList.remove('active');
                }
            });

            dots.forEach((dot, i) => {
                if (i === nextIndex) {
                    dot.classList.add('active');
                } else {
                    dot.classList.remove('active');
                }
            });

            activeIndex = nextIndex;
        };

        const startAutoplay = () => {
            slideInterval = setInterval(() => {
                showSlide(activeIndex + 1);
            }, 6000);
        };

        const resetAutoplay = () => {
            clearInterval(slideInterval);
            startAutoplay();
        };

        if (nextBtn && prevBtn) {
            nextBtn.addEventListener('click', () => {
                playClickSfx();
                showSlide(activeIndex + 1);
                resetAutoplay();
            });

            prevBtn.addEventListener('click', () => {
                playClickSfx();
                showSlide(activeIndex - 1);
                resetAutoplay();
            });
        }

        dots.forEach(dot => {
            dot.addEventListener('click', () => {
                playClickSfx();
                const targetIndex = parseInt(dot.dataset.slide);
                showSlide(targetIndex);
                resetAutoplay();
            });
        });

        // Add hover sounds dynamically to prev/next buttons
        [nextBtn, prevBtn].forEach(btn => {
            if (btn) {
                btn.addEventListener('mouseenter', playHoverSfx);
            }
        });

        // Initialize Autoplay
        startAutoplay();
    }

    // Acquire Spotlight Button Handlers for Slides
    const acquireBtns = document.querySelectorAll('.acquire-btn');
    acquireBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            playConfirmSfx();
            const slide = btn.closest('.hero-slide');
            const title = slide ? slide.querySelector('.hero-title').textContent : 'UNKNOWN SPOTLIGHT';
            logToHud(`CRITICAL ACQUISITION: [${title}] // LICENSE DEPLOYED TO LOCAL CLIENT ENVIRONMENT.`);

            // Temporary flash style on hero border
            const heroBlock = document.getElementById('hero-slider');
            if (heroBlock) {
                heroBlock.style.borderColor = 'var(--neon-cyan)';
                heroBlock.style.boxShadow = 'var(--border-glow)';
                setTimeout(() => {
                    heroBlock.style.borderColor = '';
                    heroBlock.style.boxShadow = '';
                }, 400);
            }
        });
    });

    // -------------------------------------------------------------
    // Carousel Slider Horizontal Scroll Interaction
    // -------------------------------------------------------------
    const bindCarouselScroll = (trackId, prevId, nextId) => {
        const track = document.getElementById(trackId);
        const prev = document.getElementById(prevId);
        const next = document.getElementById(nextId);

        if (track && prev && next) {
            const scrollAmount = 305; // card width (285px) + gap (20px)

            prev.addEventListener('click', () => {
                playClickSfx();
                track.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
            });

            next.addEventListener('click', () => {
                playClickSfx();
                track.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            });
        }
    };

    bindCarouselScroll('carousel-track-new', 'carousel-prev-new', 'carousel-next-new');
    bindCarouselScroll('carousel-track-recommendations', 'carousel-prev-recommendations', 'carousel-next-recommendations');
    bindCarouselScroll('carousel-track-all', 'carousel-prev-all', 'carousel-next-all');
});
