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

    // Attach hover/click sfx listeners to filters and buttons
    const attachInteractiveListeners = () => {
        // Hover listeners
        document.querySelectorAll('select, .sidebar-action-btn, .buy-btn, .action-btn, #categories-search, .filter-btn-segment').forEach(el => {
            el.addEventListener('mouseenter', playHoverSfx);
        });

        // Focus / Click listeners
        document.querySelectorAll('select').forEach(el => {
            el.addEventListener('change', playClickSfx);
        });
    };
    attachInteractiveListeners();

    // -------------------------------------------------------------
    // Filtering Logic
    // -------------------------------------------------------------
    const searchInput = document.getElementById('categories-search');
    const selectFormat = document.getElementById('filter-format');
    const selectGenre = document.getElementById('filter-genre');
    const selectDevice = document.getElementById('filter-device');
    const selectOs = document.getElementById('filter-os');
    const selectGameType = document.getElementById('filter-gametype');
    const selectYear = document.getElementById('filter-year');
    const selectStatus = document.getElementById('filter-status');
    const selectPrice = document.getElementById('filter-price');
    
    const applyBtn = document.getElementById('btn-apply-filters');
    const resetBtn = document.getElementById('btn-reset-filters');
    
    const gameCards = document.querySelectorAll('.game-card');

    const runFiltering = () => {
        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const formatVal = selectFormat ? selectFormat.value.toLowerCase() : '';
        const genreVal = selectGenre ? selectGenre.value.toLowerCase() : '';
        const deviceVal = selectDevice ? selectDevice.value.toLowerCase() : '';
        const osVal = selectOs ? selectOs.value.toLowerCase() : '';
        const gameTypeVal = selectGameType ? selectGameType.value.toLowerCase() : '';
        const yearVal = selectYear ? selectYear.value : '';
        const statusVal = selectStatus ? selectStatus.value.toLowerCase() : '';
        const priceVal = selectPrice ? selectPrice.value : '';

        logToHud(`EXECUTING COMPREHENSIVE FILTER SEQUENCE...`);

        gameCards.forEach(card => {
            const title = card.querySelector('.card-title').textContent.toLowerCase();
            const desc = card.querySelector('.card-desc').textContent.toLowerCase();
            
            const cardFormat = card.dataset.format || '';
            const cardGenre = card.dataset.genre || '';
            const cardDevice = card.dataset.device || '';
            const cardOs = card.dataset.os || '';
            const cardGameType = card.dataset.gametype || '';
            const cardYear = card.dataset.year || '';
            const cardStatus = card.dataset.status || '';

            const priceText = card.querySelector('.card-price') ? card.querySelector('.card-price').textContent : '';
            const priceNum = parseFloat(priceText.replace('$', '')) || 0;

            // Matching criteria
            const matchSearch = title.includes(query) || desc.includes(query);
            const matchFormat = !formatVal || cardFormat.toLowerCase().split(',').map(s => s.trim()).includes(formatVal);
            const matchGenre = !genreVal || cardGenre.toLowerCase() === genreVal;
            const matchDevice = !deviceVal || cardDevice.toLowerCase().split(',').map(s => s.trim()).includes(deviceVal);
            const matchOs = !osVal || cardOs.toLowerCase().split(',').map(s => s.trim()).includes(osVal);
            const matchGameType = !gameTypeVal || cardGameType.toLowerCase() === gameTypeVal;
            const matchYear = !yearVal || cardYear === yearVal;
            const matchStatus = !statusVal || cardStatus.toLowerCase() === statusVal;

            let matchPrice = true;
            if (priceVal === 'under20') {
                matchPrice = priceNum < 20;
            } else if (priceVal === 'under30') {
                matchPrice = priceNum < 30;
            } else if (priceVal === 'under40') {
                matchPrice = priceNum < 40;
            } else if (priceVal === 'above40') {
                matchPrice = priceNum >= 40;
            }

            if (matchSearch && matchGenre && matchDevice && matchOs && matchGameType && matchYear && matchStatus && matchPrice && matchFormat) {
                card.style.display = 'flex';
                void card.offsetWidth;
                card.style.opacity = '1';
                card.style.transform = 'scale(1)';
            } else {
                card.style.opacity = '0';
                card.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    if (card.style.opacity === '0') {
                        card.style.display = 'none';
                    }
                }, 200);
            }
        });
    };

    // Filter Trigger Listeners
    if (applyBtn) {
        applyBtn.addEventListener('click', () => {
            playConfirmSfx();
            runFiltering();
            logToHud(`FILTERS APPLIED SUCCESSFULLY.`);
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            playConfirmSfx();
            // Clear inputs
            if (searchInput) searchInput.value = '';
            if (selectFormat) selectFormat.value = '';
            if (selectGenre) selectGenre.value = '';
            if (selectDevice) selectDevice.value = '';
            if (selectOs) selectOs.value = '';
            if (selectGameType) selectGameType.value = '';
            if (selectYear) selectYear.value = '';
            if (selectStatus) selectStatus.value = '';
            if (selectPrice) selectPrice.value = '';

            logToHud(`RESETTING FILTER PARAMETERS TO DEFAULT STATE...`);

            // Show all cards
            gameCards.forEach(card => {
                card.style.display = 'flex';
                void card.offsetWidth;
                card.style.opacity = '1';
                card.style.transform = 'scale(1)';
            });
        });
    }

    // Trigger filter on instant search input typing
    if (searchInput) {
        searchInput.addEventListener('input', () => {
            runFiltering();
        });
    }



    // -------------------------------------------------------------
    // Purchase & More Buttons Event Handlers
    // -------------------------------------------------------------
    const buyButtons = document.querySelectorAll('.buy-btn');
    buyButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            playConfirmSfx();

            const card = btn.closest('.game-card');
            const title = card ? card.querySelector('.card-title').textContent : 'UNKNOWN MODULE';
            const price = card ? card.querySelector('.card-price').textContent : 'N/A';

            logToHud(`ACQUISITION INITIATED: [${title}] // VAL: [${price}] // GENERATING LICENSE KEY...`);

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
            }
        });
    });

    const moreButtons = document.querySelectorAll('.more-btn');
    moreButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            playClickSfx();

            const card = btn.closest('.game-card');
            const title = card ? card.querySelector('.card-title').textContent : 'UNKNOWN MODULE';
            logToHud(`RETRIEVING DATA PROFILE FOR MODULE: [${title.toUpperCase()}] // CONNECTING TO SERVER...`);
        });
    });

    // -------------------------------------------------------------
    // URL Focus Search Trigger
    // -------------------------------------------------------------
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('focusSearch')) {
        if (searchInput) {
            searchInput.focus();
            searchInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
            logToHud(`CLIENT COMMAND: DETECTED SEARCH DELEGATION REDIRECT -> INITIATING FOCUS...`);
        }
    }
});
