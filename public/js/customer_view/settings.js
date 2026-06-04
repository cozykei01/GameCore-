document.addEventListener('DOMContentLoaded', () => {
    // -------------------------------------------------------------
    // Control Settings Logic
    // -------------------------------------------------------------
    
    // Toggle controls (CRT Scanlines and Interface SFX)
    const toggles = document.querySelectorAll('.js-control-toggle');
    toggles.forEach(toggle => {
        toggle.addEventListener('click', () => {
            if (typeof window.playSfx === 'function') {
                window.playSfx('click');
            }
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
                    if (typeof window.logTerminal === 'function') {
                        window.logTerminal('CRT GRAPHICS SCANLINES ENGAGED');
                    }
                } else {
                    body.classList.add('scanlines-disabled');
                    cell1.classList.remove('active');
                    cell2.classList.remove('active');
                    cell3.classList.add('active');
                    if (typeof window.logTerminal === 'function') {
                        window.logTerminal('CRT GRAPHICS SCANLINES DISABLED');
                    }
                }
            } else if (target === 'sfx') {
                const cell1 = document.getElementById('sfx-cell-1');
                const cell2 = document.getElementById('sfx-cell-2');
                const cell3 = document.getElementById('sfx-cell-3');
                
                // Read global sfx state
                let sfxEnabled = true;
                if (typeof window.playSfx === 'function') {
                    // Check if window sfx is enabled (can check if sfxEnabled variable exists in global window or handle dynamically)
                }
                
                // Toggle SFX status
                if (window.sfxEnabled !== undefined) {
                    window.sfxEnabled = !window.sfxEnabled;
                    sfxEnabled = window.sfxEnabled;
                }
                
                if (sfxEnabled) {
                    cell1.classList.add('active');
                    cell2.classList.add('active');
                    cell3.classList.remove('active');
                    if (typeof window.logTerminal === 'function') {
                        window.logTerminal('INTERFACE AUDIO FEEDBACK ENABLED');
                    }
                    if (typeof window.playSfx === 'function') {
                        window.playSfx('click');
                    }
                } else {
                    cell1.classList.remove('active');
                    cell2.classList.remove('active');
                    cell3.classList.add('active');
                    if (typeof window.logTerminal === 'function') {
                        window.logTerminal('INTERFACE AUDIO FEEDBACK MUTED');
                    }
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

            if (typeof window.playSfx === 'function') {
                window.playSfx('click');
            }
            if (typeof window.logTerminal === 'function') {
                window.logTerminal(`NEON GLOW INTENSITY ADJUSTED TO LEVEL [${intensityLevel}]`);
            }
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
            
            if (typeof window.logTerminal === 'function') {
                window.logTerminal(`AUDIO MAIN OUTPUT SET TO [${val}%]`);
            }
        });
        
        // Play SFX on mouse release to confirm setting
        volumeSlider.addEventListener('change', () => {
            if (typeof window.playSfx === 'function') {
                window.playSfx('click');
            }
        });
    }

    // Apply Changes Click trigger
    const applyBtn = document.querySelector('.js-apply-btn');
    if (applyBtn) {
        applyBtn.addEventListener('click', () => {
            if (typeof window.playSfx === 'function') {
                window.playSfx('confirm');
            }
            if (typeof window.logTerminal === 'function') {
                window.logTerminal('SYSTEM SYNCHRONIZED. CONFIGURATIONS FLUSHED TO EEPROM.');
            }
            
            // Temporary high glow blink effect
            const btn = applyBtn;
            btn.style.boxShadow = '0 0 40px var(--neon-cyan)';
            setTimeout(() => {
                btn.style.boxShadow = '';
            }, 300);
        });
    }
});
