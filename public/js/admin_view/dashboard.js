document.addEventListener('DOMContentLoaded', () => {
    // Add custom interaction sound to export button
    const exportBtn = document.querySelector('.export-btn');
    if (exportBtn) {
        exportBtn.addEventListener('click', () => {
            if (typeof window.playSfx === 'function') {
                window.playSfx('confirm');
            }
            if (typeof window.logTerminal === 'function') {
                window.logTerminal("EXPORT REQUEST RESOLVED: CSV COMPILED AND DOWNLOADED.");
            }
        });
    }
});
