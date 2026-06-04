

// Cyberpunk HUD Sound System (using Web Audio API Oscillator)
let audioCtx = null;
window.sfxEnabled = true;

function initAudio() {
    if (!audioCtx) {
        audioCtx = new (window.AudioContext || window.webkitAudioContext)();
    }
}

function playSfx(type) {
    window.playSfx = playSfx;
    if (!window.sfxEnabled || type === 'hover') return;
    
    // Read dynamic master volume multiplier from localStorage
    const savedVolume = parseInt(localStorage.getItem('gss_volume') || '85');
    if (savedVolume === 0) return;
    const volumeMultiplier = savedVolume / 100;
    
    try {
        initAudio();
        
        if (audioCtx.state === 'suspended') {
            audioCtx.resume();
        }
        
        const osc = audioCtx.createOscillator();
        const gainNode = audioCtx.createGain();
        
        osc.connect(gainNode);
        gainNode.connect(audioCtx.destination);
        
        const now = audioCtx.currentTime;
        
        if (type === 'hover') {
            osc.type = 'sine';
            osc.frequency.setValueAtTime(1500, now);
            osc.frequency.exponentialRampToValueAtTime(2000, now + 0.04);
            gainNode.gain.setValueAtTime(0.015 * volumeMultiplier, now);
            gainNode.gain.exponentialRampToValueAtTime(0.0001, now + 0.04);
            osc.start(now);
            osc.stop(now + 0.04);
        } else if (type === 'click') {
            osc.type = 'square';
            osc.frequency.setValueAtTime(700, now);
            osc.frequency.setValueAtTime(950, now + 0.05);
            gainNode.gain.setValueAtTime(0.04 * volumeMultiplier, now);
            gainNode.gain.exponentialRampToValueAtTime(0.0001, now + 0.08);
            osc.start(now);
            osc.stop(now + 0.08);
        } else if (type === 'confirm') {
            osc.type = 'triangle';
            osc.frequency.setValueAtTime(330, now);
            osc.frequency.exponentialRampToValueAtTime(660, now + 0.12);
            osc.frequency.exponentialRampToValueAtTime(1320, now + 0.25);
            gainNode.gain.setValueAtTime(0.1 * volumeMultiplier, now);
            gainNode.gain.exponentialRampToValueAtTime(0.0001, now + 0.28);
            osc.start(now);
            osc.stop(now + 0.28);
        }
    } catch (e) {
        console.warn("Audio Context init blocked or not supported:", e);
    }
}

// Log message generator in the bottom log box
function logTerminal(message) {
    window.logTerminal = logTerminal;
    const logger = document.getElementById('terminal-logger');
    if (logger) {
        logger.innerHTML = `<span class="log-line">> ${message}</span>`;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    // -------------------------------------------------------------
    // Audio Sound Event Listeners
    // -------------------------------------------------------------
    document.body.addEventListener('click', () => {
        initAudio(); // Warm up Audio Context on first interaction
    });

    // Add audio hover triggers for hoverable navigation links
    document.querySelectorAll('[data-sound="hover"]').forEach(el => {
        el.addEventListener('mouseenter', () => {
            playSfx('hover');
        });
    });

    // -------------------------------------------------------------
    // Wishlist Heart Button Injection System
    // -------------------------------------------------------------
    const injectWishlistButtons = () => {
        const gameCards = document.querySelectorAll('.game-card');
        gameCards.forEach(card => {
            const media = card.querySelector('.card-media');
            if (media && !media.querySelector('.card-wishlist-btn')) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'card-wishlist-btn';
                btn.setAttribute('aria-label', 'Add to Wishlist');
                btn.innerHTML = `
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                    </svg>
                `;
                
                // Read from localStorage to check if already in wishlist
                const titleEl = card.querySelector('.card-title');
                const title = titleEl ? titleEl.textContent.trim().toUpperCase() : 'UNKNOWN';
                const wishlist = JSON.parse(localStorage.getItem('gss_wishlist') || '[]');
                if (wishlist.includes(title)) {
                    btn.classList.add('active');
                }
                
                // Add click event to toggle active state
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation(); // Prevent card navigation
                    
                    // Toggle active state immediately
                    btn.classList.toggle('active');
                    const isActive = btn.classList.contains('active');
                    
                    // Update localStorage wishlist array
                    let currentWishlist = JSON.parse(localStorage.getItem('gss_wishlist') || '[]');
                    if (isActive) {
                        if (!currentWishlist.includes(title)) {
                            currentWishlist.push(title);
                        }
                    } else {
                        currentWishlist = currentWishlist.filter(item => item !== title);
                    }
                    localStorage.setItem('gss_wishlist', JSON.stringify(currentWishlist));
                    
                    // Play confirm/click SFX
                    playSfx(isActive ? 'confirm' : 'click');
                    
                    // Log to terminal HUD
                    logTerminal(`WISHLIST: ${isActive ? 'LINKED' : 'UNLINKED'} TITLE [${title}]`);
                    
                    // Show confirmation modal as alert overlay
                    const modal = document.getElementById('wishlist-confirm-modal');
                    if (modal) {
                        const descEl = document.getElementById('wishlist-confirm-desc');
                        const subtextEl = document.getElementById('wishlist-confirm-subtext');
                        const acceptBtn = document.getElementById('wishlist-confirm-accept');
                        
                        if (isActive) {
                            if (descEl) descEl.textContent = 'ADDED TO WISHLIST';
                            if (subtextEl) subtextEl.textContent = `"${title}" has been successfully linked to your database records.`;
                        } else {
                            if (descEl) descEl.textContent = 'REMOVED FROM WISHLIST';
                            if (subtextEl) subtextEl.textContent = `"${title}" has been successfully unlinked from your database records.`;
                        }
                        
                        if (acceptBtn) acceptBtn.textContent = 'OK // RETURN';
                        
                        modal.style.display = 'flex';
                        
                        const onDismiss = () => {
                            modal.style.display = 'none';
                            acceptBtn.removeEventListener('click', onDismiss);
                            playSfx('click');
                        };
                        
                        acceptBtn.addEventListener('click', onDismiss);
                    }
                });
                
                // Add audio hover triggers
                btn.addEventListener('mouseenter', () => {
                    playSfx('hover');
                });
                
                media.appendChild(btn);
            }
        });
    };
    injectWishlistButtons();
});

window.playSfx = playSfx;
window.logTerminal = logTerminal;
