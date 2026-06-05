@extends('layouts.admin_view.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin_view/dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin_view/players.css') }}">
@endpush

@section('content')
<div class="dashboard-container">
    <!-- Header Title -->
    <div class="dashboard-title-row" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div class="title-indicator"></div>
            <h2 class="dashboard-title text-glow">STAFF REGISTRY</h2>
        </div>
        <a href="{{ url('/admin/staff/create') }}" class="export-btn" id="add-staff-btn" style="text-decoration: none; display: inline-flex; align-items: center; justify-content: center; border-color: var(--neon-green); color: var(--neon-green); background: rgba(57, 255, 20, 0.08); font-weight: bold; font-size: 0.85rem; padding: 10px 20px; box-shadow: 0 0 10px rgba(57, 255, 20, 0.15);" data-sound="click">
            + ADD NEW STAFF
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="details-panel hud-panel" style="min-height: auto; padding: 15px 20px; margin-bottom: 5px;">
        <div class="tech-corner top-left"></div>
        <div class="tech-corner bottom-right"></div>
        <div class="filter-row" style="display: flex; gap: 15px; align-items: center; justify-content: space-between; flex-wrap: wrap;">
            <div style="display: flex; gap: 15px; align-items: center; flex: 1;">
                <div class="searchbar-container hud-panel" style="position: relative; flex: 1; min-width: 250px;">
                    <div class="tech-corner top-left"></div>
                    <div class="tech-corner bottom-right"></div>
                    <input type="text" id="staff-search" placeholder="SEARCH OPERATOR NAME OR EMAIL..." style="width: 100%; background: transparent; border: none; padding: 10px 15px; color: var(--text-color); font-family: 'Share Tech Mono', monospace; font-size: 0.9rem;" aria-label="Search Staff">
                </div>
                <div class="select-wrapper" style="width: 180px; position: relative;">
                    <select id="staff-filter-status" style="width: 100%; background: rgba(4, 22, 20, 0.8); border: 1px solid var(--border-color); color: var(--text-color); padding: 8px 12px; font-family: 'Share Tech Mono', monospace; font-size: 0.85rem; appearance: none; -webkit-appearance: none;">
                        <option value="">ALL STATUSES</option>
                        <option value="ACTIVE">ACTIVE</option>
                        <option value="SUSPENDED">SUSPENDED</option>
                        <option value="BANNED">BANNED</option>
                    </select>
                </div>
            </div>
            <div>
                <span class="text-dim" style="font-size: 0.85rem; font-family: 'Share Tech Mono', monospace;">DATABASE RECORD COUNT: <span id="staff-count" class="text-glow" style="color: var(--neon-cyan);">4</span></span>
            </div>
        </div>
    </div>

    <!-- Staff Table -->
    <div class="details-panel hud-panel" style="height: auto; min-height: 480px;">
        <div class="tech-corner top-left"></div>
        <div class="tech-corner bottom-right"></div>
        
        <div class="panel-header">
            <span class="panel-title">SYSTEM OPERATORS DIRECTORY</span>
        </div>

        <div class="transactions-table-wrapper">
            <table class="transactions-table" id="staff-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>AVATAR</th>
                        <th>NAME // CALLSIGN</th>
                        <th>EMAIL</th>
                        <th>PHONE</th>
                        <th>GENDER</th>
                        <th>DOB</th>
                        <th>ADDRESS</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody id="staff-list">
                    <!-- Loaded dynamically via js -->
                </tbody>
            </table>
        </div>

        <!-- Table Pagination Controls -->
        <div class="table-pagination-row" style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px; padding-top: 15px; border-top: 1px dashed var(--border-color); font-family: 'Share Tech Mono', monospace; font-size: 0.85rem;">
            <span class="text-dim">SHOWING <span id="pagination-info" class="text-glow" style="color: var(--neon-cyan);">1-4 OF 4</span> RECORDS</span>
            <div style="display: flex; gap: 8px;">
                <button type="button" class="table-action-btn" id="prev-page-btn" data-sound="click">&lt;&lt; PREV</button>
                <button type="button" class="table-action-btn" id="next-page-btn" data-sound="click">NEXT &gt;&gt;</button>
            </div>
        </div>
    </div>
</div>

<!-- Staff Details / Edit / Create Modal -->
<div id="staff-modal" class="modal-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.85); z-index: 1000; justify-content: center; align-items: center; backdrop-filter: blur(4px);">
    <div class="hud-panel" style="width: 650px; padding: 30px; background: #041614; border: 1px solid var(--neon-cyan); box-shadow: 0 0 20px var(--neon-cyan-mute); position: relative;">
        <div class="tech-corner top-left" style="border-color: var(--neon-cyan);"></div>
        <div class="tech-corner bottom-right" style="border-color: var(--neon-cyan);"></div>
        
        <div class="panel-header" style="margin-bottom: 20px;">
            <span class="panel-title" id="modal-title" style="color: var(--neon-cyan); font-size: 1.3rem;">ADD NEW STAFF RECORD</span>
            <button type="button" class="export-btn" id="close-modal-btn" style="border-color: var(--neon-cyan); color: var(--neon-cyan);">CLOSE // RETURN</button>
        </div>

        <form id="staff-form" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
            <input type="hidden" id="edit-staff-id">
            
            <div style="grid-column: span 2; display: flex; gap: 15px; align-items: center; margin-bottom: 10px;">
                <div style="width: 80px; height: 80px; border: 1px dashed var(--border-color); display: flex; justify-content: center; align-items: center; position: relative; overflow: hidden; background: rgba(0,0,0,0.5);">
                    <img id="edit-staff-avatar" src="" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="flex: 1;">
                    <label class="filter-label" style="display: block; margin-bottom: 5px;">AVATAR IMAGE</label>
                    <input type="file" id="edit-staff-image-file" accept="image/*" style="display: none;">
                    <button type="button" class="export-btn" id="upload-edit-staff-trigger" onclick="document.getElementById('edit-staff-image-file').click();" style="width: 100%; border-color: var(--neon-cyan); color: var(--neon-cyan); font-size: 0.8rem; background: rgba(0, 255, 213, 0.05); font-weight: bold; padding: 10px; display: flex; align-items: center; justify-content: center; gap: 8px;" data-sound="click">
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="17 8 12 3 7 8"></polyline>
                            <line x1="12" y1="3" x2="12" y2="15"></line>
                        </svg>
                        SELECT IMAGE FILE
                    </button>
                    <span id="edit-staff-image-filename" style="display: block; margin-top: 5px; font-size: 0.75rem; color: var(--text-dim); overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">CURRENT IMAGE RETAINED</span>
                    <input type="hidden" id="edit-staff-image">
                </div>
            </div>

            <div>
                <label class="filter-label" style="display: block; margin-bottom: 5px;">STAFF NAME</label>
                <input type="text" id="edit-staff-name" style="width: 100%; background: rgba(0,0,0,0.4); border: 1px solid var(--border-color); padding: 8px; color: var(--text-color); font-family: 'Share Tech Mono', monospace;" required>
            </div>

            <div>
                <label class="filter-label" style="display: block; margin-bottom: 5px;">EMAIL ADDRESS</label>
                <input type="email" id="edit-staff-email" style="width: 100%; background: rgba(0,0,0,0.4); border: 1px solid var(--border-color); padding: 8px; color: var(--text-color); font-family: 'Share Tech Mono', monospace;" required>
            </div>

            <div>
                <label class="filter-label" style="display: block; margin-bottom: 5px;">PHONE NUMBER</label>
                <input type="text" id="edit-staff-phone" style="width: 100%; background: rgba(0,0,0,0.4); border: 1px solid var(--border-color); padding: 8px; color: var(--text-color); font-family: 'Share Tech Mono', monospace;" required>
            </div>

            <div>
                <label class="filter-label" style="display: block; margin-bottom: 5px;">DATE OF BIRTH</label>
                <input type="date" id="edit-staff-dob" style="width: 100%; background: rgba(0,0,0,0.4); border: 1px solid var(--border-color); padding: 8px; color: var(--text-color); font-family: 'Share Tech Mono', monospace;" required>
            </div>

            <div>
                <label class="filter-label" style="display: block; margin-bottom: 5px;">CLASSIFICATION // GENDER</label>
                <div class="select-wrapper">
                    <select id="edit-staff-gender" style="width: 100%; background: rgba(0,0,0,0.4); border: 1px solid var(--border-color); padding: 8px; color: var(--text-color); font-family: 'Share Tech Mono', monospace;">
                        <option value="Male">MALE</option>
                        <option value="Female">FEMALE</option>
                        <option value="Non-binary">NON-BINARY</option>
                        <option value="Other">OTHER</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="filter-label" style="display: block; margin-bottom: 5px;">CLEARANCE // STATUS</label>
                <div class="select-wrapper">
                    <select id="edit-staff-status" style="width: 100%; background: rgba(0,0,0,0.4); border: 1px solid var(--border-color); padding: 8px; color: var(--text-color); font-family: 'Share Tech Mono', monospace;">
                        <option value="ACTIVE">ACTIVE</option>
                        <option value="SUSPENDED">SUSPENDED</option>
                        <option value="BANNED">BANNED</option>
                    </select>
                </div>
            </div>

            <div style="grid-column: span 2;">
                <label class="filter-label" style="display: block; margin-bottom: 5px;">OPERATIVE SECTOR // ADDRESS</label>
                <textarea id="edit-staff-address" rows="2" style="width: 100%; background: rgba(0,0,0,0.4); border: 1px solid var(--border-color); padding: 8px; color: var(--text-color); font-family: 'Share Tech Mono', monospace; resize: none;" required></textarea>
            </div>

            <div style="grid-column: span 2; display: flex; justify-content: flex-end; gap: 10px; margin-top: 15px;">
                <button type="submit" class="export-btn" style="border-color: var(--neon-cyan); color: var(--neon-cyan); background: rgba(0, 255, 213, 0.15); font-weight: bold;">SAVE SYSTEM RECORD</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/admin_view/staff.js') }}" defer></script>
@endpush
