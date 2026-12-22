@extends('dashboard.layouts.app')

@section('Title', 'Manajemen Jadwal Belajar - Smart Student Planner')

@push('style')
@include('dashboard.components.datatables-styles')
<style>
    .ssp-module-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .ssp-module-title-wrap {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .ssp-module-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background-color: var(--ssp-shell);
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .ssp-module-title {
        font-size: 1.45rem;
        font-weight: 700;
        color: var(--ssp-shell);
        margin: 0;
    }

    .ssp-btn-add {
        background-color: var(--ssp-secondary);
        border: 1px solid var(--ssp-secondary);
        color: #FFFFFF;
        font-size: 0.85rem;
        font-weight: 600;
        padding: 0.52rem 1.15rem;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        transition: filter 0.15s ease;
    }

    .ssp-btn-add:hover {
        color: var(--ssp-secondary);
        border: 1px solid var(--ssp-secondary);
    }

    .ssp-filter-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.65rem;
        margin-bottom: 1.1rem;
    }

    .ssp-filter-select-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
    }

    .ssp-filter-select-icon {
        position: absolute;
        left: 0.85rem;
        color: #475569;
        pointer-events: none;
        display: inline-flex;
        align-items: center;
    }

    .ssp-filter-select {
        appearance: none;
        -webkit-appearance: none;
        background-color: #FFFFFF;
        border: 1px solid #CBD5E1;
        border-radius: 999px;
        padding: 0.45rem 2.1rem 0.45rem 2.15rem;
        font-size: 0.82rem;
        font-weight: 500;
        color: var(--ssp-text-dark);
        cursor: pointer;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='13' height='13' viewBox='0 0 24 24' fill='none' stroke='%23475569' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.8rem center;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .ssp-filter-select.has-no-icon {
        padding-left: 0.95rem;
    }

    .ssp-filter-select:focus {
        outline: none;
        border-color: var(--ssp-primary);
        box-shadow: 0 0 0 3px rgba(22, 58, 112, 0.1);
    }

    .ssp-filter-select.is-filtered {
        background-color: var(--ssp-shell);
        border-color: var(--ssp-shell);
        color: #FFFFFF;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='13' height='13' viewBox='0 0 24 24' fill='none' stroke='%23FFFFFF' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
    }

    .ssp-filter-select-wrap.is-filtered .ssp-filter-select-icon {
        color: #FFFFFF;
    }

    .ssp-reset-filter {
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--ssp-text-muted);
        background: transparent;
        padding: 0.35rem 0.75rem;
        border-radius: 999px;
        border: 1px dashed #CBD5E1;
        cursor: pointer;
    }

    .ssp-reset-filter:hover {
        color: var(--ssp-primary);
        border-color: var(--ssp-primary);
        background-color: #FFFFFF;
    }

    .ssp-check-btn {
        width: 22px;
        height: 22px;
        border-radius: 6px;
        border: 1.8px solid var(--ssp-secondary);
        background-color: #FFFFFF;
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .ssp-check-btn:hover {
        box-shadow: 0 0 0 3px rgba(56, 182, 160, 0.18);
    }

    .ssp-check-btn.is-checked {
        background-color: var(--ssp-secondary);
        border-color: var(--ssp-secondary);
    }

    .ssp-overdue-pill {
        display: inline-flex;
        align-items: center;
        padding: 0.12rem 0.5rem;
        border-radius: 999px;
        font-size: 0.68rem;
        font-weight: 600;
        background-color: #FEE2E2;
        color: #DC2626;
        border: 1px solid #FECACA;
    }
</style>
@endpush

@section('content')
<div class="ssp-module-header">
    <div class="ssp-module-title-wrap">
        <span class="ssp-module-icon" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
            </svg>
        </span>
        <h1 class="ssp-module-title">Manajemen Jadwal Belajar</h1>
    </div>

    <button
        type="button"
        class="btn ssp-btn-add"
        data-bs-toggle="modal"
        data-bs-target="#tambahJadwalModal"
    >
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="12" x2="12" y1="5" y2="19"/>
            <line x1="5" x2="19" y1="12" y2="12"/>
        </svg>
        <span>Tambah Jadwal Belajar</span>
    </button>
</div>

{{-- Filter Bar --}}
<div class="ssp-filter-bar">
    <div id="filterMatkulWrap" class="ssp-filter-select-wrap">
        <span class="ssp-filter-select-icon" aria-hidden="true">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
            </svg>
        </span>
        <select
            id="filterMatkul"
            class="ssp-filter-select"
            aria-label="Filter mata kuliah"
        >
            <option value="">Filter mata kuliah</option>
            @foreach ($mataKuliahs as $matkul)
                <option value="{{ $matkul->id_mata_kuliah }}">
                    {{ $matkul->nama_mata_kuliah }}
                </option>
            @endforeach
        </select>
    </div>

    <div id="filterStatusWrap" class="ssp-filter-select-wrap">
        <select
            id="filterStatus"
            class="ssp-filter-select has-no-icon"
            aria-label="Filter status jadwal belajar"
        >
            <option value="">Semua Status</option>
            <option value="Belum">Belum Selesai</option>
            <option value="Selesai">Selesai</option>
            <option value="Terlambat">Terlambat</option>
        </select>
    </div>

    <button type="button" id="resetFilterBtn" class="ssp-reset-filter d-none">
        Reset Filter
    </button>
</div>

@if (session('status'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm small mb-3" role="alert">
        {{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm small mb-3" role="alert">
        {{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if ($mataKuliahs->isEmpty())
    <div class="alert alert-warning border-0 shadow-sm small d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3" role="alert">
        <span>Anda belum memiliki data mata kuliah. Tambahkan mata kuliah terlebih dahulu agar dapat menyusun jadwal belajar.</span>
        <a href="{{ route('user.mata-kuliah.index') }}" class="btn btn-sm fw-semibold text-white" style="background-color: var(--ssp-primary);">
            Kelola Mata Kuliah
        </a>
    </div>
@endif

<div class="ssp-dt-card">
    <div class="table-responsive ssp-table-wrap">
        <table id="jadwalBelajarTable" class="table ssp-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 72px;">Status</th>
                    <th>Materi</th>
                    <th>Matkul</th>
                    <th style="width: 150px;">Tanggal</th>
                    <th style="width: 130px;">Durasi</th>
                    <th class="text-center" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah Jadwal Belajar --}}
<div class="modal fade" id="tambahJadwalModal" tabindex="-1" aria-labelledby="tambahJadwalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold" style="color: var(--ssp-primary);" id="tambahJadwalModalLabel">
                    Tambah Jadwal Belajar
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form method="POST" action="{{ route('user.jadwal-belajar.store') }}">
                @csrf
                <input type="hidden" name="_form_mode" value="create">

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="createIdMatakuliah" class="form-label small fw-semibold">
                                Mata Kuliah <span class="text-danger">*</span>
                            </label>
                            <select
                                id="createIdMatakuliah"
                                name="id_matakuliah"
                                class="form-select @if(old('_form_mode') === 'create' && $errors->has('id_matakuliah')) is-invalid @endif"
                                required
                            >
                                <option value="">-- Pilih Mata Kuliah --</option>
                                @foreach ($mataKuliahs as $matkul)
                                    <option
                                        value="{{ $matkul->id_mata_kuliah }}"
                                        {{ old('_form_mode') === 'create' && (string) old('id_matakuliah') === (string) $matkul->id_mata_kuliah ? 'selected' : '' }}
                                    >
                                        {{ $matkul->nama_mata_kuliah }}
                                    </option>
                                @endforeach
                            </select>
                            @if (old('_form_mode') === 'create' && $errors->has('id_matakuliah'))
                                <div class="invalid-feedback">{{ $errors->first('id_matakuliah') }}</div>
                            @endif
                        </div>

                        <div class="col-12">
                            <label for="createMateri" class="form-label small fw-semibold">
                                Materi Pembelajaran <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                id="createMateri"
                                name="materi"
                                class="form-control @if(old('_form_mode') === 'create' && $errors->has('materi')) is-invalid @endif"
                                placeholder="Contoh: Bab 3 Termodinamika"
                                value="{{ old('_form_mode') === 'create' ? old('materi') : '' }}"
                                required
                                maxlength="255"
                            >
                            @if (old('_form_mode') === 'create' && $errors->has('materi'))
                                <div class="invalid-feedback">{{ $errors->first('materi') }}</div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="createTanggalBelajar" class="form-label small fw-semibold">
                                Tanggal Belajar <span class="text-danger">*</span>
                            </label>
                            <input
                                type="date"
                                id="createTanggalBelajar"
                                name="tanggal_belajar"
                                class="form-control @if(old('_form_mode') === 'create' && $errors->has('tanggal_belajar')) is-invalid @endif"
                                value="{{ old('_form_mode') === 'create' ? old('tanggal_belajar') : '' }}"
                                required
                            >
                            @if (old('_form_mode') === 'create' && $errors->has('tanggal_belajar'))
                                <div class="invalid-feedback">{{ $errors->first('tanggal_belajar') }}</div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="createDurasiBelajar" class="form-label small fw-semibold">
                                Durasi Belajar (menit) <span class="text-danger">*</span>
                            </label>
                            <input
                                type="number"
                                id="createDurasiBelajar"
                                name="durasi_belajar"
                                class="form-control @if(old('_form_mode') === 'create' && $errors->has('durasi_belajar')) is-invalid @endif"
                                placeholder="Contoh: 60"
                                min="5"
                                max="1440"
                                value="{{ old('_form_mode') === 'create' ? old('durasi_belajar', 60) : 60 }}"
                                required
                            >
                            @if (old('_form_mode') === 'create' && $errors->has('durasi_belajar'))
                                <div class="invalid-feedback">{{ $errors->first('durasi_belajar') }}</div>
                            @endif
                        </div>

                        <div class="col-12">
                            <label for="createStatus" class="form-label small fw-semibold">
                                Status Penyelesaian <span class="text-danger">*</span>
                            </label>
                            <select
                                id="createStatus"
                                name="status"
                                class="form-select @if(old('_form_mode') === 'create' && $errors->has('status')) is-invalid @endif"
                                required
                            >
                                @foreach ($statusOptions as $opt)
                                    <option
                                        value="{{ $opt }}"
                                        {{ (old('_form_mode') === 'create' ? old('status', 'Belum') : 'Belum') === $opt ? 'selected' : '' }}
                                    >
                                        {{ $opt === 'Belum' ? 'Belum Selesai' : $opt }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm px-4 text-white fw-semibold" style="background-color: var(--ssp-secondary);">
                        Simpan Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Lihat Detail Jadwal Belajar --}}
<div class="modal fade" id="lihatJadwalModal" tabindex="-1" aria-labelledby="lihatJadwalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold" style="color: var(--ssp-primary);" id="lihatJadwalModalLabel">
                    Detail Jadwal Belajar
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <dl class="row small mb-0 gy-2">
                    <dt class="col-4 text-muted">Materi</dt>
                    <dd class="col-8 fw-semibold text-dark" id="detailMateri"></dd>

                    <dt class="col-4 text-muted">Mata Kuliah</dt>
                    <dd class="col-8" id="detailMatkul"></dd>

                    <dt class="col-4 text-muted">Tanggal Belajar</dt>
                    <dd class="col-8 fw-semibold" id="detailTanggal"></dd>

                    <dt class="col-4 text-muted">Durasi Belajar</dt>
                    <dd class="col-8" id="detailDurasi"></dd>

                    <dt class="col-4 text-muted">Status</dt>
                    <dd class="col-8 fw-semibold" id="detailStatus"></dd>
                </dl>
            </div>

            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-light btn-sm px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Edit Jadwal Belajar --}}
<div class="modal fade" id="editJadwalModal" tabindex="-1" aria-labelledby="editJadwalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold" style="color: var(--ssp-primary);" id="editJadwalModalLabel">
                    Edit Jadwal Belajar
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form
                id="editJadwalForm"
                method="POST"
                action="{{ old('_form_mode') === 'edit' && old('_edit_id') ? route('user.jadwal-belajar.update', old('_edit_id')) : '#' }}"
            >
                @csrf
                @method('PUT')
                <input type="hidden" name="_form_mode" value="edit">
                <input type="hidden" name="_edit_id" id="editJadwalId" value="{{ old('_edit_id') }}">

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="editIdMatakuliah" class="form-label small fw-semibold">
                                Mata Kuliah <span class="text-danger">*</span>
                            </label>
                            <select
                                id="editIdMatakuliah"
                                name="id_matakuliah"
                                class="form-select @if(old('_form_mode') === 'edit' && $errors->has('id_matakuliah')) is-invalid @endif"
                                required
                            >
                                <option value="">-- Pilih Mata Kuliah --</option>
                                @foreach ($mataKuliahs as $matkul)
                                    <option
                                        value="{{ $matkul->id_mata_kuliah }}"
                                        {{ old('_form_mode') === 'edit' && (string) old('id_matakuliah') === (string) $matkul->id_mata_kuliah ? 'selected' : '' }}
                                    >
                                        {{ $matkul->nama_mata_kuliah }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="editMateri" class="form-label small fw-semibold">
                                Materi Pembelajaran <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                id="editMateri"
                                name="materi"
                                class="form-control @if(old('_form_mode') === 'edit' && $errors->has('materi')) is-invalid @endif"
                                value="{{ old('_form_mode') === 'edit' ? old('materi') : '' }}"
                                required
                                maxlength="255"
                            >
                        </div>

                        <div class="col-md-6">
                            <label for="editTanggalBelajar" class="form-label small fw-semibold">
                                Tanggal Belajar <span class="text-danger">*</span>
                            </label>
                            <input
                                type="date"
                                id="editTanggalBelajar"
                                name="tanggal_belajar"
                                class="form-control"
                                value="{{ old('_form_mode') === 'edit' ? old('tanggal_belajar') : '' }}"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label for="editDurasiBelajar" class="form-label small fw-semibold">
                                Durasi Belajar (menit) <span class="text-danger">*</span>
                            </label>
                            <input
                                type="number"
                                id="editDurasiBelajar"
                                name="durasi_belajar"
                                class="form-control"
                                min="5"
                                max="1440"
                                value="{{ old('_form_mode') === 'edit' ? old('durasi_belajar') : '' }}"
                                required
                            >
                        </div>

                        <div class="col-12">
                            <label for="editStatus" class="form-label small fw-semibold">
                                Status Penyelesaian <span class="text-danger">*</span>
                            </label>
                            <select id="editStatus" name="status" class="form-select" required>
                                @foreach ($statusOptions as $opt)
                                    <option
                                        value="{{ $opt }}"
                                        {{ old('_form_mode') === 'edit' && old('status') === $opt ? 'selected' : '' }}
                                    >
                                        {{ $opt === 'Belum' ? 'Belum Selesai' : $opt }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm px-4 text-white fw-semibold" style="background-color: var(--ssp-primary);">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Hapus Jadwal Belajar --}}
<div class="modal fade" id="hapusJadwalModal" tabindex="-1" aria-labelledby="hapusJadwalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold text-danger" id="hapusJadwalModalLabel">
                    Hapus Jadwal Belajar
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form id="hapusJadwalForm" method="POST" action="#">
                @csrf
                @method('DELETE')

                <div class="modal-body">
                    <p class="small text-muted mb-0">
                        Apakah Anda yakin ingin menghapus jadwal belajar <strong class="text-dark" id="hapusJadwalMateri"></strong>?
                    </p>
                </div>

                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm px-4 fw-semibold">
                        Ya, Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
@include('dashboard.components.datatables-scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterMatkul = document.getElementById('filterMatkul');
        const filterStatus = document.getElementById('filterStatus');
        const resetFilterBtn = document.getElementById('resetFilterBtn');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function syncFilterAppearance() {
            const pairs = [
                [filterMatkul, document.getElementById('filterMatkulWrap')],
                [filterStatus, document.getElementById('filterStatusWrap')]
            ];
            let hasActiveFilter = false;

            pairs.forEach(function ([selectEl, wrapEl]) {
                const active = Boolean(selectEl.value);
                selectEl.classList.toggle('is-filtered', active);
                wrapEl.classList.toggle('is-filtered', active);
                if (active) hasActiveFilter = true;
            });

            resetFilterBtn.classList.toggle('d-none', !hasActiveFilter);
        }

        const jadwalTable = new DataTable('#jadwalBelajarTable', {
            processing: true,
            serverSide: true,
            ajax: {
                url: @json(route('user.jadwal-belajar.index')),
                data: function (d) {
                    d.matkul = filterMatkul.value;
                    d.status = filterStatus.value;
                }
            },
            order: [[3, 'asc']],
            lengthMenu: [10, 15, 25, 50],
            pagingType: 'simple_numbers',
            language: window.sspDataTableLanguage('Jadwal Belajar'),
            columns: [
                { data: 'status', name: 'status', className: 'text-center' },
                { data: 'materi', name: 'materi' },
                { data: 'matkul', name: 'matkul', orderable: false },
                { data: 'tanggal_belajar', name: 'tanggal_belajar' },
                { data: 'durasi_belajar', name: 'durasi_belajar' },
                { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' }
            ]
        });

        [filterMatkul, filterStatus].forEach(function (selectEl) {
            selectEl.addEventListener('change', function () {
                syncFilterAppearance();
                jadwalTable.ajax.reload();
            });
        });

        resetFilterBtn.addEventListener('click', function () {
            filterMatkul.value = '';
            filterStatus.value = '';
            syncFilterAppearance();
            jadwalTable.ajax.reload();
        });

        const editForm = document.getElementById('editJadwalForm');
        const hapusForm = document.getElementById('hapusJadwalForm');
        const hapusMateri = document.getElementById('hapusJadwalMateri');

        document.addEventListener('click', function (event) {
            const lihatBtn = event.target.closest('.btn-lihat-jadwal');
            if (lihatBtn) {
                document.getElementById('detailMateri').textContent = lihatBtn.dataset.materi;
                document.getElementById('detailMatkul').textContent = lihatBtn.dataset.matkul;
                document.getElementById('detailTanggal').textContent = lihatBtn.dataset.tanggal;
                document.getElementById('detailDurasi').textContent = lihatBtn.dataset.durasi;
                document.getElementById('detailStatus').textContent = lihatBtn.dataset.status;
                return;
            }

            const editBtn = event.target.closest('.btn-edit-jadwal');
            if (editBtn) {
                editForm.action = editBtn.dataset.url;
                document.getElementById('editJadwalId').value = editBtn.dataset.id;
                document.getElementById('editIdMatakuliah').value = editBtn.dataset.matkulId;
                document.getElementById('editMateri').value = editBtn.dataset.materi;
                document.getElementById('editTanggalBelajar').value = editBtn.dataset.tanggal;
                document.getElementById('editDurasiBelajar').value = editBtn.dataset.durasi;
                document.getElementById('editStatus').value = editBtn.dataset.status;
                return;
            }

            const hapusBtn = event.target.closest('.btn-hapus-jadwal');
            if (hapusBtn) {
                hapusForm.action = hapusBtn.dataset.url;
                hapusMateri.textContent = hapusBtn.dataset.materi;
                return;
            }

            const toggleBtn = event.target.closest('.btn-toggle-status');
            if (toggleBtn) {
                fetch(toggleBtn.dataset.url, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ status: toggleBtn.dataset.nextStatus })
                }).then(function (response) {
                    if (response.ok) {
                        jadwalTable.ajax.reload(null, false);
                    }
                });
            }
        });

        @if ($errors->any())
            const mode = @json(old('_form_mode'));
            if (mode === 'create') {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('tambahJadwalModal')).show();
            } else if (mode === 'edit') {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('editJadwalModal')).show();
            }
        @endif
    });
</script>
@endpush
