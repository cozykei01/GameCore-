document.addEventListener('DOMContentLoaded', () => {
    // -------------------------------------------------------------
    // Mock Database Initialization (Persisted in localStorage)
    // -------------------------------------------------------------
    const defaultPlayers = [
        {
            id: 1001,
            role_id: 2,
            name: "NEO_MATRIX",
            email: "neo@gamecore.net",
            phone: "+1-555-0199",
            dob: "1999-03-31",
            gender: "Male",
            address: "Zion Main Core, Sector 9",
            image: "https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=80&h=80&q=80",
            status: "ACTIVE",
            created_at: "2025-10-12"
        },
        {
            id: 1002,
            role_id: 2,
            name: "TRINITY_SYS",
            email: "trinity@gamecore.net",
            phone: "+1-555-0182",
            dob: "1999-03-31",
            gender: "Female",
            address: "Zion Main Core, Sector 12",
            image: "https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=80&h=80&q=80",
            status: "ACTIVE",
            created_at: "2025-10-14"
        },
        {
            id: 1003,
            role_id: 2,
            name: "DECKARD_REP",
            email: "deckard@nexus9.org",
            phone: "+1-310-2019",
            dob: "1982-06-25",
            gender: "Male",
            address: "Los Angeles, Sector 2019",
            image: "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=80&h=80&q=80",
            status: "SUSPENDED",
            created_at: "2025-11-01"
        },
        {
            id: 1004,
            role_id: 2,
            name: "CYPHER_TRAITOR",
            email: "cypher@matrix.net",
            phone: "+1-555-0100",
            dob: "1999-03-31",
            gender: "Male",
            address: "Nebuchadnezzar Crew Quarters",
            image: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=80&h=80&q=80",
            status: "BANNED",
            created_at: "2025-11-05"
        },
        {
            id: 1005,
            role_id: 2,
            name: "JOHNNY_MNEMONIC",
            email: "johnny@mnemonic.com",
            phone: "+1-201-9943",
            dob: "1995-05-26",
            gender: "Male",
            address: "Newark Safe Haven",
            image: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=80&h=80&q=80",
            status: "ACTIVE",
            created_at: "2025-11-20"
        },
        {
            id: 1006,
            role_id: 2,
            name: "K_REPLICANT_9",
            email: "k@lapd.net",
            phone: "+1-310-2049",
            dob: "2049-10-06",
            gender: "Male",
            address: "Los Angeles Police Dept, Sector 4",
            image: "https://images.unsplash.com/photo-1628157582853-a796fa650a6a?auto=format&fit=crop&w=80&h=80&q=80",
            status: "SUSPENDED",
            created_at: "2025-12-01"
        }
    ];

    if (!localStorage.getItem('gss_players_db')) {
        localStorage.setItem('gss_players_db', JSON.stringify(defaultPlayers));
    }
    let players = JSON.parse(localStorage.getItem('gss_players_db'));

    // -------------------------------------------------------------
    // Pagination Variables
    // -------------------------------------------------------------
    let currentPage = 1;
    const recordsPerPage = 6;

    const playersListEl = document.getElementById('players-list');
    const searchInput = document.getElementById('player-search');
    const statusFilter = document.getElementById('player-filter-status');
    const countEl = document.getElementById('player-count');

    const modal = document.getElementById('player-modal');
    const modalForm = document.getElementById('player-form');
    const closeModalBtn = document.getElementById('close-modal-btn');
    
    // Form Inputs
    const editIdInput = document.getElementById('edit-player-id');
    const editImageInput = document.getElementById('edit-player-image');
    const editImageFileInput = document.getElementById('edit-player-image-file');
    const editAvatarImg = document.getElementById('edit-player-avatar');
    const editNameInput = document.getElementById('edit-player-name');
    const editEmailInput = document.getElementById('edit-player-email');
    const editPhoneInput = document.getElementById('edit-player-phone');
    const editDobInput = document.getElementById('edit-player-dob');
    const editGenderSelect = document.getElementById('edit-player-gender');
    const editStatusSelect = document.getElementById('edit-player-status');
    const editAddressText = document.getElementById('edit-player-address');

    // -------------------------------------------------------------
    // Render Players Table
    // -------------------------------------------------------------
    function renderPlayers() {
        const query = searchInput.value.toLowerCase().trim();
        const selectedStatus = statusFilter.value;

        const filtered = players.filter(player => {
            const matchesSearch = player.name.toLowerCase().includes(query) || 
                                  player.email.toLowerCase().includes(query) ||
                                  (player.phone && player.phone.includes(query));
            const matchesStatus = !selectedStatus || player.status === selectedStatus;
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
        const pagePlayers = filtered.slice(startIndex, endIndex);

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

        playersListEl.innerHTML = '';

        if (filtered.length === 0) {
            playersListEl.innerHTML = `<tr><td colspan="10" style="text-align: center; color: var(--text-dim); padding: 30px;">NO RECORD MATCHES SYSTEM FILTERS.</td></tr>`;
            return;
        }

        pagePlayers.forEach(player => {
            const tr = document.createElement('tr');
            
            // Status CSS class
            let statusClass = 'active';
            if (player.status === 'SUSPENDED') statusClass = 'suspended';
            else if (player.status === 'BANNED') statusClass = 'banned';

            tr.innerHTML = `
                <td style="color: var(--neon-cyan);">${player.id}</td>
                <td class="avatar-td">
                    <img class="avatar-thumbnail" src="${player.image || 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=80&h=80&q=80'}" alt="${player.name}">
                </td>
                <td class="text-glow" style="font-weight: bold;">${player.name}</td>
                <td>${player.email}</td>
                <td>${player.phone || 'N/A'}</td>
                <td>${player.gender || 'N/A'}</td>
                <td class="text-dim">${player.dob || 'N/A'}</td>
                <td style="font-size: 0.85rem; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${player.address || 'N/A'}</td>
                <td><span class="status-badge ${statusClass}">${player.status}</span></td>
                <td>
                    <div class="action-btn-group">
                        <button type="button" class="table-action-btn edit-btn" data-id="${player.id}" data-sound="hover">EDIT</button>
                        <button type="button" class="table-action-btn delete-btn" data-id="${player.id}" data-sound="hover">DELETE</button>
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
                openEditModal(player);
            });

            // Bind click to delete
            tr.querySelector('.delete-btn').addEventListener('click', () => {
                if (typeof window.playSfx === 'function') window.playSfx('warning');
                deletePlayer(player.id);
            });

            playersListEl.appendChild(tr);
        });
    }

    // -------------------------------------------------------------
    // Edit Operations
    // -------------------------------------------------------------
    function openEditModal(player) {
        editIdInput.value = player.id;
        editImageInput.value = player.image;
        editAvatarImg.src = player.image;
        editNameInput.value = player.name;
        editEmailInput.value = player.email;
        editPhoneInput.value = player.phone || '';
        editDobInput.value = player.dob || '';
        editGenderSelect.value = player.gender || 'Male';
        editStatusSelect.value = player.status;
        editAddressText.value = player.address || '';
        
        const filenameSpan = document.getElementById('edit-player-image-filename');
        if (filenameSpan) filenameSpan.textContent = "CURRENT IMAGE RETAINED";
        editImageFileInput.value = "";
        
        modal.style.display = 'flex';
        
        if (typeof window.logTerminal === 'function') {
            window.logTerminal(`ACCESSING RECORD ID: ${player.id} [${player.name}]`);
        }
    }

    function closeEditModal() {
        if (typeof window.playSfx === 'function') window.playSfx('click');
        modal.style.display = 'none';
    }

    // Handle File Upload & Base64 Conversion
    editImageFileInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) {
            const filenameSpan = document.getElementById('edit-player-image-filename');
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
        
        const id = parseInt(editIdInput.value);
        const playerIndex = players.findIndex(p => p.id === id);

        if (playerIndex !== -1) {
            players[playerIndex].image = editImageInput.value;
            players[playerIndex].name = editNameInput.value.toUpperCase();
            players[playerIndex].email = editEmailInput.value;
            players[playerIndex].phone = editPhoneInput.value;
            players[playerIndex].dob = editDobInput.value;
            players[playerIndex].gender = editGenderSelect.value;
            players[playerIndex].status = editStatusSelect.value;
            players[playerIndex].address = editAddressText.value;

            localStorage.setItem('gss_players_db', JSON.stringify(players));
            
            if (typeof window.playSfx === 'function') window.playSfx('confirm');
            if (typeof window.logTerminal === 'function') {
                window.logTerminal(`DATABASE COMMIT SUCCESS: PLAYER RECORD ID ${id} UPDATED.`);
            }

            modal.style.display = 'none';
            renderPlayers();
        }
    });

    // -------------------------------------------------------------
    // Delete Operations
    // -------------------------------------------------------------
    function deletePlayer(id) {
        const player = players.find(p => p.id === id);
        if (!player) return;

        if (confirm(`ARE YOU SURE YOU WANT TO PURGE RECORD: ID ${id} [${player.name}] FROM DATABASE?`)) {
            players = players.filter(p => p.id !== id);
            localStorage.setItem('gss_players_db', JSON.stringify(players));
            
            if (typeof window.playSfx === 'function') window.playSfx('confirm');
            if (typeof window.logTerminal === 'function') {
                window.logTerminal(`DATABASE RECORD ID: ${id} PURGED.`);
            }
            renderPlayers();
        }
    }

    // Bind event listeners for filter controls
    searchInput.addEventListener('input', () => {
        currentPage = 1;
        renderPlayers();
    });
    statusFilter.addEventListener('change', () => {
        currentPage = 1;
        renderPlayers();
    });
    closeModalBtn.addEventListener('click', closeEditModal);

    // Bind pagination button events
    const prevBtn = document.getElementById('prev-page-btn');
    const nextBtn = document.getElementById('next-page-btn');
    if (prevBtn && nextBtn) {
        prevBtn.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                renderPlayers();
            }
        });
        nextBtn.addEventListener('click', () => {
            const filteredCount = players.filter(player => {
                const query = searchInput.value.toLowerCase().trim();
                const selectedStatus = statusFilter.value;
                const matchesSearch = player.name.toLowerCase().includes(query) || 
                                      player.email.toLowerCase().includes(query) ||
                                      (player.phone && player.phone.includes(query));
                const matchesStatus = !selectedStatus || player.status === selectedStatus;
                return matchesSearch && matchesStatus;
            }).length;
            const totalPages = Math.ceil(filteredCount / recordsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                renderPlayers();
            }
        });
    }

    // Initial render
    renderPlayers();
});
