document.addEventListener('DOMContentLoaded', () => {
    // -------------------------------------------------------------
    // Nav Sound Triggers (Separated Component Script)
    // -------------------------------------------------------------
    const navLinks = document.querySelectorAll('.sidebar-nav .nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (typeof window.playSfx === 'function') {
                window.playSfx('click');
            }
            
            const targetText = link.querySelector('.link-text').textContent;
            if (typeof window.logTerminal === 'function') {
                window.logTerminal(`ROUTING TO MODULE: WEB_SERVER:/${targetText.toLowerCase()}`);
            }
        });
    });

    // -------------------------------------------------------------
    // Dynamic HUD Clock (HH:MM:SS)
    // -------------------------------------------------------------
    const clockEl = document.getElementById('hud-clock');
    if (clockEl) {
        const updateClock = () => {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            clockEl.textContent = `${hours}:${minutes}:${seconds}`;
        };
        updateClock();
        setInterval(updateClock, 1000);
    }
});
