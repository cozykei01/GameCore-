document.addEventListener('DOMContentLoaded', () => {
    const savedPlayerName = localStorage.getItem('playerName');
    const authContent = document.getElementById('account-auth-content');
    const guestContent = document.getElementById('account-guest-content');

    // Preset Cyberpunk Avatars Vector SVGs
    const AVATAR_PRESETS = [
        // Human Silhouette (Default)
        `<svg viewBox="0 0 24 24" width="90" height="90" fill="var(--neon-cyan)" style="filter: drop-shadow(0 0 8px rgba(0, 255, 213, 0.4)); margin-top: 12px;">
            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
        </svg>`,
        // Android / Cyborg outline
        `<svg viewBox="0 0 24 24" width="90" height="90" fill="var(--neon-cyan)" style="filter: drop-shadow(0 0 8px rgba(0, 255, 213, 0.4)); margin-top: 6px;">
            <path d="M12 2a2 2 0 0 1 2 2v2h3a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h3V4a2 2 0 0 1 2-2zm-3 8h6v2H9v-2zm2 4h2v2h-2v-2z" />
        </svg>`,
        // Cyber Retro Skull
        `<svg viewBox="0 0 24 24" width="90" height="90" fill="var(--neon-cyan)" style="filter: drop-shadow(0 0 8px rgba(0, 255, 213, 0.4)); margin-top: 8px;">
            <path d="M12 2C7.03 2 3 6.03 3 11c0 2.5 1.02 4.77 2.68 6.4L7 22h10l1.32-4.6C19.98 15.77 21 13.5 21 11c0-4.97-4.03-9-9-9zm-3 8c.83 0 1.5.67 1.5 1.5S9.83 13 9 13s-1.5-.67-1.5-1.5S8.17 10 9 10zm6 0c.83 0 1.5.67 1.5 1.5S15.83 13 15 13s-1.5-.67-1.5-1.5.67-1.5 1.5-1.5z" />
        </svg>`,
        // Crosshair Targeting Node
        `<svg viewBox="0 0 24 24" width="90" height="90" style="filter: drop-shadow(0 0 8px rgba(0, 255, 213, 0.4));">
            <circle cx="12" cy="12" r="9" stroke="var(--neon-cyan)" stroke-width="2" fill="none" />
            <line x1="12" y1="1" x2="12" y2="23" stroke="var(--neon-cyan)" stroke-width="2" />
            <line x1="1" y1="12" x2="23" y2="12" stroke="var(--neon-cyan)" stroke-width="2" />
            <circle cx="12" cy="12" r="3" fill="var(--neon-cyan)" />
        </svg>`
    ];

    let currentAvatarIndex = parseInt(localStorage.getItem('playerAvatarIndex')) || 0;
    let isEditingMode = false;

    if (savedPlayerName) {
        // Show auth content
        if (authContent) authContent.style.display = 'block';
        
        // Populate fields
        const usernameEl = document.getElementById('acc-username-input');
        const emailEl = document.getElementById('acc-email-input');
        const pfpContainer = document.getElementById('pfp-svg-container');
        
        if (usernameEl) usernameEl.value = savedPlayerName;
        
        const savedPlayerEmail = localStorage.getItem('playerEmail') || `${savedPlayerName.toLowerCase()}@gamecore.net`;
        const savedPlayerPhone = localStorage.getItem('playerPhone') || 'UNSPECIFIED';
        const savedPlayerGender = localStorage.getItem('playerGender') || '';
        const savedPlayerDob = localStorage.getItem('playerDob') || '';
        const savedPlayerAddress = localStorage.getItem('playerAddress') || 'UNSPECIFIED SECTOR';

        if (emailEl) emailEl.value = savedPlayerEmail;
        
        const phoneEl = document.getElementById('acc-phone-input');
        const dobEl = document.getElementById('acc-dob-input');
        const genderEl = document.getElementById('acc-gender-select');
        const addressEl = document.getElementById('acc-address-input');

        if (phoneEl) phoneEl.value = savedPlayerPhone;
        if (dobEl) dobEl.value = savedPlayerDob;
        if (genderEl) genderEl.value = savedPlayerGender;
        if (addressEl) addressEl.value = savedPlayerAddress;

        // Load saved PFP avatar index
        if (pfpContainer && AVATAR_PRESETS[currentAvatarIndex]) {
            pfpContainer.innerHTML = AVATAR_PRESETS[currentAvatarIndex];
        }

        // Handle Password toggle visibility
        const passwordInput = document.getElementById('acc-password-input');
        const passwordToggle = document.getElementById('acc-password-toggle');
        const mockPassword = `${savedPlayerName.toLowerCase()}_pass77`;
        
        if (passwordInput && passwordToggle) {
            passwordInput.value = mockPassword;
            
            passwordToggle.addEventListener('click', () => {
                if (typeof window.playSfx === 'function') {
                    window.playSfx('click');
                }
                const eyeSlash = passwordToggle.querySelector('.eye-slash');
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    if (eyeSlash) eyeSlash.style.display = 'block';
                    if (typeof window.logTerminal === 'function') {
                        window.logTerminal("DECRYPTING CREDENTIAL ACCESS KEY... VISIBLE.");
                    }
                } else {
                    passwordInput.type = 'password';
                    if (eyeSlash) eyeSlash.style.display = 'none';
                    if (typeof window.logTerminal === 'function') {
                        window.logTerminal("ENCRYPTING CREDENTIAL ACCESS KEY... HIDDEN.");
                    }
                }
            });
        }

        // Handle click on PFP frame to cycle avatars (Only in Edit mode)
        const pfpFrame = document.getElementById('acc-pfp-frame');
        const pfpOverlay = document.getElementById('pfp-edit-overlay');

        if (pfpFrame) {
            pfpFrame.addEventListener('click', () => {
                if (isEditingMode) {
                    if (typeof window.playSfx === 'function') {
                        window.playSfx('click');
                    }
                    currentAvatarIndex = (currentAvatarIndex + 1) % AVATAR_PRESETS.length;
                    if (pfpContainer) {
                        pfpContainer.innerHTML = AVATAR_PRESETS[currentAvatarIndex];
                    }
                    if (typeof window.logTerminal === 'function') {
                        window.logTerminal(`CYCLING PROFILE AVATAR: INDEX [${currentAvatarIndex}]`);
                    }
                }
            });
        }

        // Handle Edit Profile button
        const editBtn = document.getElementById('acc-edit-btn');
        if (editBtn) {
            editBtn.addEventListener('click', () => {
                const usernameInput = document.getElementById('acc-username-input');
                const emailInput = document.getElementById('acc-email-input');
                
                if (usernameInput && emailInput) {
                    if (usernameInput.hasAttribute('readonly')) {
                        // Switch to EDIT mode
                        isEditingMode = true;
                        if (typeof window.playSfx === 'function') {
                            window.playSfx('click');
                        }
                        usernameInput.removeAttribute('readonly');
                        emailInput.removeAttribute('readonly');
                        
                        const phoneInput = document.getElementById('acc-phone-input');
                        const dobInput = document.getElementById('acc-dob-input');
                        const genderSelect = document.getElementById('acc-gender-select');
                        const addressInput = document.getElementById('acc-address-input');
                        
                        if (phoneInput) phoneInput.removeAttribute('readonly');
                        if (dobInput) {
                            dobInput.removeAttribute('readonly');
                            dobInput.style.cursor = 'pointer';
                        }
                        if (genderSelect) {
                            genderSelect.removeAttribute('disabled');
                            genderSelect.style.cursor = 'pointer';
                        }
                        if (addressInput) addressInput.removeAttribute('readonly');
                        
                        usernameInput.focus();
                        
                        // Toggle PFP edit state
                        if (pfpFrame) pfpFrame.classList.add('editing-mode');
                        if (pfpOverlay) pfpOverlay.style.display = 'flex';

                        editBtn.textContent = 'SAVE CHANGES';
                        editBtn.style.borderColor = 'var(--neon-green)';
                        editBtn.style.color = 'var(--neon-green)';
                        
                        if (typeof window.logTerminal === 'function') {
                            window.logTerminal("CREDENTIALS EDITOR DEPLOYED. CLICK PFP TO CYCLE AVATAR SCHEMATICS.");
                        }
                    } else {
                        // Switch to SAVE mode
                        isEditingMode = false;
                        if (typeof window.playSfx === 'function') {
                            window.playSfx('confirm');
                        }
                        
                        // Save changes
                        const newName = usernameInput.value.trim().toUpperCase();
                        if (newName) {
                            localStorage.setItem('playerName', newName);
                        }
                        
                        const newEmail = emailInput.value.trim();
                        if (newEmail) {
                            localStorage.setItem('playerEmail', newEmail);
                        }
                        
                        const phoneInput = document.getElementById('acc-phone-input');
                        if (phoneInput) {
                            localStorage.setItem('playerPhone', phoneInput.value.trim());
                            phoneInput.setAttribute('readonly', 'true');
                        }
                        
                        const dobInput = document.getElementById('acc-dob-input');
                        if (dobInput) {
                            localStorage.setItem('playerDob', dobInput.value);
                            dobInput.setAttribute('readonly', 'true');
                            dobInput.style.cursor = 'default';
                        }
                        
                        const genderSelect = document.getElementById('acc-gender-select');
                        if (genderSelect) {
                            localStorage.setItem('playerGender', genderSelect.value);
                            genderSelect.setAttribute('disabled', 'true');
                            genderSelect.style.cursor = 'default';
                        }
                        
                        const addressInput = document.getElementById('acc-address-input');
                        if (addressInput) {
                            localStorage.setItem('playerAddress', addressInput.value.trim());
                            addressInput.setAttribute('readonly', 'true');
                        }
                        
                        localStorage.setItem('playerAvatarIndex', currentAvatarIndex);

                        if (typeof window.logTerminal === 'function') {
                            window.logTerminal("USER CREDENTIALS SAVED AND SYNCHRONIZED.");
                        }
                        
                        usernameInput.setAttribute('readonly', 'true');
                        emailInput.setAttribute('readonly', 'true');
                        
                        // Reset PFP edit state
                        if (pfpFrame) pfpFrame.classList.remove('editing-mode');
                        if (pfpOverlay) pfpOverlay.style.display = 'none';

                        editBtn.textContent = 'EDIT PROFILE';
                        editBtn.style.borderColor = '';
                        editBtn.style.color = '';
                        
                        // Force a small reload so navbar and page updates with new data
                        setTimeout(() => {
                            window.location.reload();
                        }, 500);
                    }
                }
            });
        }

        // Handle disconnect button
        const disconnectBtn = document.getElementById('acc-disconnect-btn');
        if (disconnectBtn) {
            disconnectBtn.addEventListener('click', () => {
                if (typeof window.playSfx === 'function') {
                    window.playSfx('confirm');
                }
                localStorage.removeItem('playerName');
                localStorage.removeItem('playerAvatarIndex');
                if (typeof window.logTerminal === 'function') {
                    window.logTerminal("TERMINATING OPERATIVE SESSION... SUCCESS.");
                }
                setTimeout(() => {
                    window.location.href = '/auth';
                }, 400);
            });
        }
        
        if (typeof window.logTerminal === 'function') {
            window.logTerminal(`RETRIEVED OPERATIVE CREDENTIALS FOR PLAYER: ${savedPlayerName}`);
        }
    } else {
        // Show guest content
        if (guestContent) guestContent.style.display = 'block';
        if (typeof window.logTerminal === 'function') {
            window.logTerminal("SECURITY SYSTEM WARNING: RETRIEVAL OF SECURE DATA WITHOUT LINK PROTOCOL.");
        }
    }
});
