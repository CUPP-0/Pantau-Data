@extends('layouts.app')

@section('title', 'Data Sensor')

@section('content')

    <style>
        /* ===== PAGE-SPECIFIC OVERRIDES ===== */
        .sensor-page-header {
            border-bottom: 2px solid var(--border);
            padding-bottom: 1.5rem;
            margin-bottom: 2rem;
        }

        .sensor-page-title {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            margin: 0;
        }

        .sensor-page-subtitle {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-top: 0.25rem;
        }

        .sensor-alert {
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

        .sensor-table-card {
            border: 1px solid var(--border);
            background: var(--surface);
            margin-bottom: 2rem;
        }

        .sensor-table-head {
            padding: 1rem 1.5rem;
            border-bottom: 2px solid var(--border);
            background: var(--surface-alt);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .sensor-table-label {
            font-family: var(--font-mono);
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .sensor-empty {
            padding: 4rem 2rem;
            text-align: center;
        }

        .sensor-empty-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 1.5rem;
            border: 2px solid var(--border-light);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sensor-empty-text {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
        }

        /* Action buttons dalam tabel */
        .sensor-actions {
            display: inline-flex;
            gap: 0.5rem;
            justify-content: flex-end;
        }

        .sensor-btn-edit {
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

        .sensor-btn-edit:hover {
            background: var(--text);
            color: var(--bg);
            transform: translate(-2px, -2px);
            box-shadow: 3px 3px 0 var(--border);
        }

        .sensor-btn-delete {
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

        .sensor-btn-delete:hover {
            background: var(--text);
            color: var(--bg);
            transform: translate(-2px, -2px);
            box-shadow: 3px 3px 0 var(--border);
        }

        /* Header buttons */
        .sensor-btn-home {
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

        .sensor-btn-home:hover {
            background: var(--surface-alt);
            transform: translate(-2px, -2px);
            box-shadow: 3px 3px 0 var(--border);
        }

        .sensor-btn-add {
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

        .sensor-btn-add:hover {
            background: var(--bg);
            color: var(--text);
            transform: translate(-2px, -2px);
            box-shadow: 3px 3px 0 var(--border);
        }

        /* Data cell styling */
        .sensor-name {
            font-weight: 600;
            color: var(--text);
            font-size: 0.9375rem;
        }

        .sensor-data {
            font-family: var(--font-mono);
            font-weight: 600;
            color: var(--text);
            background: var(--surface-alt);
            padding: 0.25rem 0.625rem;
            border: 1px solid var(--border-light);
            display: inline-block;
            font-size: 0.875rem;
        }

        .sensor-date {
            font-family: var(--font-mono);
            color: var(--text-muted);
            font-size: 0.8125rem;
        }

        /* Pagination */
        .sensor-pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid var(--border-light);
        }

        .sensor-pagination-info {
            font-family: var(--font-mono);
            font-size: 0.8125rem;
            color: var(--text-muted);
        }

        /* Override pagination links dari Laravel */
        .sensor-pagination nav svg {
            width: 20px;
            height: 20px;
        }

        .sensor-pagination nav>div {
            display: flex;
            gap: 0.25rem;
        }

        .sensor-pagination nav a,
        .sensor-pagination nav span {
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

        .sensor-pagination nav a:hover {
            background: var(--text);
            color: var(--bg);
        }

        .sensor-pagination nav span[aria-current="page"] {
            background: var(--text);
            color: var(--bg);
        }

        /* ===== MODAL STYLES ===== */
        .sensor-modal-overlay {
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

        .sensor-modal-overlay.active {
            display: flex;
        }

        .sensor-modal {
            background: var(--surface);
            border: 2px solid var(--border);
            max-width: 560px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            animation: slideUp 0.3s ease;
        }

        .sensor-modal-header {
            padding: 1.5rem 2rem;
            border-bottom: 2px solid var(--border);
            background: var(--surface-alt);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .sensor-modal-title {
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            margin: 0;
        }

        .sensor-modal-close {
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

        .sensor-modal-close:hover {
            background: var(--text);
            color: var(--bg);
            transform: translate(-2px, -2px);
            box-shadow: 3px 3px 0 var(--border);
        }

        .sensor-modal-body {
            padding: 2rem;
        }

        .sensor-field {
            margin-bottom: 1.75rem;
        }

        .sensor-field:last-of-type {
            margin-bottom: 0;
        }

        .sensor-field-label {
            display: block;
            font-family: var(--font-mono);
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text);
            margin-bottom: 0.625rem;
        }

        .sensor-field-label .required {
            color: var(--text);
            margin-left: 0.25rem;
        }

        .sensor-field-input {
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

        .sensor-field-input:focus {
            outline: none;
            background: var(--surface-alt);
            border-color: var(--border);
            box-shadow: 4px 4px 0 var(--border);
            transform: translate(-2px, -2px);
        }

        .sensor-field-input::placeholder {
            color: var(--text-muted);
        }

        .sensor-field-input.is-invalid {
            border-color: var(--text);
            background: var(--surface-alt);
        }

        .sensor-field-error {
            margin-top: 0.5rem;
            font-size: 0.8125rem;
            color: var(--text);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.375rem;
        }

        .sensor-field-error::before {
            content: "⚠";
            font-size: 0.875rem;
        }

        .sensor-modal-footer {
            display: flex;
            gap: 0.75rem;
            padding: 1.5rem 2rem;
            border-top: 2px solid var(--border);
            background: var(--surface-alt);
        }

        .sensor-btn-cancel {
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

        .sensor-btn-cancel:hover {
            background: var(--surface);
            transform: translate(-2px, -2px);
            box-shadow: 3px 3px 0 var(--border);
        }

        .sensor-btn-submit {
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

        .sensor-btn-submit:hover {
            background: var(--bg);
            color: var(--text);
            transform: translate(-2px, -2px);
            box-shadow: 3px 3px 0 var(--border);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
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
            .sensor-page-header .d-flex {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 1rem;
            }

            .sensor-actions {
                flex-direction: column;
                width: 100%;
            }

            .sensor-btn-edit,
            .sensor-btn-delete {
                width: 100%;
                text-align: center;
            }

            .sensor-modal-body {
                padding: 1.5rem;
            }

            .sensor-modal-footer {
                flex-direction: column;
                padding: 1.5rem;
            }
        }
    </style>

    <!-- =========================================
         PAGE HEADER
         ========================================= -->
    <div class="sensor-page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="sensor-page-title">Data Sensor</h1>
                <p class="sensor-page-subtitle">Kelola dan pantau seluruh sensor IoT Anda</p>
            </div>
            <div class="d-flex gap-2">
                <a href="/" class="sensor-btn-home">← Home</a>
                <button type="button" class="sensor-btn-add" onclick="openCreateModal()">
                    + Tambah Sensor
                </button>
            </div>
        </div>
    </div>

    <!-- =========================================
         ALERT SUCCESS
         ========================================= -->
    @if (session('success'))
        <div class="sensor-alert">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                style="flex-shrink: 0;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- =========================================
         SENSOR TABLE CARD
         ========================================= -->
    <article class="sensor-table-card">

        <div class="sensor-table-head">
            <span class="sensor-table-label">Daftar Sensor</span>
            <span class="sensor-table-label" style="color: var(--text-muted); font-weight: 500;">
                {{ $sensors->count() }} Total
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="table-header">Nama Sensor</th>
                        <th class="table-header">Data</th>
                        <th class="table-header">Dibuat</th>
                        <th class="table-header">Diupdate</th>
                        <th class="table-header" style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sensors as $sensor)
                        <tr>
                            <!-- Nama Sensor -->
                            <td class="table-cell">
                                <span class="sensor-name">{{ $sensor->nama_sensor }}</span>
                            </td>

                            <!-- Data Sensor -->
                            <td class="table-cell">
                                <span class="sensor-data">{{ $sensor->data }}</span>
                            </td>

                            <!-- Created At -->
                            <td class="table-cell">
                                <span class="sensor-date">
                                    {{ $sensor->created_at ? $sensor->created_at->format('d M Y, H:i') : '-' }}
                                </span>
                            </td>

                            <!-- Updated At -->
                            <td class="table-cell">
                                <span class="sensor-date">
                                    {{ $sensor->updated_at ? $sensor->updated_at->format('d M Y, H:i') : '-' }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="table-cell" style="text-align: right;">
                                <div class="sensor-actions">
                                    <button type="button" class="sensor-btn-edit"
                                        onclick="openEditModal({{ $sensor->id }}, '{{ $sensor->nama_sensor }}', '{{ $sensor->data }}')">
                                        Edit
                                    </button>
                                    <form action="{{ route('sensor.destroy', $sensor->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Yakin ingin menghapus sensor ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="sensor-btn-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 0; border: none;">
                                <div class="sensor-empty">
                                    <div class="sensor-empty-icon">
                                        <svg width="32" height="32" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                        </svg>
                                    </div>
                                    <p class="sensor-empty-text">Belum ada data sensor yang terdaftar</p>
                                    <button type="button" class="sensor-btn-add" onclick="openCreateModal()">+ Tambah
                                        Sensor Pertama</button>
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
    @if ($sensors instanceof \Illuminate\Pagination\LengthAwarePaginator && $sensors->hasPages())
        <div class="sensor-pagination">
            <p class="sensor-pagination-info">
                Menampilkan {{ $sensors->firstItem() }}-{{ $sensors->lastItem() }} dari {{ $sensors->total() }} sensor
            </p>
            <div>{{ $sensors->links() }}</div>
        </div>
    @endif

    <!-- =========================================
         CREATE MODAL
         ========================================= -->
    <div id="createModal" class="sensor-modal-overlay">
        <div class="sensor-modal">
            <div class="sensor-modal-header">
                <h2 class="sensor-modal-title">Tambah Sensor Baru</h2>
                <button type="button" class="sensor-modal-close" onclick="closeCreateModal()">×</button>
            </div>

            <form action="{{ route('sensor.store') }}" method="POST">
                @csrf

                <div class="sensor-modal-body">
                    <!-- Nama Sensor -->
                    <div class="sensor-field">
                        <label for="create_nama_sensor" class="sensor-field-label">
                            Nama Sensor <span class="required">*</span>
                        </label>
                        <input type="text" id="create_nama_sensor" name="nama_sensor" value="{{ old('nama_sensor') }}"
                            class="sensor-field-input @error('nama_sensor') is-invalid @enderror"
                            placeholder="Contoh: Sensor Suhu Ruang Server" required>
                        @error('nama_sensor')
                            <p class="sensor-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Data -->
                    <div class="sensor-field">
                        <label for="create_data" class="sensor-field-label">
                            Data <span class="required">*</span>
                        </label>
                        <input type="number" id="create_data" name="data" value="{{ old('data') }}"
                            class="sensor-field-input @error('data') is-invalid @enderror" placeholder="Contoh: 25.5"
                            step="any" required>
                        @error('data')
                            <p class="sensor-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="sensor-modal-footer">
                    <button type="button" class="sensor-btn-cancel" onclick="closeCreateModal()">
                        Batal
                    </button>
                    <button type="submit" class="sensor-btn-submit">
                        Simpan Sensor
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- =========================================
         EDIT MODAL
         ========================================= -->
    <div id="editModal" class="sensor-modal-overlay">
        <div class="sensor-modal">
            <div class="sensor-modal-header">
                <h2 class="sensor-modal-title">Edit Sensor</h2>
                <button type="button" class="sensor-modal-close" onclick="closeEditModal()">×</button>
            </div>

            <form id="editForm" action="" method="POST">
                @csrf
                @method('PUT')

                <div class="sensor-modal-body">
                    <!-- Nama Sensor -->
                    <div class="sensor-field">
                        <label for="edit_nama_sensor" class="sensor-field-label">
                            Nama Sensor <span class="required">*</span>
                        </label>
                        <input type="text" id="edit_nama_sensor" name="nama_sensor" class="sensor-field-input"
                            placeholder="Contoh: Sensor Suhu Ruang Server" required>
                    </div>

                    <!-- Data -->
                    <div class="sensor-field">
                        <label for="edit_data" class="sensor-field-label">
                            Data <span class="required">*</span>
                        </label>
                        <input type="number" id="edit_data" name="data" class="sensor-field-input"
                            placeholder="Contoh: 25.5" step="any" required>
                    </div>
                </div>

                <div class="sensor-modal-footer">
                    <button type="button" class="sensor-btn-cancel" onclick="closeEditModal()">
                        Batal
                    </button>
                    <button type="submit" class="sensor-btn-submit">
                        Update Sensor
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
            document.getElementById('create_nama_sensor').value = '';
            document.getElementById('create_data').value = '';
        }

        function openEditModal(id, nama, data) {
            document.getElementById('editForm').action = `/sensor/${id}`;
            document.getElementById('edit_nama_sensor').value = nama;
            document.getElementById('edit_data').value = data;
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
        @if ($errors->any())
            document.addEventListener('DOMContentLoaded', function() {
                @if (old('_method') === 'PUT')
                    openEditModal();
                @else
                    openCreateModal();
                @endif
            });
        @endif
    </script>

@endsection
