document.addEventListener('DOMContentLoaded', () => {
    // -------------------------------------------------------------
    // Sound Trigger Helpers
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

    // Attach sound effects to interactive buttons
    document.querySelectorAll('.cyber-submit-btn, .warning-btn, .combobox-input, .combobox-toggle').forEach(el => {
        el.addEventListener('mouseenter', playHoverSfx);
    });

    // Form submission handler
    const supportForm = document.getElementById('support-ticket-form');
    const successModal = document.getElementById('success-modal');
    const successBtn = document.getElementById('success-modal-btn');
    const opInput = document.getElementById('operative-id');

    if (supportForm) {
        supportForm.addEventListener('submit', (e) => {
            e.preventDefault();
            playConfirmSfx();
            
            const signalTypeVal = document.getElementById('signal-type') ? document.getElementById('signal-type').value : 'Technical Issue';
            window.dispatchEvent(new CustomEvent('gamecore-notification-add', {
                detail: {
                    title: 'Support signal transmitted',
                    message: `Support ticket compiled successfully. Signal type: ${signalTypeVal}.`,
                    type: 'info'
                }
            }));

            // Show custom success modal
            if (successModal) {
                successModal.style.display = 'flex';
            }
        });
    }

    if (successBtn && successModal) {
        successBtn.addEventListener('click', () => {
            playConfirmSfx();
            successModal.style.display = 'none';
            if (supportForm) {
                supportForm.reset();
                // Re-populate operative ID after reset
                const savedPlayerName = localStorage.getItem('playerName');
                if (opInput) {
                    opInput.value = savedPlayerName ? savedPlayerName : 'SUPPORTER_01';
                }
                // Also reset combobox input value to default HTML state
                const comboboxInput = document.getElementById('signal-type');
                if (comboboxInput) {
                    comboboxInput.value = 'Technical Issue';
                }
            }
        });
        
        successBtn.addEventListener('mouseenter', playHoverSfx);
    }
    
    // Auto-populate Operative ID if saved in localStorage
    const savedPlayerName = localStorage.getItem('playerName');
    if (opInput) {
        if (savedPlayerName) {
            opInput.value = savedPlayerName;
        } else {
            opInput.value = 'SUPPORTER_01';
        }
    }

    // -------------------------------------------------------------
    // Searchable Combobox logic for Signal Type
    // -------------------------------------------------------------
    const comboboxInput = document.getElementById('signal-type');
    const comboboxDropdown = document.getElementById('signal-type-dropdown');
    const comboboxToggle = document.querySelector('.combobox-toggle');
    const comboboxOptions = document.querySelectorAll('.combobox-option');

    const showDropdown = () => {
        if (comboboxDropdown) {
            comboboxDropdown.style.display = 'block';
            filterOptions();
        }
    };

    const hideDropdown = () => {
        if (comboboxDropdown) {
            comboboxDropdown.style.display = 'none';
        }
    };

    const filterOptions = () => {
        const filterText = comboboxInput.value.toLowerCase();
        let visibleCount = 0;
        
        comboboxOptions.forEach(option => {
            const val = option.dataset.value.toLowerCase();
            if (val.includes(filterText)) {
                option.style.display = 'block';
                visibleCount++;
            } else {
                option.style.display = 'none';
            }
        });
    };

    if (comboboxInput && comboboxDropdown) {
        // Show dropdown on click/focus & clear input value
        comboboxInput.addEventListener('click', () => {
            playClickSfx();
            comboboxInput.value = '';
            showDropdown();
        });
        
        comboboxInput.addEventListener('focus', () => {
            comboboxInput.value = '';
            showDropdown();
        });
        
        // Filter options on typing
        comboboxInput.addEventListener('input', () => {
            showDropdown();
            filterOptions();
        });
        
        // Toggle arrow click handler
        if (comboboxToggle) {
            comboboxToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                playClickSfx();
                if (comboboxDropdown.style.display === 'block') {
                    hideDropdown();
                } else {
                    comboboxInput.value = '';
                    comboboxInput.focus();
                    showDropdown();
                }
            });
        }
        
        // Option click handler
        comboboxOptions.forEach(option => {
            option.addEventListener('click', (e) => {
                e.stopPropagation();
                playConfirmSfx();
                comboboxInput.value = option.dataset.value;
                hideDropdown();
            });
            
            option.addEventListener('mouseenter', playHoverSfx);
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.combobox-wrapper')) {
                hideDropdown();
            }
        });
    }
});
