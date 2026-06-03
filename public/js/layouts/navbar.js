document.addEventListener('DOMContentLoaded', () => {
    // -------------------------------------------------------------
    // Dynamic Ticking Clock (HH:MM:SS)
    // -------------------------------------------------------------
    const clockEl = document.getElementById('hud-clock');
    if (clockEl) {
        const updateClock = () => {
            const now = new Date();
            let hours = now.getHours();
            const ampm = hours >= 12 ? 'PM' : 'AM';
            hours = hours % 12;
            hours = hours ? hours : 12; // hour '0' should be '12'
            const hoursStr = String(hours).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            clockEl.textContent = `${hoursStr}:${minutes}:${seconds} ${ampm}`;
        };
        updateClock();
        setInterval(updateClock, 1000);
    }

    // -------------------------------------------------------------
    // Sound & HUD Logging Triggers for Top Navigation Links
    // -------------------------------------------------------------
    const tabLinks = document.querySelectorAll('.nav-tabs .tab-link');
    
    // Add hover sounds dynamically
    tabLinks.forEach(link => {
        link.addEventListener('mouseenter', () => {
            if (typeof window.playSfx === 'function') {
                window.playSfx('hover');
            }
        });

        link.addEventListener('click', () => {
            if (typeof window.playSfx === 'function') {
                window.playSfx('click');
            }
            
            const textEl = link.querySelector('.link-text');
            const tabName = textEl ? textEl.textContent : 'UNKNOWN';
            
            if (typeof window.logTerminal === 'function') {
                window.logTerminal(`REDIRECTING CLIENT MODULE: /${tabName.toLowerCase()}`);
            }
        });
    });

    // -------------------------------------------------------------
    // Search Trigger Interaction
    // -------------------------------------------------------------
    const searchTrigger = document.getElementById('search-trigger');
    if (searchTrigger) {
        searchTrigger.addEventListener('mouseenter', () => {
            if (typeof window.playSfx === 'function') {
                window.playSfx('hover');
            }
        });

        searchTrigger.addEventListener('click', () => {
            if (typeof window.playSfx === 'function') {
                window.playSfx('click');
            }
            if (typeof window.logTerminal === 'function') {
                window.logTerminal("INITIALIZING SYSTEM SEARCH SCANNER... READY.");
            }
        });
    }

    // -------------------------------------------------------------
    // Profile Dropdown Toggle Logic
    // -------------------------------------------------------------
    const profileTrigger = document.getElementById('profile-trigger');
    const profileDropdown = document.getElementById('profile-dropdown');
    
    if (profileTrigger && profileDropdown) {
        // Toggle dropdown on click
        profileTrigger.addEventListener('click', (e) => {
            e.stopPropagation(); // Prevent immediate document click handler
            profileDropdown.classList.toggle('show');
            if (typeof window.playSfx === 'function') {
                window.playSfx('click');
            }
        });

        // Close dropdown when clicking outside of the profile widget
        document.addEventListener('click', (e) => {
            if (!profileTrigger.contains(e.target) && !profileDropdown.contains(e.target)) {
                profileDropdown.classList.remove('show');
            }
        });

        // Add hover sound to dropdown items
        const dropdownLinks = profileDropdown.querySelectorAll('.dropdown-link');
        dropdownLinks.forEach(link => {
            link.addEventListener('mouseenter', () => {
                if (typeof window.playSfx === 'function') {
                    window.playSfx('hover');
                }
            });
            
            link.addEventListener('click', () => {
                if (typeof window.playSfx === 'function') {
                    window.playSfx('click');
                }
            });
        });
    }
});
