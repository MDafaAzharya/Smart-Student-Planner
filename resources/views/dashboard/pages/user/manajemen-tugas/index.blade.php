@extends('dashboard.layouts.app')

@section('Title', 'Manajemen Tugas - Smart Student Planner')

@push('style')
@include('dashboard.components.datatables-styles')
<style>
    .ssp-task-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .ssp-task-title-wrap {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .ssp-task-icon {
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

    .ssp-task-title {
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

    .ssp-badge-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.24rem 0.65rem;
        border-radius: 7px;
        font-size: 0.74rem;
        font-weight: 600;
        border: 1px solid transparent;
        white-space: nowrap;
        text-decoration: none;
    }

    .ssp-jenis-tugas {
        background-color: #E6F7F4;
        color: #1D8E7A;
        border-color: #9EE2D5;
    }

    .ssp-jenis-ujian {
        background-color: #EBF2FA;
        color: var(--ssp-primary);
        border-color: #B8CEE8;
    }

    .ssp-jenis-kuis {
        background-color: #FEF2F2;
        color: #DC2626;
        border-color: #FECACA;
    }

    .ssp-jenis-praktikum {
        background-color: #FEF9EB;
        color: #B45309;
        border-color: #FDE68A;
    }

    .ssp-file-pill {
        background-color: #E6F7F4;
        color: #163A70;
        border-color: #38B6A0;
        font-weight: 500;
        max-width: 145px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        display: inline-block;
    }

    .ssp-file-pill:hover {
        background-color: #D2F2EC;
        color: #0D2346;
    }

    .ssp-file-pill.is-urgent {
        background-color: #FEF2F2;
        color: #DC2626;
        border-color: #FECACA;
    }

    .ssp-file-empty {
        background-color: #F1F5F9;
        color: #64748B;
        border-color: #E2E8F0;
        font-weight: 500;
    }

    .ssp-status-btn {
        border-radius: 999px;
        padding: 0.24rem 0.72rem;
        font-size: 0.74rem;
        font-weight: 600;
        border: 1px solid transparent;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        cursor: pointer;
    }

    .ssp-status-selesai {
        background-color: #E6F7F4;
        color: #1D8E7A;
        border-color: #B5EAE0;
    }

    .ssp-status-proses {
        background-color: #EBF2FA;
        color: #1D4ED8;
        border-color: #BFDBFE;
    }

    .ssp-status-belum {
        background-color: #F1F5F9;
        color: #475569;
        border-color: #CBD5E1;
    }

    .ssp-status-terlambat,
    .ssp-status-mendesak {
        background-color: #FEF2F2;
        color: #DC2626;
        border-color: #FECACA;
    }

    .ssp-legend-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 1.25rem;
        margin-top: 0.9rem;
        font-size: 0.76rem;
        color: var(--ssp-text-muted);
    }

    .ssp-legend-box {
        width: 12px;
        height: 12px;
        border-radius: 3px;
        display: inline-block;
    }
</style>
@endpush

@section('content')
<div class="ssp-task-header">
    <div class="ssp-task-title-wrap">
        <span class="ssp-task-icon" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 11 12 14 22 4"/>
                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
            </svg>
        </span>
        <h1 class="ssp-task-title">Manajemen Tugas</h1>
    </div>

    <button
        type="button"
        class="btn ssp-btn-add"
        data-bs-toggle="modal"
        data-bs-target="#tambahTugasModal"
    >
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="12" x2="12" y1="5" y2="19"/>
            <line x1="5" x2="19" y1="12" y2="12"/>
        </svg>
        <span>Tambah Tugas</span>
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
            aria-label="Filter status tugas"
        >
            <option value="">Semua Status</option>
            @foreach ($statusOptions as $statusOption)
                <option value="{{ $statusOption }}">{{ $statusOption }}</option>
            @endforeach
        </select>
    </div>

    <div id="filterWaktuWrap" class="ssp-filter-select-wrap">
        <select
            id="filterWaktu"
            class="ssp-filter-select has-no-icon"
            aria-label="Filter waktu tenggat"
        >
            <option value="">Semua Waktu</option>
            <option value="Mendatang">Mendatang</option>
            <option value="Lalu">Lalu</option>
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
        <span>Anda belum memiliki data mata kuliah. Tambahkan mata kuliah terlebih dahulu agar dapat membuat tugas baru.</span>
        <a href="{{ route('user.mata-kuliah.index') }}" class="btn btn-sm fw-semibold text-white" style="background-color: var(--ssp-primary);">
            Kelola Mata Kuliah
        </a>
    </div>
@endif

<div class="ssp-dt-card">
    <div class="table-responsive ssp-table-wrap">
        <table id="tugasTable" class="table ssp-table">
            <thead>
                <tr>
                    <th style="width: 52px;">No</th>
                    <th>Nama Tugas</th>
                    <th>Jenis</th>
                    <th>Tempat Pengumpulan</th>
                    <th>Deadline</th>
                    <th>Notes</th>
                    <th>File Tugas</th>
                    <th>File Jawaban</th>
                    <th>Status</th>
                    <th class="text-center" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<div class="ssp-legend-row">
    <div class="d-flex align-items-center gap-2">
        <span class="ssp-legend-box" style="background-color: #E6F7F4; border: 1px solid #38B6A0;"></span>
        <span>Tugas</span>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="ssp-legend-box" style="background-color: #EBF2FA; border: 1px solid #163A70;"></span>
        <span>Ujian</span>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="ssp-legend-box" style="background-color: #FEE2E2; border: 1px solid #F87171;"></span>
        <span>Terlambat / Mendesak</span>
    </div>
</div>

{{-- Modal Tambah Tugas --}}
<div class="modal fade" id="tambahTugasModal" tabindex="-1" aria-labelledby="tambahTugasModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold" style="color: var(--ssp-primary);" id="tambahTugasModalLabel">
                    Tambah Tugas Baru
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form method="POST" action="{{ route('user.tugas.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_form_mode" value="create">

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="createIdMatkul" class="form-label small fw-semibold">
                                Mata Kuliah <span class="text-danger">*</span>
                            </label>
                            <select
                                id="createIdMatkul"
                                name="id_matkul"
                                class="form-select @if(old('_form_mode') === 'create' && $errors->has('id_matkul')) is-invalid @endif"
                                required
                            >
                                <option value="">-- Pilih Mata Kuliah --</option>
                                @foreach ($mataKuliahs as $matkul)
                                    <option
                                        value="{{ $matkul->id_mata_kuliah }}"
                                        {{ old('_form_mode') === 'create' && (string) old('id_matkul') === (string) $matkul->id_mata_kuliah ? 'selected' : '' }}
                                    >
                                        {{ $matkul->nama_mata_kuliah }}
                                    </option>
                                @endforeach
                            </select>
                            @if (old('_form_mode') === 'create' && $errors->has('id_matkul'))
                                <div class="invalid-feedback">{{ $errors->first('id_matkul') }}</div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="createNamaTugas" class="form-label small fw-semibold">
                                Nama Tugas <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                id="createNamaTugas"
                                name="nama_tugas"
                                class="form-control @if(old('_form_mode') === 'create' && $errors->has('nama_tugas')) is-invalid @endif"
                                placeholder="Contoh: PR Bab 4"
                                value="{{ old('_form_mode') === 'create' ? old('nama_tugas') : '' }}"
                                required
                                maxlength="255"
                            >
                            @if (old('_form_mode') === 'create' && $errors->has('nama_tugas'))
                                <div class="invalid-feedback">{{ $errors->first('nama_tugas') }}</div>
                            @endif
                        </div>

                        <div class="col-md-4">
                            <label for="createJenisTugas" class="form-label small fw-semibold">
                                Jenis Tugas <span class="text-danger">*</span>
                            </label>
                            <select
                                id="createJenisTugas"
                                name="jenis_tugas"
                                class="form-select @if(old('_form_mode') === 'create' && $errors->has('jenis_tugas')) is-invalid @endif"
                                required
                            >
                                @foreach ($jenisOptions as $jenis)
                                    <option
                                        value="{{ $jenis }}"
                                        {{ (old('_form_mode') === 'create' ? old('jenis_tugas', 'Tugas') : 'Tugas') === $jenis ? 'selected' : '' }}
                                    >
                                        {{ $jenis }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="createDeadline" class="form-label small fw-semibold">
                                Deadline <span class="text-danger">*</span>
                            </label>
                            <input
                                type="datetime-local"
                                id="createDeadline"
                                name="deadline"
                                class="form-control @if(old('_form_mode') === 'create' && $errors->has('deadline')) is-invalid @endif"
                                value="{{ old('_form_mode') === 'create' ? old('deadline') : '' }}"
                                required
                            >
                            @if (old('_form_mode') === 'create' && $errors->has('deadline'))
                                <div class="invalid-feedback">{{ $errors->first('deadline') }}</div>
                            @endif
                        </div>

                        <div class="col-md-4">
                            <label for="createStatus" class="form-label small fw-semibold">
                                Status <span class="text-danger">*</span>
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
                                        {{ $opt }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="createTempatPengumpulan" class="form-label small fw-semibold">
                                Tempat Pengumpulan
                            </label>
                            <input
                                type="text"
                                id="createTempatPengumpulan"
                                name="tempat_pengumpulan"
                                class="form-control @if(old('_form_mode') === 'create' && $errors->has('tempat_pengumpulan')) is-invalid @endif"
                                placeholder="Contoh: Google Classroom, LMS, Ruang Ujian"
                                value="{{ old('_form_mode') === 'create' ? old('tempat_pengumpulan') : '' }}"
                                maxlength="255"
                            >
                        </div>

                        <div class="col-12">
                            <label for="createNotes" class="form-label small fw-semibold">
                                Notes / Catatan
                            </label>
                            <textarea
                                id="createNotes"
                                name="notes"
                                rows="2"
                                class="form-control @if(old('_form_mode') === 'create' && $errors->has('notes')) is-invalid @endif"
                                placeholder="Catatan tambahan mengenai tugas..."
                            >{{ old('_form_mode') === 'create' ? old('notes') : '' }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label for="createFileTugas" class="form-label small fw-semibold">
                                File Tugas (Opsional)
                            </label>
                            <input
                                type="file"
                                id="createFileTugas"
                                name="file_tugas"
                                class="form-control form-control-sm @if(old('_form_mode') === 'create' && $errors->has('file_tugas')) is-invalid @endif"
                            >
                            <div class="form-text" style="font-size: 0.72rem;">Maks. 10 MB (PDF, Office, Gambar, ZIP/RAR).</div>
                            @if (old('_form_mode') === 'create' && $errors->has('file_tugas'))
                                <div class="invalid-feedback">{{ $errors->first('file_tugas') }}</div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="createFileJawaban" class="form-label small fw-semibold">
                                File Jawaban (Opsional)
                            </label>
                            <input
                                type="file"
                                id="createFileJawaban"
                                name="file_jawaban_tugas"
                                class="form-control form-control-sm @if(old('_form_mode') === 'create' && $errors->has('file_jawaban_tugas')) is-invalid @endif"
                            >
                            <div class="form-text" style="font-size: 0.72rem;">Maks. 10 MB (PDF, Office, Gambar, ZIP/RAR).</div>
                            @if (old('_form_mode') === 'create' && $errors->has('file_jawaban_tugas'))
                                <div class="invalid-feedback">{{ $errors->first('file_jawaban_tugas') }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm px-4 text-white fw-semibold" style="background-color: var(--ssp-secondary);">
                        Simpan Tugas
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Lihat Detail Tugas --}}
<div class="modal fade" id="lihatTugasModal" tabindex="-1" aria-labelledby="lihatTugasModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold" style="color: var(--ssp-primary);" id="lihatTugasModalLabel">
                    Detail Tugas
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <dl class="row small mb-0 gy-2">
                    <dt class="col-4 text-muted">Nama Tugas</dt>
                    <dd class="col-8 fw-semibold text-dark" id="detailNama"></dd>

                    <dt class="col-4 text-muted">Mata Kuliah</dt>
                    <dd class="col-8" id="detailMatkul"></dd>

                    <dt class="col-4 text-muted">Jenis</dt>
                    <dd class="col-8" id="detailJenis"></dd>

                    <dt class="col-4 text-muted">Tempat Kumpul</dt>
                    <dd class="col-8" id="detailTempat"></dd>

                    <dt class="col-4 text-muted">Deadline</dt>
                    <dd class="col-8 fw-semibold" id="detailDeadline"></dd>

                    <dt class="col-4 text-muted">Status</dt>
                    <dd class="col-8 fw-semibold" id="detailStatus"></dd>

                    <dt class="col-4 text-muted">Notes</dt>
                    <dd class="col-8" id="detailNotes"></dd>

                    <dt class="col-4 text-muted">File Tugas</dt>
                    <dd class="col-8" id="detailFileTugas"></dd>

                    <dt class="col-4 text-muted">File Jawaban</dt>
                    <dd class="col-8" id="detailFileJawaban"></dd>
                </dl>
            </div>

            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-light btn-sm px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Edit Tugas --}}
<div class="modal fade" id="editTugasModal" tabindex="-1" aria-labelledby="editTugasModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold" style="color: var(--ssp-primary);" id="editTugasModalLabel">
                    Edit Tugas
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form
                id="editTugasForm"
                method="POST"
                action="{{ old('_form_mode') === 'edit' && old('_edit_id') ? route('user.tugas.update', old('_edit_id')) : '#' }}"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')
                <input type="hidden" name="_form_mode" value="edit">
                <input type="hidden" name="_edit_id" id="editTugasId" value="{{ old('_edit_id') }}">

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="editIdMatkul" class="form-label small fw-semibold">
                                Mata Kuliah <span class="text-danger">*</span>
                            </label>
                            <select
                                id="editIdMatkul"
                                name="id_matkul"
                                class="form-select @if(old('_form_mode') === 'edit' && $errors->has('id_matkul')) is-invalid @endif"
                                required
                            >
                                <option value="">-- Pilih Mata Kuliah --</option>
                                @foreach ($mataKuliahs as $matkul)
                                    <option
                                        value="{{ $matkul->id_mata_kuliah }}"
                                        {{ old('_form_mode') === 'edit' && (string) old('id_matkul') === (string) $matkul->id_mata_kuliah ? 'selected' : '' }}
                                    >
                                        {{ $matkul->nama_mata_kuliah }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="editNamaTugas" class="form-label small fw-semibold">
                                Nama Tugas <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                id="editNamaTugas"
                                name="nama_tugas"
                                class="form-control @if(old('_form_mode') === 'edit' && $errors->has('nama_tugas')) is-invalid @endif"
                                value="{{ old('_form_mode') === 'edit' ? old('nama_tugas') : '' }}"
                                required
                                maxlength="255"
                            >
                        </div>

                        <div class="col-md-4">
                            <label for="editJenisTugas" class="form-label small fw-semibold">
                                Jenis Tugas <span class="text-danger">*</span>
                            </label>
                            <select id="editJenisTugas" name="jenis_tugas" class="form-select" required>
                                @foreach ($jenisOptions as $jenis)
                                    <option
                                        value="{{ $jenis }}"
                                        {{ old('_form_mode') === 'edit' && old('jenis_tugas') === $jenis ? 'selected' : '' }}
                                    >
                                        {{ $jenis }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="editDeadline" class="form-label small fw-semibold">
                                Deadline <span class="text-danger">*</span>
                            </label>
                            <input
                                type="datetime-local"
                                id="editDeadline"
                                name="deadline"
                                class="form-control"
                                value="{{ old('_form_mode') === 'edit' ? old('deadline') : '' }}"
                                required
                            >
                        </div>

                        <div class="col-md-4">
                            <label for="editStatus" class="form-label small fw-semibold">
                                Status <span class="text-danger">*</span>
                            </label>
                            <select id="editStatus" name="status" class="form-select" required>
                                @foreach ($statusOptions as $opt)
                                    <option
                                        value="{{ $opt }}"
                                        {{ old('_form_mode') === 'edit' && old('status') === $opt ? 'selected' : '' }}
                                    >
                                        {{ $opt }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="editTempatPengumpulan" class="form-label small fw-semibold">
                                Tempat Pengumpulan
                            </label>
                            <input
                                type="text"
                                id="editTempatPengumpulan"
                                name="tempat_pengumpulan"
                                class="form-control"
                                value="{{ old('_form_mode') === 'edit' ? old('tempat_pengumpulan') : '' }}"
                                maxlength="255"
                            >
                        </div>

                        <div class="col-12">
                            <label for="editNotes" class="form-label small fw-semibold">
                                Notes / Catatan
                            </label>
                            <textarea id="editNotes" name="notes" rows="2" class="form-control">{{ old('_form_mode') === 'edit' ? old('notes') : '' }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label for="editFileTugas" class="form-label small fw-semibold">
                                Ganti File Tugas
                            </label>
                            <input type="file" id="editFileTugas" name="file_tugas" class="form-control form-control-sm">
                            <div id="editCurrentFileTugas" class="mt-1 small text-muted d-none">
                                File saat ini: <span class="fw-semibold text-dark" id="editCurrentFileTugasName"></span>
                                <div class="form-check mt-1">
                                    <input class="form-check-input" type="checkbox" name="hapus_file_tugas" value="1" id="hapusFileTugasCheck">
                                    <label class="form-check-label small text-danger" for="hapusFileTugasCheck">
                                        Hapus file tugas saat ini
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="editFileJawaban" class="form-label small fw-semibold">
                                Ganti File Jawaban
                            </label>
                            <input type="file" id="editFileJawaban" name="file_jawaban_tugas" class="form-control form-control-sm">
                            <div id="editCurrentFileJawaban" class="mt-1 small text-muted d-none">
                                File saat ini: <span class="fw-semibold text-dark" id="editCurrentFileJawabanName"></span>
                                <div class="form-check mt-1">
                                    <input class="form-check-input" type="checkbox" name="hapus_file_jawaban_tugas" value="1" id="hapusFileJawabanCheck">
                                    <label class="form-check-label small text-danger" for="hapusFileJawabanCheck">
                                        Hapus file jawaban saat ini
                                    </label>
                                </div>
                            </div>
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

{{-- Modal Hapus Tugas --}}
<div class="modal fade" id="hapusTugasModal" tabindex="-1" aria-labelledby="hapusTugasModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold text-danger" id="hapusTugasModalLabel">
                    Hapus Tugas
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form id="hapusTugasForm" method="POST" action="#">
                @csrf
                @method('DELETE')

                <div class="modal-body">
                    <p class="small text-muted mb-0">
                        Apakah Anda yakin ingin menghapus tugas <strong class="text-dark" id="hapusTugasNama"></strong>? File lampiran yang terkait juga akan dihapus.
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
        const filterWaktu = document.getElementById('filterWaktu');
        const resetFilterBtn = document.getElementById('resetFilterBtn');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function syncFilterAppearance() {
            const pairs = [
                [filterMatkul, document.getElementById('filterMatkulWrap')],
                [filterStatus, document.getElementById('filterStatusWrap')],
                [filterWaktu, document.getElementById('filterWaktuWrap')]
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

        const tugasTable = new DataTable('#tugasTable', {
            processing: true,
            serverSide: true,
            ajax: {
                url: @json(route('user.tugas.index')),
                data: function (d) {
                    d.matkul = filterMatkul.value;
                    d.status = filterStatus.value;
                    d.waktu = filterWaktu.value;
                }
            },
            order: [[4, 'asc']],
            lengthMenu: [10, 20, 30, 50],
            pagingType: 'simple_numbers',
            language: window.sspDataTableLanguage('Tugas'),
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-muted fw-medium' },
                { data: 'nama_tugas', name: 'tugas.nama_tugas' },
                { data: 'jenis_tugas', name: 'jenis_tugas' },
                { data: 'tempat_pengumpulan', name: 'tempat_pengumpulan' },
                { data: 'deadline', name: 'deadline' },
                { data: 'notes', name: 'notes' },
                { data: 'file_tugas', name: 'file_tugas', orderable: false, searchable: false },
                { data: 'file_jawaban_tugas', name: 'file_jawaban_tugas', orderable: false, searchable: false },
                { data: 'status', name: 'status' },
                { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' }
            ]
        });

        [filterMatkul, filterStatus, filterWaktu].forEach(function (selectEl) {
            selectEl.addEventListener('change', function () {
                syncFilterAppearance();
                tugasTable.ajax.reload();
            });
        });

        resetFilterBtn.addEventListener('click', function () {
            filterMatkul.value = '';
            filterStatus.value = '';
            filterWaktu.value = '';
            syncFilterAppearance();
            tugasTable.ajax.reload();
        });

        const editForm = document.getElementById('editTugasForm');
        const hapusForm = document.getElementById('hapusTugasForm');
        const hapusNama = document.getElementById('hapusTugasNama');

        document.addEventListener('click', function (event) {
            const lihatBtn = event.target.closest('.btn-lihat-tugas');
            if (lihatBtn) {
                document.getElementById('detailNama').textContent = lihatBtn.dataset.nama;
                document.getElementById('detailMatkul').textContent = lihatBtn.dataset.matkul;
                document.getElementById('detailJenis').textContent = lihatBtn.dataset.jenis;
                document.getElementById('detailTempat').textContent = lihatBtn.dataset.tempat;
                document.getElementById('detailDeadline').textContent = lihatBtn.dataset.deadline;
                document.getElementById('detailStatus').textContent = lihatBtn.dataset.status;
                document.getElementById('detailNotes').textContent = lihatBtn.dataset.notes;

                const fileTugasEl = document.getElementById('detailFileTugas');
                if (lihatBtn.dataset.fileTugasUrl) {
                    const link = document.createElement('a');
                    link.href = lihatBtn.dataset.fileTugasUrl;
                    link.className = 'ssp-badge-pill ssp-file-pill';
                    link.textContent = lihatBtn.dataset.fileTugasName;
                    fileTugasEl.replaceChildren(link);
                } else {
                    fileTugasEl.innerHTML = '<span class="ssp-badge-pill ssp-file-empty">Belum ada file</span>';
                }

                const fileJawabanEl = document.getElementById('detailFileJawaban');
                if (lihatBtn.dataset.fileJawabanUrl) {
                    const link = document.createElement('a');
                    link.href = lihatBtn.dataset.fileJawabanUrl;
                    link.className = 'ssp-badge-pill ssp-file-pill';
                    link.textContent = lihatBtn.dataset.fileJawabanName;
                    fileJawabanEl.replaceChildren(link);
                } else {
                    fileJawabanEl.innerHTML = '<span class="ssp-badge-pill ssp-file-empty">Belum ada file</span>';
                }
                return;
            }

            const editBtn = event.target.closest('.btn-edit-tugas');
            if (editBtn) {
                editForm.action = editBtn.dataset.url;
                document.getElementById('editTugasId').value = editBtn.dataset.id;
                document.getElementById('editIdMatkul').value = editBtn.dataset.matkulId;
                document.getElementById('editNamaTugas').value = editBtn.dataset.nama;
                document.getElementById('editJenisTugas').value = editBtn.dataset.jenis;
                document.getElementById('editDeadline').value = editBtn.dataset.deadline;
                document.getElementById('editStatus').value = editBtn.dataset.status;
                document.getElementById('editTempatPengumpulan').value = editBtn.dataset.tempat;
                document.getElementById('editNotes').value = editBtn.dataset.notes;

                const tugasBox = document.getElementById('editCurrentFileTugas');
                const tugasCheck = document.getElementById('hapusFileTugasCheck');
                tugasCheck.checked = false;
                if (editBtn.dataset.fileTugasName) {
                    document.getElementById('editCurrentFileTugasName').textContent = editBtn.dataset.fileTugasName;
                    tugasBox.classList.remove('d-none');
                } else {
                    tugasBox.classList.add('d-none');
                }

                const jawabanBox = document.getElementById('editCurrentFileJawaban');
                const jawabanCheck = document.getElementById('hapusFileJawabanCheck');
                jawabanCheck.checked = false;
                if (editBtn.dataset.fileJawabanName) {
                    document.getElementById('editCurrentFileJawabanName').textContent = editBtn.dataset.fileJawabanName;
                    jawabanBox.classList.remove('d-none');
                } else {
                    jawabanBox.classList.add('d-none');
                }
                return;
            }

            const hapusBtn = event.target.closest('.btn-hapus-tugas');
            if (hapusBtn) {
                hapusForm.action = hapusBtn.dataset.url;
                hapusNama.textContent = hapusBtn.dataset.nama;
                return;
            }

            const statusBtn = event.target.closest('.btn-ubah-status');
            if (statusBtn) {
                fetch(statusBtn.dataset.url, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ status: statusBtn.dataset.status })
                }).then(function (response) {
                    if (response.ok) {
                        tugasTable.ajax.reload(null, false);
                    }
                });
            }
        });

        @if ($errors->any())
            const mode = @json(old('_form_mode'));
            if (mode === 'create') {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('tambahTugasModal')).show();
            } else if (mode === 'edit') {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('editTugasModal')).show();
            }
        @endif
    });
</script>
@endpush
