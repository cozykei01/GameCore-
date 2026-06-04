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
        } else {
            console.log(`HUD LOG: ${msg}`);
        }
    };

    // -------------------------------------------------------------
    // State Management
    // -------------------------------------------------------------
    let notifications = [];

    // Helper to format relative time
    const formatRelativeTime = (timestamp) => {
        const diffMs = Date.now() - timestamp;
        const diffMins = Math.floor(diffMs / 60000);
        const diffHrs = Math.floor(diffMins / 60);
        
        if (diffMins < 1) {
            return "JUST NOW";
        } else if (diffMins < 60) {
            return `${diffMins} MINS AGO`;
        } else if (diffHrs < 24) {
            return `${diffHrs} HOURS AGO`;
        } else {
            const date = new Date(timestamp);
            return date.toLocaleDateString() + ' ' + date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        }
    };

    // Seed default notifications if empty
    const seedDefaultNotifications = () => {
        const now = Date.now();
        return [
            {
                id: 'seed-1',
                title: 'SYSTEM ACCESS ESTABLISHED',
                message: 'Security handshake compiled. Cyber HUD interface operational.',
                type: 'success',
                timestamp: now - (60000 * 30), // 30 mins ago
                read: false
            },
            {
                id: 'seed-2',
                title: 'GATEWAY STATUS ONLINE',
                message: 'Key distribution gateways optimal. CDN synchronization active.',
                type: 'info',
                timestamp: now - (3600000 * 2), // 2 hours ago
                read: false
            },
            {
                id: 'seed-3',
                title: 'DATABASE REPLICATED',
                message: 'Primary catalog index synchronized with local cache storage.',
                type: 'info',
                timestamp: now - (3600000 * 12), // 12 hours ago
                read: true
            }
        ];
    };

    // Load from storage
    const loadNotifications = () => {
        try {
            const stored = localStorage.getItem('gamecore_notifications');
            if (stored) {
                notifications = JSON.parse(stored);
            } else {
                notifications = seedDefaultNotifications();
                saveNotifications();
            }
        } catch (e) {
            console.error('Failed to load notifications from storage', e);
            notifications = seedDefaultNotifications();
        }
    };

    const saveNotifications = () => {
        localStorage.setItem('gamecore_notifications', JSON.stringify(notifications));
        renderNotifications();
        updateNavbarBadge();
    };

    // -------------------------------------------------------------
    // DOM Elements
    // -------------------------------------------------------------
    const notiDrawer = document.getElementById('noti-drawer');
    const notiOverlay = document.getElementById('noti-drawer-overlay');
    const closeBtn = document.getElementById('noti-drawer-close');
    const notiTrigger = document.getElementById('noti-trigger');
    const notiItemsList = document.getElementById('noti-items-list');
    const clearBtn = document.getElementById('noti-clear-btn');
    const badgeCounter = document.getElementById('noti-badge-counter');

    // -------------------------------------------------------------
    // Open / Close Controls
    // -------------------------------------------------------------
    const openNotiDrawer = () => {
        // Close cart drawer if open
        document.body.classList.remove('cart-open');
        document.body.classList.add('noti-open');
        logToHud("DECRYPTING INCOMING HUD SIGNALS... DRAWER LOADED.");
        // Mark everything as read when drawer is opened (optional but standard, let's keep them unread until hover/click or manual read button is clicked to keep HUD interaction real)
    };

    const closeNotiDrawer = () => {
        document.body.classList.remove('noti-open');
        logToHud("HUD SIGNALS COLLAPSED TO BACKGROUND WIDGET.");
    };

    if (notiTrigger) {
        notiTrigger.addEventListener('mouseenter', playHoverSfx);
        notiTrigger.addEventListener('click', (e) => {
            playClickSfx();
            openNotiDrawer();
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('mouseenter', playHoverSfx);
        closeBtn.addEventListener('click', (e) => {
            playClickSfx();
            closeNotiDrawer();
        });
    }

    if (notiOverlay) {
        notiOverlay.addEventListener('click', closeNotiDrawer);
    }

    // Esc key close helper
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && document.body.classList.contains('noti-open')) {
            closeNotiDrawer();
        }
    });

    // -------------------------------------------------------------
    // Render HTML & States
    // -------------------------------------------------------------
    const renderNotifications = () => {
        if (!notiItemsList) return;

        if (notifications.length === 0) {
            notiItemsList.innerHTML = `
                <div class="noti-empty-state">
                    <svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="rgba(0, 255, 213, 0.2)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="empty-noti-icon">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                    <p class="empty-text">NO INCOMING SIGNALS DETECTED // SECURE</p>
                </div>
            `;
            if (clearBtn) {
                clearBtn.disabled = true;
            }
            return;
        }

        const unreadCount = notifications.filter(n => !n.read).length;
        if (clearBtn) {
            clearBtn.disabled = unreadCount === 0;
        }

        notiItemsList.innerHTML = '';

        notifications.forEach((item) => {
            const notiItemDiv = document.createElement('div');
            notiItemDiv.className = `noti-item type-${item.type || 'info'} ${item.read ? 'read' : 'unread'}`;
            notiItemDiv.dataset.id = item.id;
            
            notiItemDiv.innerHTML = `
                <div class="noti-item-details">
                    <div class="noti-item-header">
                        <h4 class="noti-item-title">${item.title}</h4>
                        <button type="button" class="noti-item-remove" data-id="${item.id}" aria-label="Discard Signal">
                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                        </button>
                    </div>
                    <p class="noti-item-message">${item.message}</p>
                    <span class="noti-item-time">${formatRelativeTime(item.timestamp)}</span>
                </div>
                ${!item.read ? '<span class="noti-unread-dot"></span>' : ''}
            `;
            
            notiItemsList.appendChild(notiItemDiv);
        });

        attachItemListeners();
    };

    const attachItemListeners = () => {
        // Clicking notification item marks it as read
        document.querySelectorAll('.noti-item').forEach(itemEl => {
            itemEl.addEventListener('mouseenter', playHoverSfx);
            itemEl.addEventListener('click', (e) => {
                // If clicking discard button, let it bubble/handle separately
                if (e.target.closest('.noti-item-remove')) return;

                const notiId = itemEl.dataset.id;
                const index = notifications.findIndex(n => n.id === notiId);
                if (index !== -1 && !notifications[index].read) {
                    playConfirmSfx();
                    notifications[index].read = true;
                    logToHud(`SIGNAL RESOLVED: [${notifications[index].title.toUpperCase()}]`);
                    saveNotifications();
                }
            });
        });

        // Clicking discard button deletes it
        document.querySelectorAll('.noti-item-remove').forEach(btn => {
            btn.addEventListener('mouseenter', playHoverSfx);
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                playClickSfx();
                const notiId = btn.dataset.id;
                const index = notifications.findIndex(n => n.id === notiId);
                if (index !== -1) {
                    const title = notifications[index].title;
                    notifications.splice(index, 1);
                    logToHud(`SIGNAL PURGED FROM BUFFER: [${title.toUpperCase()}]`);
                    saveNotifications();
                }
            });
        });
    };

    // Update navbar bell badge counter
    const updateNavbarBadge = () => {
        if (!badgeCounter) return;
        const unreadCount = notifications.filter(n => !n.read).length;
        if (unreadCount > 0) {
            badgeCounter.textContent = unreadCount;
            badgeCounter.style.display = 'flex';
        } else {
            badgeCounter.style.display = 'none';
        }
    };

    // Mark all as read button
    if (clearBtn) {
        clearBtn.addEventListener('mouseenter', playHoverSfx);
        clearBtn.addEventListener('click', () => {
            playConfirmSfx();
            notifications.forEach(n => {
                n.read = true;
            });
            logToHud("ALL INCOMING SIGNALS FLUSHED & MARKED READ.");
            saveNotifications();
        });
    }

    // -------------------------------------------------------------
    // Listening for Global Custom Notifications addition
    // -------------------------------------------------------------
    window.addEventListener('gamecore-notification-add', (e) => {
        const payload = e.detail;
        if (!payload || !payload.title) return;

        const newNoti = {
            id: 'noti-' + Date.now() + '-' + Math.floor(Math.random() * 1000),
            title: payload.title.toUpperCase(),
            message: payload.message || '',
            type: payload.type || 'info', // info, success, warning
            timestamp: Date.now(),
            read: false
        };

        notifications.unshift(newNoti); // Prepend to show at the top
        logToHud(`NEW SIGNAL COMPILED: [${newNoti.title}]`);
        saveNotifications();

        // Play Synthesizer Alert sound to grab attention
        if (typeof window.playSfx === 'function') {
            window.playSfx('confirm');
        }
    });

    // -------------------------------------------------------------
    // Initialize
    // -------------------------------------------------------------
    loadNotifications();
});
