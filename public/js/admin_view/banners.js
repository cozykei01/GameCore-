document.addEventListener('DOMContentLoaded', () => {
    // Helper to play global audio context sounds
    function triggerSfx(type) {
        if (typeof window.playSfx === 'function') {
            window.playSfx(type);
        }
    }

    // -------------------------------------------------------------
    // Canvas Default Image Generators (Premium retro scanline panels)
    // -------------------------------------------------------------
    function generateGradientImage(color1, color2, text) {
        const canvas = document.createElement('canvas');
        canvas.width = 480;
        canvas.height = 270; // 16:9 aspect ratio
        const ctx = canvas.getContext('2d');
        
        // Gradient fill
        const grad = ctx.createLinearGradient(0, 0, canvas.width, canvas.height);
        grad.addColorStop(0, color1);
        grad.addColorStop(1, color2);
        ctx.fillStyle = grad;
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        
        // Draw grid lines
        ctx.strokeStyle = 'rgba(0, 255, 213, 0.08)';
        ctx.lineWidth = 1;
        const gridSize = 20;
        for (let x = 0; x < canvas.width; x += gridSize) {
            ctx.beginPath();
            ctx.moveTo(x, 0);
            ctx.lineTo(x, canvas.height);
            ctx.stroke();
        }
        for (let y = 0; y < canvas.height; y += gridSize) {
            ctx.beginPath();
            ctx.moveTo(0, y);
            ctx.lineTo(canvas.width, y);
            ctx.stroke();
        }
        
        // Draw digital stripe details
        ctx.fillStyle = 'rgba(255, 255, 255, 0.05)';
        for (let i = 0; i < canvas.width; i += 8) {
            if (i % 24 === 0) {
                ctx.fillRect(i, 0, 4, canvas.height);
            }
        }
        
        // Add decorative HUD brackets
        ctx.strokeStyle = 'rgba(0, 255, 213, 0.3)';
        ctx.lineWidth = 2;
        const padding = 15;
        const len = 20;
        
        // Top Left Bracket
        ctx.beginPath();
        ctx.moveTo(padding, padding + len);
        ctx.lineTo(padding, padding);
        ctx.lineTo(padding + len, padding);
        ctx.stroke();
        
        // Bottom Right Bracket
        ctx.beginPath();
        ctx.moveTo(canvas.width - padding, canvas.height - padding - len);
        ctx.lineTo(canvas.width - padding, canvas.height - padding);
        ctx.lineTo(canvas.width - padding - len, canvas.height - padding);
        ctx.stroke();
        
        // Draw center HUD text
        ctx.fillStyle = 'rgba(255, 255, 255, 0.4)';
        ctx.font = "bold 28px 'Share Tech Mono', monospace";
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(text, canvas.width / 2, canvas.height / 2);
        
        return canvas.toDataURL('image/png');
    }

    // -------------------------------------------------------------
    // Mock Database Initialization (localStorage key: gss_banners_db)
    // -------------------------------------------------------------
    const defaultBanners = [
        {
            id: 1,
            title: "CYBERPUNK SPOTLIGHT",
            url: "/store/campaign-cyberpunk",
            expires: "2026-07-15T23:59",
            image: generateGradientImage('#012529', '#054a4f', 'CYBER_IMG')
        },
        {
            id: 2,
            title: "SUMMER SALE 2026",
            url: "/store/campaign-summer",
            // Dynamically set today's date for mockup expire tomorrow
            expires: new Date(Date.now() + 14 * 60 * 60 * 1000).toISOString().slice(0, 16),
            image: generateGradientImage('#3b050b', '#5e0d16', 'SALE_IMG')
        },
        {
            id: 3,
            title: "STAR CITADEL PRE-ORDER",
            url: "/store/campaign-star-citadel",
            expires: "2026-08-01T00:00",
            image: generateGradientImage('#051533', '#0d285e', 'PRE_IMG')
        }
    ];

    if (!localStorage.getItem('gss_banners_db')) {
        localStorage.setItem('gss_banners_db', JSON.stringify(defaultBanners));
    }
    let banners = JSON.parse(localStorage.getItem('gss_banners_db'));

    // -------------------------------------------------------------
    // DOM Elements
    // -------------------------------------------------------------
    const form = document.getElementById('banner-form');
    const formTitle = document.getElementById('form-panel-title');
    const editIdInput = document.getElementById('edit-banner-id');
    const titleInput = document.getElementById('banner-title');
    const urlInput = document.getElementById('banner-url');
    const expiresInput = document.getElementById('banner-expires');
    
    // File Inputs & Upload Zone
    const fileInput = document.getElementById('banner-image-file');
    const uploadZone = document.getElementById('upload-zone');
    const imagePreview = document.getElementById('banner-image-preview');
    const previewOverlay = document.getElementById('preview-overlay');
    const uploadPrompt = document.getElementById('upload-prompt');
    
    // Buttons
    const cancelEditBtn = document.getElementById('cancel-edit-btn');
    const submitBtn = document.getElementById('submit-banner-btn');
    const submitBtnText = document.getElementById('submit-btn-text');
    
    // List
    const slidersList = document.getElementById('sliders-list');
    const activeCount = document.getElementById('active-count');

    let selectedImageBase64 = null;

    // -------------------------------------------------------------
    // File Handling
    // -------------------------------------------------------------
    uploadZone.addEventListener('click', () => {
        fileInput.click();
    });

    fileInput.addEventListener('change', (e) => {
        handleFileSelect(e.target.files[0]);
    });

    // Drag and Drop
    ['dragenter', 'dragover'].forEach(eventName => {
        uploadZone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            uploadZone.classList.add('dragover');
        }, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        uploadZone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            uploadZone.classList.remove('dragover');
        }, false);
    });

    uploadZone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const files = dt.files;
        if (files.length > 0) {
            handleFileSelect(files[0]);
        }
    });

    function handleFileSelect(file) {
        if (!file || !file.type.match('image.*')) {
            alert('SYSTEM ERROR: Invalid format. Please load a diagnostic image file.');
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            selectedImageBase64 = e.target.result;
            showImagePreview(selectedImageBase64);
            triggerSfx('click');
        };
        reader.readAsDataURL(file);
    }

    function showImagePreview(base64Data) {
        imagePreview.src = base64Data;
        imagePreview.style.display = 'block';
        previewOverlay.style.display = 'flex';
        uploadPrompt.style.opacity = '0';
        uploadPrompt.style.pointerEvents = 'none';
    }

    function clearImagePreview() {
        selectedImageBase64 = null;
        imagePreview.src = '';
        imagePreview.style.display = 'none';
        previewOverlay.style.display = 'none';
        uploadPrompt.style.opacity = '1';
        uploadPrompt.style.pointerEvents = 'auto';
    }

    // -------------------------------------------------------------
    // Date & Time Utility Formatting Helpers
    // -------------------------------------------------------------
    function formatDate(date) {
        const yyyy = date.getFullYear();
        let mm = date.getMonth() + 1;
        let dd = date.getDate();
        if (mm < 10) mm = '0' + mm;
        if (dd < 10) dd = '0' + dd;
        return `${yyyy}-${mm}-${dd} ${formatTime(date)}`;
    }

    function formatTime(date) {
        let hh = date.getHours();
        let min = date.getMinutes();
        if (hh < 10) hh = '0' + hh;
        if (min < 10) min = '0' + min;
        return `${hh}:${min}`;
    }

    // -------------------------------------------------------------
    // Render Banners List
    // -------------------------------------------------------------
    function renderBanners() {
        slidersList.innerHTML = '';
        activeCount.textContent = banners.length;

        banners.forEach((item, index) => {
            const expiryDate = new Date(item.expires);
            const now = new Date();
            
            let statusText = 'ACTIVE';
            let statusClass = 'active';
            let metaText = `EXPIRES: ${formatDate(expiryDate)}`;
            
            const timeDiff = expiryDate - now;
            
            if (timeDiff <= 0) {
                statusText = 'EXPIRED';
                statusClass = 'expired';
            } else {
                // If it expires on the same calendar day
                const isToday = expiryDate.toDateString() === now.toDateString();
                if (isToday) {
                    statusText = 'EXPIRING SOON';
                    statusClass = 'expiring';
                    metaText = `EXPIRES: TODAY ${formatTime(expiryDate)}`;
                }
            }

            const sliderItem = document.createElement('div');
            sliderItem.className = 'slider-item hud-panel';
            sliderItem.innerHTML = `
                <!-- Corner tech accent lines -->
                <div class="tech-corner top-left" style="border-width: 1px 0 0 1px;"></div>
                <div class="tech-corner bottom-right" style="border-width: 0 1px 1px 0;"></div>
                
                <!-- Reordering handles -->
                <div class="slider-reorder">
                    <button class="reorder-btn move-up" ${index === 0 ? 'disabled' : ''} data-index="${index}">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5">
                            <polyline points="18 15 12 9 6 15"></polyline>
                        </svg>
                    </button>
                    <button class="reorder-btn move-down" ${index === banners.length - 1 ? 'disabled' : ''} data-index="${index}">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>
                </div>
                
                <!-- Aspect ratio Image thumbnail -->
                <div class="slider-thumbnail">
                    <img src="${item.image}" alt="${item.title}">
                    <div class="thumb-scanlines"></div>
                </div>
                
                <!-- Details -->
                <div class="slider-details">
                    <div class="slider-title-row">
                        <span class="slider-title text-glow">${item.title}</span>
                        <span class="status-badge ${statusClass}">${statusText}</span>
                    </div>
                    <div class="slider-meta text-dim">${metaText}</div>
                </div>
                
                <!-- Action Buttons -->
                <div class="slider-actions">
                    <button class="slider-action-btn edit-banner-btn" data-id="${item.id}">
                        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7m-11 1L20 4l-4-4L9 12v4z"/>
                        </svg>
                    </button>
                    <button class="slider-action-btn delete-banner-btn" data-id="${item.id}">
                        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                        </svg>
                    </button>
                </div>
            `;

            slidersList.appendChild(sliderItem);
        });

        // Attach action listeners
        document.querySelectorAll('.move-up').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const idx = parseInt(e.currentTarget.getAttribute('data-index'));
                swapBanners(idx, idx - 1);
            });
        });

        document.querySelectorAll('.move-down').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const idx = parseInt(e.currentTarget.getAttribute('data-index'));
                swapBanners(idx, idx + 1);
            });
        });

        document.querySelectorAll('.edit-banner-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const id = parseInt(e.currentTarget.getAttribute('data-id'));
                enterEditMode(id);
            });
        });

        document.querySelectorAll('.delete-banner-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const id = parseInt(e.currentTarget.getAttribute('data-id'));
                deleteBanner(id);
            });
        });

        // Add sfx bindings
        document.querySelectorAll('.slider-action-btn, .reorder-btn').forEach(btn => {
            btn.addEventListener('mouseenter', () => triggerSfx('hover'));
        });
    }

    // Swapping Banners Sequence Positions
    function swapBanners(idx1, idx2) {
        if (idx1 < 0 || idx1 >= banners.length || idx2 < 0 || idx2 >= banners.length) return;
        const temp = banners[idx1];
        banners[idx1] = banners[idx2];
        banners[idx2] = temp;

        localStorage.setItem('gss_banners_db', JSON.stringify(banners));
        renderBanners();
        triggerSfx('click');
    }

    // -------------------------------------------------------------
    // Edit Banner Flow
    // -------------------------------------------------------------
    function enterEditMode(id) {
        const item = banners.find(b => b.id === id);
        if (!item) return;

        editIdInput.value = item.id;
        titleInput.value = item.title;
        urlInput.value = item.url;
        expiresInput.value = item.expires;
        selectedImageBase64 = item.image;

        showImagePreview(item.image);

        // Change Form Visual Style to Edit Mode
        formTitle.textContent = "EDIT CAMPAIGN BANNER";
        submitBtnText.textContent = "UPDATE BANNER";
        cancelEditBtn.style.display = 'block';

        triggerSfx('click');
    }

    function exitEditMode() {
        form.reset();
        editIdInput.value = '';
        clearImagePreview();

        formTitle.textContent = "DEPLOY NEW BANNER";
        submitBtnText.textContent = "DEPLOY TO SERVER";
        cancelEditBtn.style.display = 'none';
    }

    cancelEditBtn.addEventListener('click', () => {
        exitEditMode();
        triggerSfx('click');
    });

    // -------------------------------------------------------------
    // Delete Banner Flow
    // -------------------------------------------------------------
    function deleteBanner(id) {
        const item = banners.find(b => b.id === id);
        if (!item) return;

        triggerSfx('click');
        if (confirm(`SECURITY TELEMETRY WARNING:\nAre you sure you want to purge campaign banner [${item.title}]?`)) {
            banners = banners.filter(b => b.id !== id);
            localStorage.setItem('gss_banners_db', JSON.stringify(banners));
            
            // If deleting the item currently being edited, reset form
            if (editIdInput.value === String(id)) {
                exitEditMode();
            }

            renderBanners();
            triggerSfx('confirm');
        }
    }

    // -------------------------------------------------------------
    // Form Submit (Deploy or Update)
    // -------------------------------------------------------------
    form.addEventListener('submit', (e) => {
        e.preventDefault();

        if (!selectedImageBase64) {
            alert('SYSTEM ALARM: Image data is required. Please upload or drop a campaign banner image.');
            return;
        }

        const idVal = editIdInput.value;
        const title = titleInput.value.trim().toUpperCase();
        const url = urlInput.value.trim();
        const expires = expiresInput.value;

        if (idVal) {
            // Edit Mode
            const id = parseInt(idVal);
            const index = banners.findIndex(b => b.id === id);
            if (index !== -1) {
                banners[index].title = title;
                banners[index].url = url;
                banners[index].expires = expires;
                banners[index].image = selectedImageBase64;
            }
            exitEditMode();
        } else {
            // Deploy Mode
            const nextId = banners.length > 0 ? Math.max(...banners.map(b => b.id)) + 1 : 1;
            const newBanner = {
                id: nextId,
                title: title,
                url: url,
                expires: expires,
                image: selectedImageBase64
            };
            banners.push(newBanner);
            form.reset();
            clearImagePreview();
        }

        localStorage.setItem('gss_banners_db', JSON.stringify(banners));
        renderBanners();
        triggerSfx('confirm');
    });

    // Hover SFX bindings for general elements
    document.querySelectorAll('.table-action-btn, .deploy-btn, .cancel-deploy-btn, .upload-zone').forEach(el => {
        el.addEventListener('mouseenter', () => triggerSfx('hover'));
    });

    // -------------------------------------------------------------
    // Initialize Draw
    // -------------------------------------------------------------
    renderBanners();
});
