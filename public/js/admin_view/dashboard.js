document.addEventListener('DOMContentLoaded', () => {
    // Audio Sound Event Listeners
    // Add hover triggers
    document.querySelectorAll('[data-sound="hover"]').forEach(el => {
        el.addEventListener('mouseenter', () => {
            if (typeof window.playSfx === 'function') {
                window.playSfx('hover');
            }
        });
    });

    // Add click triggers
    document.querySelectorAll('[data-sound="click"]').forEach(el => {
        el.addEventListener('click', () => {
            if (typeof window.playSfx === 'function') {
                window.playSfx('click');
            }
        });
    });

    // Handle export log click specifically
    const exportTrigger = document.getElementById('export-log-trigger');
    if (exportTrigger) {
        exportTrigger.addEventListener('click', () => {
            if (typeof window.playSfx === 'function') {
                window.playSfx('confirm');
            }
            
            // Add a visual flash effect to the button when clicked
            exportTrigger.style.boxShadow = '0 0 15px var(--neon-cyan)';
            exportTrigger.style.borderColor = 'var(--neon-cyan)';
            setTimeout(() => {
                exportTrigger.style.boxShadow = '';
                exportTrigger.style.borderColor = '';
            }, 300);

            // Log output to terminal logger if it exists on the page
            if (typeof window.logTerminal === 'function') {
                window.logTerminal("TRANSMITTING ARCHIVE: TRX_LOG_EXPORT... SUCCESS");
            }
        });
    }

    // Add click sounds to transaction rows
    document.querySelectorAll('.transaction-row').forEach(row => {
        row.addEventListener('click', () => {
            if (typeof window.playSfx === 'function') {
                window.playSfx('click');
            }
            
            // Highlight effect
            row.style.backgroundColor = 'rgba(0, 255, 213, 0.08)';
            setTimeout(() => {
                row.style.backgroundColor = '';
            }, 300);
        });
    });
});
