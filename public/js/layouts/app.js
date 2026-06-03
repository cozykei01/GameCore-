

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
            gainNode.gain.setValueAtTime(0.015, now);
            gainNode.gain.exponentialRampToValueAtTime(0.0001, now + 0.04);
            osc.start(now);
            osc.stop(now + 0.04);
        } else if (type === 'click') {
            osc.type = 'square';
            osc.frequency.setValueAtTime(700, now);
            osc.frequency.setValueAtTime(950, now + 0.05);
            gainNode.gain.setValueAtTime(0.04, now);
            gainNode.gain.exponentialRampToValueAtTime(0.0001, now + 0.08);
            osc.start(now);
            osc.stop(now + 0.08);
        } else if (type === 'confirm') {
            osc.type = 'triangle';
            osc.frequency.setValueAtTime(330, now);
            osc.frequency.exponentialRampToValueAtTime(660, now + 0.12);
            osc.frequency.exponentialRampToValueAtTime(1320, now + 0.25);
            gainNode.gain.setValueAtTime(0.1, now);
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
});

window.playSfx = playSfx;
window.logTerminal = logTerminal;
