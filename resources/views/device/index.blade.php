@extends('layouts.app')

@section('title', 'Data Device')

@section('content')

<style>
    /* ===== PAGE-SPECIFIC OVERRIDES ===== */
    .device-page-header {
        border-bottom: 2px solid var(--border);
        padding-bottom: 1.5rem;
        margin-bottom: 2rem;
    }

    .device-page-title {
        font-size: 2rem;
        font-weight: 800;
        letter-spacing: -0.03em;
        margin: 0;
    }

    .device-page-subtitle {
        color: var(--text-muted);
        font-size: 0.95rem;
        margin-top: 0.25rem;
    }

    .device-alert {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.875rem 1.25rem;
        margin-bottom: 1.5rem;
        background: var(--surface-alt);
        border: 1px solid var(--border);
        border-left: 4px solid var(--border);
        font-size: 0.875rem;
        font-weight: 500;
    }

    .device-table-card {
        border: 1px solid var(--border);
        background: var(--surface);
        margin-bottom: 2rem;
    }

    .device-table-head {
        padding: 1rem 1.5rem;
        border-bottom: 2px solid var(--border);
        background: var(--surface-alt);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .device-table-label {
        font-family: var(--font-mono);
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .device-empty {
        padding: 4rem 2rem;
        text-align: center;
    }

    .device-empty-icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 1.5rem;
        border: 2px solid var(--border-light);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .device-empty-text {
        color: var(--text-muted);
        font-size: 0.95rem;
        margin-bottom: 1.5rem;
    }

    /* Action buttons dalam tabel */
    .device-actions {
        display: inline-flex;
        gap: 0.5rem;
        justify-content: flex-end;
    }

    .device-btn-edit {
        padding: 0.4rem 0.875rem;
        background: var(--bg);
        color: var(--text);
        border: 1px solid var(--border);
        font-family: var(--font-main);
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .device-btn-edit:hover {
        background: var(--text);
        color: var(--bg);
        transform: translate(-2px, -2px);
        box-shadow: 3px 3px 0 var(--border);
    }

    .device-btn-delete {
        padding: 0.4rem 0.875rem;
        background: var(--bg);
        color: var(--text);
        border: 1px solid var(--border);
        font-family: var(--font-main);
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .device-btn-delete:hover {
        background: var(--text);
        color: var(--bg);
        transform: translate(-2px, -2px);
        box-shadow: 3px 3px 0 var(--border);
    }

    /* Header buttons */
    .device-btn-home {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.625rem 1.125rem;
        background: var(--bg);
        color: var(--text);
        border: 1px solid var(--border);
        font-family: var(--font-main);
        font-size: 0.8125rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .device-btn-home:hover {
        background: var(--surface-alt);
        transform: translate(-2px, -2px);
        box-shadow: 3px 3px 0 var(--border);
    }

    .device-btn-add {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.625rem 1.125rem;
        background: var(--text);
        color: var(--bg);
        border: 1px solid var(--border);
        font-family: var(--font-main);
        font-size: 0.8125rem;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .device-btn-add:hover {
        background: var(--bg);
        color: var(--text);
        transform: translate(-2px, -2px);
        box-shadow: 3px 3px 0 var(--border);
    }

    /* Data cell styling */
    .device-serial {
        font-family: var(--font-mono);
        font-weight: 600;
        color: var(--text);
        background: var(--surface-alt);
        padding: 0.25rem 0.625rem;
        border: 1px solid var(--border-light);
        display: inline-block;
        font-size: 0.875rem;
    }

    .device-topic {
        font-weight: 500;
        color: var(--text);
        font-size: 0.9375rem;
    }

    .device-date {
        font-family: var(--font-mono);
        color: var(--text-muted);
        font-size: 0.8125rem;
    }

    /* Pagination */
    .device-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 1rem;
        border-top: 1px solid var(--border-light);
    }

    .device-pagination-info {
        font-family: var(--font-mono);
        font-size: 0.8125rem;
        color: var(--text-muted);
    }

    /* Override pagination links dari Laravel */
    .device-pagination nav svg {
        width: 20px;
        height: 20px;
    }

    .device-pagination nav > div {
        display: flex;
        gap: 0.25rem;
    }

    .device-pagination nav a,
    .device-pagination nav span {
        padding: 0.5rem 0.75rem;
        border: 1px solid var(--border);
        font-family: var(--font-mono);
        font-size: 0.75rem;
        font-weight: 600;
        text-decoration: none;
        color: var(--text);
        background: var(--bg);
        transition: all 0.2s ease;
    }

    .device-pagination nav a:hover {
        background: var(--text);
        color: var(--bg);
    }

    .device-pagination nav span[aria-current="page"] {
        background: var(--text);
        color: var(--bg);
    }

    /* ===== MODAL STYLES ===== */
    .device-modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.6);
        z-index: 1000;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        animation: fadeIn 0.2s ease;
    }

    .device-modal-overlay.active {
        display: flex;
    }

    .device-modal {
        background: var(--surface);
        border: 2px solid var(--border);
        max-width: 560px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        position: relative;
        animation: slideUp 0.3s ease;
    }

    .device-modal-header {
        padding: 1.5rem 2rem;
        border-bottom: 2px solid var(--border);
        background: var(--surface-alt);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .device-modal-title {
        font-size: 1.25rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0;
    }

    .device-modal-close {
        width: 32px;
        height: 32px;
        background: var(--bg);
        border: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 1.25rem;
        line-height: 1;
        color: var(--text);
    }

    .device-modal-close:hover {
        background: var(--text);
        color: var(--bg);
        transform: translate(-2px, -2px);
        box-shadow: 3px 3px 0 var(--border);
    }

    .device-modal-body {
        padding: 2rem;
    }

    .device-field {
        margin-bottom: 1.75rem;
    }

    .device-field:last-of-type {
        margin-bottom: 0;
    }

    .device-field-label {
        display: block;
        font-family: var(--font-mono);
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--text);
        margin-bottom: 0.625rem;
    }

    .device-field-label .required {
        color: var(--text);
        margin-left: 0.25rem;
    }

    .device-field-input {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 1px solid var(--border);
        background: var(--bg);
        color: var(--text);
        font-family: var(--font-main);
        font-size: 0.9375rem;
        transition: all 0.2s ease;
        border-radius: 0;
    }

    .device-field-input:focus {
        outline: none;
        background: var(--surface-alt);
        border-color: var(--border);
        box-shadow: 4px 4px 0 var(--border);
        transform: translate(-2px, -2px);
    }

    .device-field-input::placeholder {
        color: var(--text-muted);
    }

    .device-field-input.is-invalid {
        border-color: var(--text);
        background: var(--surface-alt);
    }

    .device-field-error {
        margin-top: 0.5rem;
        font-size: 0.8125rem;
        color: var(--text);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    .device-field-error::before {
        content: "⚠";
        font-size: 0.875rem;
    }

    .device-modal-footer {
        display: flex;
        gap: 0.75rem;
        padding: 1.5rem 2rem;
        border-top: 2px solid var(--border);
        background: var(--surface-alt);
    }

    .device-btn-cancel {
        flex: 1;
        padding: 0.875rem 1.5rem;
        background: var(--bg);
        color: var(--text);
        border: 1px solid var(--border);
        font-family: var(--font-main);
        font-size: 0.8125rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: center;
    }

    .device-btn-cancel:hover {
        background: var(--surface);
        transform: translate(-2px, -2px);
        box-shadow: 3px 3px 0 var(--border);
    }

    .device-btn-submit {
        flex: 1;
        padding: 0.875rem 1.5rem;
        background: var(--text);
        color: var(--bg);
        border: 1px solid var(--border);
        font-family: var(--font-main);
        font-size: 0.8125rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .device-btn-submit:hover {
        background: var(--bg);
        color: var(--text);
        transform: translate(-2px, -2px);
        box-shadow: 3px 3px 0 var(--border);
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes slideUp {
        from { 
            opacity: 0;
            transform: translateY(20px);
        }
        to { 
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 640px) {
        .device-page-header .d-flex {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 1rem;
        }
        .device-actions {
            flex-direction: column;
            width: 100%;
        }
        .device-btn-edit, .device-btn-delete {
            width: 100%;
            text-align: center;
        }
        .device-modal-body {
            padding: 1.5rem;
        }
        .device-modal-footer {
            flex-direction: column;
            padding: 1.5rem;
        }
    }
</style>

<!-- =========================================
     PAGE HEADER
     ========================================= -->
<div class="device-page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="device-page-title">Data Device</h1>
            <p class="device-page-subtitle">Kelola dan pantau seluruh perangkat IoT Anda</p>
        </div>
        <div class="d-flex gap-2">
            <a href="/" class="device-btn-home">← Home</a>
            <button type="button" class="device-btn-add" onclick="openCreateModal()">
                + Tambah Device
            </button>
        </div>
    </div>
</div>

<!-- =========================================
     ALERT SUCCESS
     ========================================= -->
@if(session('success'))
    <div class="device-alert">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink: 0;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
        </svg>
        <span>{{ session('success') }}</span>
    </div>
@endif

<!-- =========================================
     DEVICE TABLE CARD
     ========================================= -->
<article class="device-table-card">
    
    <div class="device-table-head">
        <span class="device-table-label">Daftar Perangkat</span>
        <span class="device-table-label" style="color: var(--text-muted); font-weight: 500;">
            {{ $devices->count() }} Total
        </span>
    </div>
    
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th class="table-header">Serial Number</th>
                    <th class="table-header">Topic</th>
                    <th class="table-header">Dibuat</th>
                    <th class="table-header">Diupdate</th>
                    <th class="table-header" style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($devices as $device)
                <tr>
                    <!-- Serial Number -->
                    <td class="table-cell">
                        <span class="device-serial">{{ $device->serial_number }}</span>
                    </td>
                    
                    <!-- Topic -->
                    <td class="table-cell">
                        <span class="device-topic">{{ $device->topic }}</span>
                    </td>
                    
                    <!-- Created At -->
                    <td class="table-cell">
                        <span class="device-date">
                            {{ $device->created_at ? $device->created_at->format('d M Y, H:i') : '-' }}
                        </span>
                    </td>
                    
                    <!-- Updated At -->
                    <td class="table-cell">
                        <span class="device-date">
                            {{ $device->updated_at ? $device->updated_at->format('d M Y, H:i') : '-' }}
                        </span>
                    </td>
                    
                    <!-- Actions -->
                    <td class="table-cell" style="text-align: right;">
                        <div class="device-actions">
                            <button type="button" class="device-btn-edit" onclick="openEditModal({{ $device->id }}, '{{ $device->serial_number }}', '{{ $device->topic }}')">
                                Edit
                            </button>
                            <form action="{{ route('device.destroy', $device->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus device ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="device-btn-delete">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding: 0; border: none;">
                        <div class="device-empty">
                            <div class="device-empty-icon">
                                <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                                </svg>
                            </div>
                            <p class="device-empty-text">Belum ada data device yang terdaftar</p>
                            <button type="button" class="device-btn-add" onclick="openCreateModal()">+ Tambah Device Pertama</button>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</article>

<!-- =========================================
     PAGINATION
     ========================================= -->
@if($devices instanceof \Illuminate\Pagination\LengthAwarePaginator && $devices->hasPages())
    <div class="device-pagination">
        <p class="device-pagination-info">
            Menampilkan {{ $devices->firstItem() }}-{{ $devices->lastItem() }} dari {{ $devices->total() }} device
        </p>
        <div>{{ $devices->links() }}</div>
    </div>
@endif

<!-- =========================================
     CREATE MODAL
     ========================================= -->
<div id="createModal" class="device-modal-overlay">
    <div class="device-modal">
        <div class="device-modal-header">
            <h2 class="device-modal-title">Tambah Device Baru</h2>
            <button type="button" class="device-modal-close" onclick="closeCreateModal()">×</button>
        </div>
        
        <form action="{{ route('device.store') }}" method="POST">
            @csrf
            
            <div class="device-modal-body">
                <!-- Serial Number -->
                <div class="device-field">
                    <label for="create_serial_number" class="device-field-label">
                        Serial Number <span class="required">*</span>
                    </label>
                    <input
                        type="text"
                        id="create_serial_number"
                        name="serial_number"
                        value="{{ old('serial_number') }}"
                        class="device-field-input @error('serial_number') is-invalid @enderror"
                        placeholder="Contoh: DEV-001-ESP32"
                        required
                    >
                    @error('serial_number')
                        <p class="device-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Topic -->
                <div class="device-field">
                    <label for="create_topic" class="device-field-label">
                        Topic <span class="required">*</span>
                    </label>
                    <input
                        type="text"
                        id="create_topic"
                        name="topic"
                        value="{{ old('topic') }}"
                        class="device-field-input @error('topic') is-invalid @enderror"
                        placeholder="Contoh: iot/device/001"
                        required
                    >
                    @error('topic')
                        <p class="device-field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="device-modal-footer">
                <button type="button" class="device-btn-cancel" onclick="closeCreateModal()">
                    Batal
                </button>
                <button type="submit" class="device-btn-submit">
                    Simpan Device
                </button>
            </div>
        </form>
    </div>
</div>

<!-- =========================================
     EDIT MODAL
     ========================================= -->
<div id="editModal" class="device-modal-overlay">
    <div class="device-modal">
        <div class="device-modal-header">
            <h2 class="device-modal-title">Edit Device</h2>
            <button type="button" class="device-modal-close" onclick="closeEditModal()">×</button>
        </div>
        
        <form id="editForm" action="" method="POST">
            @csrf
            @method('PUT')
            
            <div class="device-modal-body">
                <!-- Serial Number -->
                <div class="device-field">
                    <label for="edit_serial_number" class="device-field-label">
                        Serial Number <span class="required">*</span>
                    </label>
                    <input
                        type="text"
                        id="edit_serial_number"
                        name="serial_number"
                        class="device-field-input"
                        placeholder="Contoh: DEV-001-ESP32"
                        required
                    >
                </div>

                <!-- Topic -->
                <div class="device-field">
                    <label for="edit_topic" class="device-field-label">
                        Topic <span class="required">*</span>
                    </label>
                    <input
                        type="text"
                        id="edit_topic"
                        name="topic"
                        class="device-field-input"
                        placeholder="Contoh: iot/device/001"
                        required
                    >
                </div>
            </div>
            
            <div class="device-modal-footer">
                <button type="button" class="device-btn-cancel" onclick="closeEditModal()">
                    Batal
                </button>
                <button type="submit" class="device-btn-submit">
                    Update Device
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // ===== MODAL FUNCTIONS =====
    function openCreateModal() {
        document.getElementById('createModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeCreateModal() {
        document.getElementById('createModal').classList.remove('active');
        document.body.style.overflow = '';
        // Reset form
        document.getElementById('create_serial_number').value = '';
        document.getElementById('create_topic').value = '';
    }

    function openEditModal(id, serial, topic) {
        document.getElementById('editForm').action = `/device/${id}`;
        document.getElementById('edit_serial_number').value = serial;
        document.getElementById('edit_topic').value = topic;
        document.getElementById('editModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.remove('active');
        document.body.style.overflow = '';
    }

    // Close modal when clicking outside
    document.getElementById('createModal').addEventListener('click', function(e) {
        if (e.target === this) closeCreateModal();
    });

    document.getElementById('editModal').addEventListener('click', function(e) {
        if (e.target === this) closeEditModal();
    });

    // Close modal with ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeCreateModal();
            closeEditModal();
        }
    });

    // Auto-open modal if there are validation errors
    @if($errors->any())
        document.addEventListener('DOMContentLoaded', function() {
            @if(old('_method') === 'PUT')
                openEditModal();
            @else
                openCreateModal();
            @endif
        });
    @endif
</script>

@endsection