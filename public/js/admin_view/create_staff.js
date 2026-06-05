document.addEventListener('DOMContentLoaded', () => {
    // -------------------------------------------------------------
    // Mock Database Initialization & Fallbacks
    // -------------------------------------------------------------
    const defaultStaff = [
        {
            id: 2001,
            role_id: 1,
            name: "HOST_OPERATOR",
            email: "host@gamecore.net",
            phone: "+1-555-9000",
            dob: "1985-05-15",
            gender: "Male",
            address: "Zion Command Deck, Room 1",
            image: "https://images.unsplash.com/photo-1570295999919-56ceb5ecca61?auto=format&fit=crop&w=80&h=80&q=80",
            status: "ACTIVE",
            created_at: "2025-01-10"
        },
        {
            id: 2002,
            role_id: 1,
            name: "SYS_ADMIN_ALPHA",
            email: "alpha@gamecore.net",
            phone: "+1-555-9001",
            dob: "1990-08-20",
            gender: "Male",
            address: "Zion Command Deck, Room 4",
            image: "https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=80&h=80&q=80",
            status: "ACTIVE",
            created_at: "2025-01-15"
        },
        {
            id: 2003,
            role_id: 1,
            name: "TECH_SUPPORT_OMEGA",
            email: "omega@gamecore.net",
            phone: "+1-555-9002",
            dob: "1992-12-10",
            gender: "Female",
            address: "Zion Comms Hub, Room 10",
            image: "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=80&h=80&q=80",
            status: "ACTIVE",
            created_at: "2025-02-01"
        },
        {
            id: 2004,
            role_id: 1,
            name: "FINANCE_OFFICER",
            email: "finance@gamecore.net",
            phone: "+1-555-9003",
            dob: "1988-02-14",
            gender: "Female",
            address: "Zion Commerce Sector, Room A",
            image: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=80&h=80&q=80",
            status: "SUSPENDED",
            created_at: "2025-02-10"
        }
    ];

    if (!localStorage.getItem('gss_staff_db')) {
        localStorage.setItem('gss_staff_db', JSON.stringify(defaultStaff));
    }

    let staffList = JSON.parse(localStorage.getItem('gss_staff_db'));

    // DOM Elements
    const form = document.getElementById('create-staff-form');
    const imageInput = document.getElementById('staff-image');
    const imageFileInput = document.getElementById('staff-image-file');
    const avatarPreview = document.getElementById('staff-avatar-preview');
    const nameInput = document.getElementById('staff-name');
    const emailInput = document.getElementById('staff-email');
    const phoneInput = document.getElementById('staff-phone');
    const dobInput = document.getElementById('staff-dob');
    const genderSelect = document.getElementById('staff-gender');
    const statusSelect = document.getElementById('staff-status');
    const addressText = document.getElementById('staff-address');

    // Handle File Upload & Base64 Conversion
    imageFileInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) {
            const filenameSpan = document.getElementById('staff-image-filename');
            if (filenameSpan) filenameSpan.textContent = file.name.toUpperCase();

            const reader = new FileReader();
            reader.onload = function(evt) {
                avatarPreview.src = evt.target.result;
                imageInput.value = evt.target.result; // Set base64 string
                if (typeof window.playSfx === 'function') window.playSfx('click');
                if (typeof window.logTerminal === 'function') {
                    window.logTerminal("AVATAR UPLOAD SUCCESS: LOCAL IMAGE PROTOCOL INJECTED.");
                }
            };
            reader.readAsDataURL(file);
        }
    });

    // Sound Hover for Form Inputs & Buttons
    const interactiveElements = form.querySelectorAll('input, select, textarea, .export-btn');
    interactiveElements.forEach(el => {
        el.addEventListener('mouseenter', () => {
            if (typeof window.playSfx === 'function') {
                window.playSfx('hover');
            }
        });
    });

    // Handle Form Submission
    form.addEventListener('submit', (e) => {
        e.preventDefault();

        // Calculate sequential next ID
        const nextId = staffList.length > 0 ? Math.max(...staffList.map(s => s.id)) + 1 : 2001;

        // Construct new staff operative record
        const newMember = {
            id: nextId,
            role_id: 1,
            name: nameInput.value.trim().toUpperCase(),
            email: emailInput.value.trim(),
            phone: phoneInput.value.trim(),
            dob: dobInput.value,
            gender: genderSelect.value,
            address: addressText.value.trim(),
            image: imageInput.value.trim() || 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=80&h=80&q=80',
            status: statusSelect.value,
            created_at: new Date().toISOString().split('T')[0]
        };

        // Push and Save to LocalStorage
        staffList.push(newMember);
        localStorage.setItem('gss_staff_db', JSON.stringify(staffList));

        // UI Feedback SFX & Console HUD logs
        if (typeof window.playSfx === 'function') {
            window.playSfx('confirm');
        }
        if (typeof window.logTerminal === 'function') {
            window.logTerminal(`DATABASE INSERT SUCCESS: OPERATIVE RECORD ID ${nextId} COMMITTED.`);
        }

        // Delay redirect slightly to allow the SFX to initiate
        setTimeout(() => {
            window.location.href = '/admin/staff';
        }, 150);
    });

    // Log load status
    if (typeof window.logTerminal === 'function') {
        window.logTerminal("INITIALIZING OPERATIVE ENTRY PROTOCOL...");
    }
});
