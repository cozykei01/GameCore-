import './bootstrap';

// Cyberpunk HUD Sound System (using Web Audio API Oscillator)
let audioCtx = null;
let sfxEnabled = true;

function initAudio() {
    if (!audioCtx) {
        audioCtx = new (window.AudioContext || window.webkitAudioContext)();
    }
}

function playSfx(type) {
    if (!sfxEnabled) return;
    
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
    // Nav Active State Toggle Logic
    // -------------------------------------------------------------
    const navLinks = document.querySelectorAll('.js-nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            // Remove active class from all menu-items
            document.querySelectorAll('.sidebar-nav .menu-item').forEach(item => {
                item.classList.remove('active');
                const sq = item.querySelector('.bullet-square');
                if (sq) sq.classList.remove('filled');
            });

            // Set clicked link parent as active
            const parentItem = link.closest('.menu-item');
            if (parentItem) {
                parentItem.classList.add('active');
                const sq = parentItem.querySelector('.bullet-square');
                if (sq) sq.classList.add('filled');
            }

            playSfx('click');
            const targetText = link.querySelector('.link-text').textContent;
            logTerminal(`ROUTING PATH REQUESTED: WEB_SERVER:/${targetText.toLowerCase()}`);
        });
    });

    // -------------------------------------------------------------
    // Control Settings Logic
    // -------------------------------------------------------------
    
    // Toggle controls (CRT Scanlines and Interface SFX)
    const toggles = document.querySelectorAll('.js-control-toggle');
    toggles.forEach(toggle => {
        toggle.addEventListener('click', () => {
            playSfx('click');
            const target = toggle.dataset.target;
            
            if (target === 'crt') {
                const body = document.body;
                const cell1 = document.getElementById('crt-cell-1');
                const cell2 = document.getElementById('crt-cell-2');
                const cell3 = document.getElementById('crt-cell-3');
                
                if (body.classList.contains('scanlines-disabled')) {
                    body.classList.remove('scanlines-disabled');
                    cell1.classList.add('active');
                    cell2.classList.add('active');
                    cell3.classList.remove('active');
                    logTerminal('CRT GRAPHICS SCANLINES ENGAGED');
                } else {
                    body.classList.add('scanlines-disabled');
                    cell1.classList.remove('active');
                    cell2.classList.remove('active');
                    cell3.classList.add('active');
                    logTerminal('CRT GRAPHICS SCANLINES DISABLED');
                }
            } else if (target === 'sfx') {
                const cell1 = document.getElementById('sfx-cell-1');
                const cell2 = document.getElementById('sfx-cell-2');
                const cell3 = document.getElementById('sfx-cell-3');
                
                sfxEnabled = !sfxEnabled;
                
                if (sfxEnabled) {
                    cell1.classList.add('active');
                    cell2.classList.add('active');
                    cell3.classList.remove('active');
                    logTerminal('INTERFACE AUDIO FEEDBACK ENABLED');
                    playSfx('click');
                } else {
                    cell1.classList.remove('active');
                    cell2.classList.remove('active');
                    cell3.classList.add('active');
                    logTerminal('INTERFACE AUDIO FEEDBACK MUTED');
                }
            }
        });
    });

    // Cycle control (Neon Glow Intensity)
    const cycleGlow = document.querySelector('.js-control-cycle');
    if (cycleGlow) {
        let intensityLevel = 3; // range: 1 to 4
        
        cycleGlow.addEventListener('click', () => {
            intensityLevel = intensityLevel >= 4 ? 1 : intensityLevel + 1;
            
            // Adjust bar elements representation
            const segments = document.querySelectorAll('#glow-bar-container .bar-segment');
            segments.forEach(seg => {
                const val = parseInt(seg.dataset.val);
                if (val <= intensityLevel) {
                    seg.classList.add('filled');
                } else {
                    seg.classList.remove('filled');
                }
            });

            // Adjust CSS properties
            const root = document.documentElement;
            if (intensityLevel === 1) {
                root.style.setProperty('--neon-cyan-dim', 'rgba(0, 255, 213, 0.1)');
                root.style.setProperty('--border-glow', '0 0 3px rgba(0, 255, 213, 0.1)');
            } else if (intensityLevel === 2) {
                root.style.setProperty('--neon-cyan-dim', 'rgba(0, 255, 213, 0.25)');
                root.style.setProperty('--border-glow', '0 0 6px rgba(0, 255, 213, 0.25)');
            } else if (intensityLevel === 3) {
                root.style.setProperty('--neon-cyan-dim', 'rgba(0, 255, 213, 0.45)');
                root.style.setProperty('--border-glow', '0 0 10px rgba(0, 255, 213, 0.45)');
            } else if (intensityLevel === 4) {
                root.style.setProperty('--neon-cyan-dim', 'rgba(0, 255, 213, 0.85)');
                root.style.setProperty('--border-glow', '0 0 18px rgba(0, 255, 213, 0.85)');
            }

            playSfx('click');
            logTerminal(`NEON GLOW INTENSITY ADJUSTED TO LEVEL [${intensityLevel}]`);
        });
    }

    // Volume level controls (Master Volume range slider)
    const volumeSlider = document.getElementById('volume-slider-input');
    const volDisplay = document.getElementById('volume-val-display');
    if (volumeSlider && volDisplay) {
        // Read volume from localStorage or default to 85
        let volumeVal = localStorage.getItem('gss_volume') || '85';
        volumeSlider.value = volumeVal;
        volDisplay.textContent = `${volumeVal}%`;
        
        // Function to update the glowing visual track representation
        const updateSliderFill = (val) => {
            volumeSlider.style.background = `linear-gradient(to right, var(--neon-cyan) 0%, var(--neon-cyan) ${val}%, var(--neon-cyan-mute) ${val}%, var(--neon-cyan-mute) 100%)`;
        };
        
        // Initial visual track fill
        updateSliderFill(volumeVal);
        
        volumeSlider.addEventListener('input', (e) => {
            const val = e.target.value;
            volDisplay.textContent = `${val}%`;
            updateSliderFill(val);
            localStorage.setItem('gss_volume', val);
            
            logTerminal(`AUDIO MAIN OUTPUT SET TO [${val}%]`);
        });
        
        // Play SFX on mouse release to confirm setting
        volumeSlider.addEventListener('change', () => {
            playSfx('click');
        });
    }

    // Apply Changes Click trigger
    const applyBtn = document.querySelector('.js-apply-btn');
    if (applyBtn) {
        applyBtn.addEventListener('click', () => {
            playSfx('confirm');
            logTerminal('SYSTEM SYNCHRONIZED. CONFIGURATIONS FLUSHED TO EEPROM.');
            
            // Temporary high glow blink effect
            const btn = applyBtn;
            btn.style.boxShadow = '0 0 40px var(--neon-cyan)';
            setTimeout(() => {
                btn.style.boxShadow = '';
            }, 300);
        });
    }
});
