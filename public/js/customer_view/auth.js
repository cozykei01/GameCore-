document.addEventListener('DOMContentLoaded', () => {
    // -------------------------------------------------------------
    // Sound & Logging Helpers
    // -------------------------------------------------------------
    const playHoverSfx = () => {
        if (typeof window.playSfx === 'function') {
            window.playSfx('hover');
        }
    };

    const playClickSfx = () => {
        if (typeof window.playSfx === 'function') {
            window.playSfx('click');
        }
    };

    const playConfirmSfx = () => {
        if (typeof window.playSfx === 'function') {
            window.playSfx('confirm');
        }
    };

    const logToHud = (msg) => {
        if (typeof window.logTerminal === 'function') {
            window.logTerminal(msg);
        }
    };

    // Attach sound feedback to interactive form controls
    const attachAuthInteractiveListeners = () => {
        const hoverEls = document.querySelectorAll('.auth-tab, .form-input, .checkbox-container, .auth-submit-btn, .password-toggle-btn');
        hoverEls.forEach(el => {
            el.addEventListener('mouseenter', playHoverSfx);
        });

        const focusEls = document.querySelectorAll('.form-input, .checkbox-container');
        focusEls.forEach(el => {
            el.addEventListener('focus', playHoverSfx);
        });
    };
    attachAuthInteractiveListeners();

    // -------------------------------------------------------------
    // Tab Toggling Logic
    // -------------------------------------------------------------
    const tabs = document.querySelectorAll('.auth-tab');
    const forms = document.querySelectorAll('.auth-form');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            if (tab.classList.contains('active')) return;

            playClickSfx();
            
            // Remove active classes
            tabs.forEach(t => t.classList.remove('active'));
            forms.forEach(f => {
                f.classList.remove('active');
                f.style.display = 'none';
            });

            // Set current active tab
            tab.classList.add('active');

            const targetId = tab.dataset.target;
            const targetForm = document.getElementById(targetId);
            
            const mainPanel = document.getElementById('auth-main-panel');
            if (mainPanel) {
                if (targetId === 'form-register') {
                    mainPanel.classList.add('register-mode');
                } else {
                    mainPanel.classList.remove('register-mode');
                }
            }

            if (targetForm) {
                targetForm.style.display = 'flex';
                // Trigger reflow to animate opacity transition
                void targetForm.offsetWidth;
                targetForm.classList.add('active');
            }

            const tabLabel = tab.textContent.replace(/\s+/g, ' ').trim();
            logToHud(`CLIENT MODULE SHIFT: VIEWING ${tabLabel}`);
        });
    });

    // -------------------------------------------------------------
    // Mock Authentication Logic
    // -------------------------------------------------------------
    const loginForm = document.getElementById('form-login');
    const registerForm = document.getElementById('form-register');

    const triggerLoadingScreen = (onComplete, welcomeMessage) => {
        if (typeof window.triggerLoadingScreen === 'function') {
            window.triggerLoadingScreen(onComplete, welcomeMessage);
        } else {
            onComplete();
        }
    };

    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            playConfirmSfx();

            const email = document.getElementById('login-email').value;
            const playerName = email.split('@')[0].toUpperCase();
            localStorage.setItem('playerName', playerName);

            logToHud(`DECRYPTING PLAYER ACCESS PACKET [${email.toUpperCase()}]...`);

            // Disable submit button during mock loader
            const btn = loginForm.querySelector('.auth-submit-btn');
            if (btn) btn.disabled = true;

            setTimeout(() => {
                logToHud(`VERIFYING SECURE CREDENTIAL SIGNATURES...`);
            }, 800);

            setTimeout(() => {
                const welcomeMsg = window.getLoginWelcomeMessage ? window.getLoginWelcomeMessage(playerName) : `WELCOME BACK PLAYER ${playerName}`;
                logToHud(welcomeMsg);
                sessionStorage.setItem('welcomeMessage', welcomeMsg);
                // Simulate login redirection
                setTimeout(() => {
                    triggerLoadingScreen(() => {
                        window.location.href = '/';
                    }, welcomeMsg);
                }, 800);
            }, 1800);
        });
    }

    if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
            e.preventDefault();
            playConfirmSfx();

            const username = document.getElementById('register-username').value.toUpperCase();
            localStorage.setItem('playerName', username);

            const email = document.getElementById('register-email').value;
            const phone = document.getElementById('register-phone').value;
            const gender = document.getElementById('register-gender').value;
            const dob = document.getElementById('register-dob').value;
            const address = document.getElementById('register-address').value;

            localStorage.setItem('playerEmail', email);
            localStorage.setItem('playerPhone', phone);
            localStorage.setItem('playerGender', gender);
            localStorage.setItem('playerDob', dob);
            localStorage.setItem('playerAddress', address);

            logToHud(`COMPILING NEW LICENSE ENROLLMENT: [${username}] // CHANNELS: [${email.toUpperCase()}]`);

            // Disable submit button during mock loader
            const btn = registerForm.querySelector('.auth-submit-btn');
            if (btn) btn.disabled = true;

            setTimeout(() => {
                logToHud(`COMPUTING SECURE SYSTEM HASH CODES...`);
            }, 800);

            setTimeout(() => {
                const welcomeMsg = window.getRegisterWelcomeMessage ? window.getRegisterWelcomeMessage(username) : `WELCOME PLAYER ${username}`;
                logToHud(welcomeMsg);
                sessionStorage.setItem('welcomeMessage', welcomeMsg);
                // Simulate auto login and redirect
                setTimeout(() => {
                    triggerLoadingScreen(() => {
                        window.location.href = '/';
                    }, welcomeMsg);
                }, 800);
            }, 1800);
        });
    }

    // -------------------------------------------------------------
    // Password Hide & See Toggle Visibility
    // -------------------------------------------------------------
    const toggleButtons = document.querySelectorAll('.password-toggle-btn');
    toggleButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            playClickSfx();
            
            const wrapper = btn.closest('.password-wrapper');
            if (!wrapper) return;
            
            const input = wrapper.querySelector('input');
            if (!input) return;
            
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            
            // Toggle diagonal slash line in eye SVG
            let slashLine = btn.querySelector('svg line');
            if (isPassword) {
                // Changing to text: show slash line (eye-off)
                if (!slashLine) {
                    slashLine = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                    slashLine.setAttribute('x1', '2');
                    slashLine.setAttribute('y1', '2');
                    slashLine.setAttribute('x2', '22');
                    slashLine.setAttribute('y2', '22');
                    slashLine.setAttribute('stroke', 'currentColor');
                    slashLine.setAttribute('stroke-width', '2.5');
                    slashLine.setAttribute('stroke-linecap', 'round');
                    btn.querySelector('svg').appendChild(slashLine);
                }
                logToHud(`SECURITY UPDATE: PASSWORD SHIELD DEACTIVATED.`);
            } else {
                // Changing to password: remove slash line (eye-on)
                if (slashLine) {
                    slashLine.remove();
                }
                logToHud(`SECURITY UPDATE: PASSWORD SHIELD INITIALIZED.`);
            }
        });
    });
});
