document.addEventListener('DOMContentLoaded', () => {
    // -------------------------------------------------------------
    // Mock Database Initialization (Persisted in localStorage)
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

    // -------------------------------------------------------------
    // Pagination Variables
    // -------------------------------------------------------------
    let currentPage = 1;
    const recordsPerPage = 6;

    const staffListEl = document.getElementById('staff-list');
    const searchInput = document.getElementById('staff-search');
    const statusFilter = document.getElementById('staff-filter-status');
    const countEl = document.getElementById('staff-count');

    const modal = document.getElementById('staff-modal');
    const modalForm = document.getElementById('staff-form');
    const modalTitle = document.getElementById('modal-title');
    const closeModalBtn = document.getElementById('close-modal-btn');

    // Form Inputs
    const editIdInput = document.getElementById('edit-staff-id');
    const editImageInput = document.getElementById('edit-staff-image');
    const editImageFileInput = document.getElementById('edit-staff-image-file');
    const editAvatarImg = document.getElementById('edit-staff-avatar');
    const editNameInput = document.getElementById('edit-staff-name');
    const editEmailInput = document.getElementById('edit-staff-email');
    const editPhoneInput = document.getElementById('edit-staff-phone');
    const editDobInput = document.getElementById('edit-staff-dob');
    const editGenderSelect = document.getElementById('edit-staff-gender');
    const editStatusSelect = document.getElementById('edit-staff-status');
    const editAddressText = document.getElementById('edit-staff-address');

    // -------------------------------------------------------------
    // Render Staff Table
    // -------------------------------------------------------------
    function renderStaff() {
        const query = searchInput.value.toLowerCase().trim();
        const selectedStatus = statusFilter.value;

        const filtered = staffList.filter(member => {
            const matchesSearch = member.name.toLowerCase().includes(query) || 
                                  member.email.toLowerCase().includes(query) ||
                                  (member.phone && member.phone.includes(query));
            const matchesStatus = !selectedStatus || member.status === selectedStatus;
            return matchesSearch && matchesStatus;
        });

        countEl.textContent = filtered.length;

        // Pagination calculations
        const totalPages = Math.ceil(filtered.length / recordsPerPage) || 1;
        if (currentPage > totalPages) {
            currentPage = totalPages;
        }

        const startIndex = (currentPage - 1) * recordsPerPage;
        const endIndex = startIndex + recordsPerPage;
        const pageStaff = filtered.slice(startIndex, endIndex);

        // Update pagination buttons status and labels
        const prevBtn = document.getElementById('prev-page-btn');
        const nextBtn = document.getElementById('next-page-btn');
        const paginationInfo = document.getElementById('pagination-info');
        const paginationRow = document.querySelector('.table-pagination-row');

        if (paginationRow) {
            if (filtered.length > recordsPerPage) {
                paginationRow.style.display = 'flex';
            } else {
                paginationRow.style.display = 'none';
            }
        }

        if (prevBtn && nextBtn && paginationInfo) {
            prevBtn.disabled = (currentPage === 1);
            nextBtn.disabled = (currentPage === totalPages);

            const displayStart = filtered.length === 0 ? 0 : startIndex + 1;
            const displayEnd = Math.min(endIndex, filtered.length);
            paginationInfo.textContent = `${displayStart}-${displayEnd} OF ${filtered.length}`;
        }

        staffListEl.innerHTML = '';

        if (filtered.length === 0) {
            staffListEl.innerHTML = `<tr><td colspan="10" style="text-align: center; color: var(--text-dim); padding: 30px;">NO RECORD MATCHES SYSTEM FILTERS.</td></tr>`;
            return;
        }

        pageStaff.forEach(member => {
            const tr = document.createElement('tr');
            
            // Status CSS class
            let statusClass = 'active';
            if (member.status === 'SUSPENDED') statusClass = 'suspended';
            else if (member.status === 'BANNED') statusClass = 'banned';

            tr.innerHTML = `
                <td style="color: var(--neon-cyan);">${member.id}</td>
                <td class="avatar-td">
                    <img class="avatar-thumbnail" src="${member.image || 'https://images.unsplash.com/photo-1570295999919-56ceb5ecca61?auto=format&fit=crop&w=80&h=80&q=80'}" alt="${member.name}">
                </td>
                <td class="text-glow" style="font-weight: bold;">${member.name}</td>
                <td>${member.email}</td>
                <td>${member.phone || 'N/A'}</td>
                <td>${member.gender || 'N/A'}</td>
                <td class="text-dim">${member.dob || 'N/A'}</td>
                <td style="font-size: 0.85rem; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${member.address || 'N/A'}</td>
                <td><span class="status-badge ${statusClass}">${member.status}</span></td>
                <td>
                    <div class="action-btn-group">
                        <button type="button" class="table-action-btn edit-btn" data-id="${member.id}" data-sound="hover">EDIT</button>
                        <button type="button" class="table-action-btn delete-btn" data-id="${member.id}" data-sound="hover">DELETE</button>
                    </div>
                </td>
            `;

            // Bind sound hover to action buttons
            tr.querySelectorAll('[data-sound="hover"]').forEach(el => {
                el.addEventListener('mouseenter', () => {
                    if (typeof window.playSfx === 'function') window.playSfx('hover');
                });
            });

            // Bind click to edit
            tr.querySelector('.edit-btn').addEventListener('click', () => {
                if (typeof window.playSfx === 'function') window.playSfx('click');
                openEditModal(member);
            });

            // Bind click to delete
            tr.querySelector('.delete-btn').addEventListener('click', () => {
                if (typeof window.playSfx === 'function') window.playSfx('warning');
                deleteStaff(member.id);
            });

            staffListEl.appendChild(tr);
        });
    }

    // -------------------------------------------------------------
    // Edit Operations
    // -------------------------------------------------------------
    function openEditModal(member) {
        modalTitle.textContent = "EDIT STAFF RECORD";
        editIdInput.value = member.id;
        editImageInput.value = member.image;
        editAvatarImg.src = member.image;
        editNameInput.value = member.name;
        editEmailInput.value = member.email;
        editPhoneInput.value = member.phone || '';
        editDobInput.value = member.dob || '';
        editGenderSelect.value = member.gender || 'Male';
        editStatusSelect.value = member.status;
        editAddressText.value = member.address || '';
        
        const filenameSpan = document.getElementById('edit-staff-image-filename');
        if (filenameSpan) filenameSpan.textContent = "CURRENT IMAGE RETAINED";
        editImageFileInput.value = "";
        
        modal.style.display = 'flex';
        
        if (typeof window.logTerminal === 'function') {
            window.logTerminal(`ACCESSING STAFF RECORD ID: ${member.id} [${member.name}]`);
        }
    }

    // Bind event listeners
    searchInput.addEventListener('input', () => {
        currentPage = 1;
        renderStaff();
    });
    statusFilter.addEventListener('change', () => {
        currentPage = 1;
        renderStaff();
    });
    closeModalBtn.addEventListener('click', () => {
        if (typeof window.playSfx === 'function') window.playSfx('click');
        modal.style.display = 'none';
    });

    // Handle File Upload & Base64 Conversion
    editImageFileInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) {
            const filenameSpan = document.getElementById('edit-staff-image-filename');
            if (filenameSpan) filenameSpan.textContent = file.name.toUpperCase();

            const reader = new FileReader();
            reader.onload = function(evt) {
                editAvatarImg.src = evt.target.result;
                editImageInput.value = evt.target.result; // Set base64 string
                if (typeof window.playSfx === 'function') window.playSfx('click');
            };
            reader.readAsDataURL(file);
        }
    });

    modalForm.addEventListener('submit', (e) => {
        e.preventDefault();
        
        const idVal = editIdInput.value;
        const id = parseInt(idVal);
        const staffIndex = staffList.findIndex(s => s.id === id);

        if (staffIndex !== -1) {
            staffList[staffIndex].image = editImageInput.value;
            staffList[staffIndex].name = editNameInput.value.toUpperCase();
            staffList[staffIndex].email = editEmailInput.value;
            staffList[staffIndex].phone = editPhoneInput.value;
            staffList[staffIndex].dob = editDobInput.value;
            staffList[staffIndex].gender = editGenderSelect.value;
            staffList[staffIndex].status = editStatusSelect.value;
            staffList[staffIndex].address = editAddressText.value;

            localStorage.setItem('gss_staff_db', JSON.stringify(staffList));
            
            if (typeof window.playSfx === 'function') window.playSfx('confirm');
            if (typeof window.logTerminal === 'function') {
                window.logTerminal(`DATABASE COMMIT SUCCESS: STAFF RECORD ID ${id} UPDATED.`);
            }
        }

        modal.style.display = 'none';
        renderStaff();
    });

    // -------------------------------------------------------------
    // Delete Operations
    // -------------------------------------------------------------
    function deleteStaff(id) {
        const member = staffList.find(s => s.id === id);
        if (!member) return;

        if (confirm(`ARE YOU SURE YOU WANT TO PURGE STAFF RECORD: ID ${id} [${member.name}]?`)) {
            staffList = staffList.filter(s => s.id !== id);
            localStorage.setItem('gss_staff_db', JSON.stringify(staffList));
            
            if (typeof window.playSfx === 'function') window.playSfx('confirm');
            if (typeof window.logTerminal === 'function') {
                window.logTerminal(`STAFF RECORD ID: ${id} DELETED FROM REGISTRY.`);
            }
            renderStaff();
        }
    }

    // Bind pagination button events
    const prevBtn = document.getElementById('prev-page-btn');
    const nextBtn = document.getElementById('next-page-btn');
    if (prevBtn && nextBtn) {
        prevBtn.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                renderStaff();
            }
        });
        nextBtn.addEventListener('click', () => {
            const filteredCount = staffList.filter(member => {
                const query = searchInput.value.toLowerCase().trim();
                const selectedStatus = statusFilter.value;
                const matchesSearch = member.name.toLowerCase().includes(query) || 
                                      member.email.toLowerCase().includes(query) ||
                                      (member.phone && member.phone.includes(query));
                const matchesStatus = !selectedStatus || member.status === selectedStatus;
                return matchesSearch && matchesStatus;
            }).length;
            const totalPages = Math.ceil(filteredCount / recordsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                renderStaff();
            }
        });
    }

    // Initial render
    renderStaff();
});
