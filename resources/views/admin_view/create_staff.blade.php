@extends('layouts.admin_view.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin_view/dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin_view/players.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin_view/create_staff.css') }}">
@endpush

@section('content')
<div class="dashboard-container" style="gap: 15px; padding-top: 0;">
    <!-- Header Title -->
    <div class="dashboard-title-row" style="display: flex; align-items: center; gap: 15px; margin-bottom: 0;">
        <div class="title-indicator"></div>
        <h2 class="dashboard-title text-glow">NEW OPERATIVE REGISTRATION</h2>
    </div>

    <!-- Main Form Panel -->
    <div class="details-panel hud-panel" style="min-height: auto; padding: 35px; background: rgba(4, 22, 20, 0.85); position: relative;">
        <div class="tech-corner top-left" style="border-color: var(--neon-cyan);"></div>
        <div class="tech-corner bottom-right" style="border-color: var(--neon-cyan);"></div>

        <div class="panel-header" style="margin-bottom: 25px; border-bottom: 1px dashed var(--border-color); padding-bottom: 15px;">
            <span class="panel-title" style="color: var(--neon-cyan); font-size: 1.1rem; letter-spacing: 2px;">SECURE ENTRY PROTOCOL: ADD OPERATIVE</span>
        </div>

        <form id="create-staff-form" class="cyber-form">
            <div class="form-layout-grid">
                <!-- Left Column: Avatar & System Metadata -->
                <div class="avatar-metadata-col">
                    <div class="avatar-preview-box hud-panel">
                        <div class="tech-corner top-left"></div>
                        <div class="tech-corner bottom-right"></div>
                        <img id="staff-avatar-preview" src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=150&h=150&q=80" alt="Avatar Preview">
                    </div>
                    
                    <div style="margin-top: 15px; width: 100%;">
                        <label class="filter-label">AVATAR IMAGE</label>
                        <input type="file" id="staff-image-file" accept="image/*" style="display: none;">
                        <button type="button" class="export-btn" id="upload-staff-trigger" onclick="document.getElementById('staff-image-file').click();" style="margin-top: 5px; width: 100%; border-color: var(--neon-cyan); color: var(--neon-cyan); font-size: 0.8rem; background: rgba(0, 255, 213, 0.05); font-weight: bold; padding: 10px; display: flex; align-items: center; justify-content: center; gap: 8px;" data-sound="click">
                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="17 8 12 3 7 8"></polyline>
                                <line x1="12" y1="3" x2="12" y2="15"></line>
                            </svg>
                            SELECT IMAGE FILE
                        </button>
                        <span id="staff-image-filename" style="display: block; margin-top: 5px; font-size: 0.75rem; color: var(--text-dim); text-align: center; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">NO FILE CHOSEN</span>
                        <input type="hidden" id="staff-image" value="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=80&h=80&q=80">
                    </div>
                </div>

                <!-- Right Column: Fields Grid -->
                <div class="fields-grid-col">
                    <div class="input-group">
                        <label class="filter-label">OPERATIVE NAME // CALLSIGN</label>
                        <input type="text" id="staff-name" class="cyber-input" placeholder="E.G. JOHN_DOE" required autocomplete="off">
                    </div>

                    <div class="input-group">
                        <label class="filter-label">SECURE EMAIL ADDRESS</label>
                        <input type="email" id="staff-email" class="cyber-input" placeholder="E.G. DOE@GAMECORE.NET" required>
                    </div>

                    <div class="input-group">
                        <label class="filter-label">COMMS CHANNEL // PHONE</label>
                        <input type="text" id="staff-phone" class="cyber-input" placeholder="E.G. +1-555-0100" required>
                    </div>

                    <div class="input-group">
                        <label class="filter-label">DATE OF BIRTH</label>
                        <input type="date" id="staff-dob" class="cyber-input" required>
                    </div>

                    <div class="input-group">
                        <label class="filter-label">CLASSIFICATION // GENDER</label>
                        <div class="select-wrapper">
                            <select id="staff-gender" class="cyber-input select-field">
                                <option value="Male">MALE</option>
                                <option value="Female">FEMALE</option>
                                <option value="Non-binary">NON-BINARY</option>
                                <option value="Other">OTHER</option>
                            </select>
                        </div>
                    </div>

                    <div class="input-group">
                        <label class="filter-label">SECURITY CLEARANCE STATUS</label>
                        <div class="select-wrapper">
                            <select id="staff-status" class="cyber-input select-field">
                                <option value="ACTIVE">ACTIVE</option>
                                <option value="SUSPENDED">SUSPENDED</option>
                                <option value="BANNED">BANNED</option>
                            </select>
                        </div>
                    </div>

                    <div class="input-group full-width">
                        <label class="filter-label">OPERATIVE SECTOR // ADDRESS</label>
                        <textarea id="staff-address" rows="3" class="cyber-input textarea-field" placeholder="ENTER CODES / PHYSICAL STATION SECTOR..." required></textarea>
                    </div>
                </div>
            </div>

            <!-- Form Action Footer -->
            <div class="form-actions-footer">
                <a href="{{ url('/admin/staff') }}" class="export-btn cancel-btn" data-sound="click">
                    &lt;&lt; RETURN
                </a>
                <button type="submit" class="export-btn submit-btn" data-sound="confirm">
                    ADD RECORD &gt;&gt;
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/admin_view/create_staff.js') }}" defer></script>
@endpush
