document.addEventListener('DOMContentLoaded', () => {
    // -------------------------------------------------------------
    // Dynamic Player Session Loading
    // -------------------------------------------------------------
    const savedPlayerName = localStorage.getItem('playerName');
    const profileTrigger = document.getElementById('profile-trigger');
    const profileDropdown = document.getElementById('profile-dropdown');
    
    if (profileTrigger) {
        const labelEl = profileTrigger.querySelector('.operative-text .label-dim');
        const valueEl = profileTrigger.querySelector('.operative-text .value-bright');
        
        if (savedPlayerName) {
            // Authorized state (Player logged in)
            if (labelEl) {
                labelEl.textContent = 'PLAYER';
                labelEl.style.color = '';
                labelEl.style.display = '';
            }
            if (valueEl) {
                valueEl.textContent = savedPlayerName;
                valueEl.style.color = '';
                valueEl.style.display = '';
                valueEl.classList.remove('text-glow-red');
                valueEl.classList.add('text-glow');
            }
            
            // Restore avatar SVG according to saved avatar index
            const avatarBox = profileTrigger.querySelector('.avatar-box');
            if (avatarBox) {
                const avatarIndex = parseInt(localStorage.getItem('playerAvatarIndex')) || 0;
                let avatarSvg = `
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="var(--neon-cyan)">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                    </svg>
                `;
                
                if (avatarIndex === 1) {
                    avatarSvg = `
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="var(--neon-cyan)">
                            <path d="M12 2a2 2 0 0 1 2 2v2h3a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h3V4a2 2 0 0 1 2-2zm-3 8h6v2H9v-2zm2 4h2v2h-2v-2z" />
                        </svg>
                    `;
                } else if (avatarIndex === 2) {
                    avatarSvg = `
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="var(--neon-cyan)">
                            <path d="M12 2C7.03 2 3 6.03 3 11c0 2.5 1.02 4.77 2.68 6.4L7 22h10l1.32-4.6C19.98 15.77 21 13.5 21 11c0-4.97-4.03-9-9-9zm-3 8c.83 0 1.5.67 1.5 1.5S9.83 13 9 13s-1.5-.67-1.5-1.5S8.17 10 9 10zm6 0c.83 0 1.5.67 1.5 1.5S15.83 13 15 13s-1.5-.67-1.5-1.5.67-1.5 1.5-1.5z" />
                        </svg>
                    `;
                } else if (avatarIndex === 3) {
                    avatarSvg = `
                        <svg viewBox="0 0 24 24" width="16" height="16">
                            <circle cx="12" cy="12" r="9" stroke="var(--neon-cyan)" stroke-width="2" fill="none" />
                            <line x1="12" y1="1" x2="12" y2="23" stroke="var(--neon-cyan)" stroke-width="2" />
                            <line x1="1" y1="12" x2="23" y2="12" stroke="var(--neon-cyan)" stroke-width="2" />
                            <circle cx="12" cy="12" r="3" fill="var(--neon-cyan)" />
                        </svg>
                    `;
                }
                avatarBox.innerHTML = avatarSvg;
            }

            profileTrigger.classList.remove('unauthorized-warning');
        } else {
            // Unauthorized state (GUEST warning)
            profileTrigger.classList.add('unauthorized-warning');
            
            // Swap avatar SVG for warning triangle SVG
            const avatarBox = profileTrigger.querySelector('.avatar-box');
            if (avatarBox) {
                avatarBox.innerHTML = `
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="var(--neon-red)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0zM12 9v4M12 17h.01"/>
                    </svg>
                `;
            }
            
            if (labelEl) {
                labelEl.style.display = 'none';
            }
            if (valueEl) {
                valueEl.textContent = 'warning!';
                valueEl.style.color = 'var(--neon-red)';
                valueEl.classList.remove('text-glow');
                valueEl.classList.add('text-glow-red');
            }
            
            // Update dropdown connect action text
            if (profileDropdown) {
                const disconnectLink = profileDropdown.querySelector('a[href*="/auth"]');
                if (disconnectLink) {
                    disconnectLink.innerHTML = '<span class="tab-bullet"></span>CONNECT';
                }
            }

            // Unauthorized Warning Modal Trigger
            const warningModal = document.getElementById('unauthorized-warning-modal');
            if (warningModal) {
                warningModal.style.display = 'flex';

                // Play alarm sound if synthesizer exists
                if (typeof window.playSfx === 'function') {
                    // Play a quick subtle alert alert sound sequence
                    setTimeout(() => window.playSfx('click'), 100);
                    setTimeout(() => window.playSfx('click'), 250);
                }

                // Add dismiss handler
                const dismissBtn = document.getElementById('warning-dismiss-btn');
                if (dismissBtn) {
                    dismissBtn.addEventListener('click', () => {
                        warningModal.style.display = 'none';
                        sessionStorage.setItem('warningDismissed', 'true');
                        if (typeof window.playSfx === 'function') {
                            window.playSfx('click');
                        }
                    });
                }

                // Add sound effects to warning modal buttons on hover and click
                const warningBtns = warningModal.querySelectorAll('.warning-btn');
                warningBtns.forEach(btn => {
                    btn.addEventListener('mouseenter', () => {
                        if (typeof window.playSfx === 'function') {
                            window.playSfx('hover');
                        }
                    });
                    btn.addEventListener('click', () => {
                        if (typeof window.playSfx === 'function') {
                            window.playSfx('click');
                        }
                    });
                });
            }
        }
    }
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
            
            const searchBar = document.getElementById('categories-search');
            if (searchBar) {
                searchBar.focus();
                searchBar.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else {
                window.location.href = '/categories?focusSearch=1';
            }
        });
    }

    // -------------------------------------------------------------
    // Cart Trigger Interaction
    // -------------------------------------------------------------
    const cartTrigger = document.getElementById('cart-trigger');
    if (cartTrigger) {
        cartTrigger.addEventListener('mouseenter', () => {
            if (typeof window.playSfx === 'function') {
                window.playSfx('hover');
            }
        });

        cartTrigger.addEventListener('click', () => {
            if (typeof window.playSfx === 'function') {
                window.playSfx('click');
            }
            if (typeof window.logTerminal === 'function') {
                window.logTerminal("INITIALIZING SHOPPING CART MODULE... ACCESS GRANTED.");
            }
        });
    }

    // -------------------------------------------------------------
    // Profile Dropdown Toggle Logic
    // -------------------------------------------------------------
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
                if (link.getAttribute('href') && link.getAttribute('href').includes('/auth')) {
                    localStorage.removeItem('playerName');
                }
            });
        });
    }

    // -------------------------------------------------------------
    // Welcome Modal Trigger
    // -------------------------------------------------------------
    const welcomeMsg = sessionStorage.getItem('welcomeMessage');
    const welcomeModal = document.getElementById('welcome-modal');
    if (welcomeMsg && welcomeModal) {
        sessionStorage.removeItem('welcomeMessage'); // Clear it immediately
        
        // Update the message text inside the modal
        const messageEl = document.getElementById('welcome-modal-message');
        if (messageEl) {
            messageEl.textContent = welcomeMsg;
        }
        
        // Show the modal
        welcomeModal.style.display = 'flex';
        
        // Play alert synthesized confirmation sound
        if (typeof window.playSfx === 'function') {
            setTimeout(() => window.playSfx('click'), 100);
            setTimeout(() => window.playSfx('confirm'), 250);
        }
        
        // Add click listener to the button to close the modal
        const btn = document.getElementById('welcome-modal-btn');
        if (btn) {
            btn.addEventListener('click', () => {
                welcomeModal.style.display = 'none';
                if (typeof window.playSfx === 'function') {
                    window.playSfx('confirm');
                }
            });
            
            // Add hover sound to button
            btn.addEventListener('mouseenter', () => {
                if (typeof window.playSfx === 'function') {
                    window.playSfx('hover');
                }
            });
        }
    }
});
