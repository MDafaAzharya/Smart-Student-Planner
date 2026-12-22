@extends('dashboard.layouts.app')

@section('Title', 'Master Data Mata Kuliah - Smart Student Planner')

@push('style')
@include('dashboard.components.datatables-styles')
<style>
    .ssp-module-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.5rem;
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
        font-size: 1.4rem;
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
        padding: 0.55rem 1.15rem;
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

    .ssp-count-pill {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.7rem;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 600;
        background-color: #EBF2FA;
        color: var(--ssp-primary);
        border: 1px solid #C8D9EE;
    }
</style>
@endpush

@section('content')
<div class="ssp-module-header">
    <div class="ssp-module-title-wrap">
        <span class="ssp-module-icon" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
            </svg>
        </span>
        <h1 class="ssp-module-title">Master Data Mata Kuliah</h1>
    </div>

    <button
        type="button"
        class="btn ssp-btn-add"
        data-bs-toggle="modal"
        data-bs-target="#tambahMatkulModal"
    >
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="12" x2="12" y1="5" y2="19"/>
            <line x1="5" x2="19" y1="12" y2="12"/>
        </svg>
        <span>Tambah Mata Kuliah</span>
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

<div class="ssp-dt-card">
    <div class="table-responsive ssp-table-wrap">
        <table id="mataKuliahTable" class="table ssp-table">
            <thead>
                <tr>
                    <th style="width: 72px;">No</th>
                    <th>Nama Mata Kuliah</th>
                    <th style="width: 160px;">Jumlah Tugas</th>
                    <th class="text-center" style="width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah Mata Kuliah --}}
<div class="modal fade" id="tambahMatkulModal" tabindex="-1" aria-labelledby="tambahMatkulModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold" style="color: var(--ssp-primary);" id="tambahMatkulModalLabel">
                    Tambah Mata Kuliah
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form method="POST" action="{{ route('user.mata-kuliah.store') }}">
                @csrf
                <input type="hidden" name="_form_mode" value="create">

                <div class="modal-body">
                    <div class="mb-2">
                        <label for="createNamaMataKuliah" class="form-label small fw-semibold">
                            Nama Mata Kuliah <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            id="createNamaMataKuliah"
                            name="nama_mata_kuliah"
                            class="form-control @if(old('_form_mode') === 'create' && $errors->has('nama_mata_kuliah')) is-invalid @endif"
                            placeholder="Contoh: Rekayasa Perangkat Lunak"
                            value="{{ old('_form_mode') === 'create' ? old('nama_mata_kuliah') : '' }}"
                            required
                            maxlength="150"
                        >
                        @if (old('_form_mode') === 'create' && $errors->has('nama_mata_kuliah'))
                            <div class="invalid-feedback">{{ $errors->first('nama_mata_kuliah') }}</div>
                        @endif
                    </div>
                </div>

                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm px-4 text-white fw-semibold" style="background-color: var(--ssp-secondary);">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit Mata Kuliah --}}
<div class="modal fade" id="editMatkulModal" tabindex="-1" aria-labelledby="editMatkulModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold" style="color: var(--ssp-primary);" id="editMatkulModalLabel">
                    Edit Mata Kuliah
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form
                id="editMatkulForm"
                method="POST"
                action="{{ old('_form_mode') === 'edit' && old('_edit_id') ? route('user.mata-kuliah.update', old('_edit_id')) : '#' }}"
            >
                @csrf
                @method('PUT')
                <input type="hidden" name="_form_mode" value="edit">
                <input type="hidden" name="_edit_id" id="editMatkulId" value="{{ old('_edit_id') }}">

                <div class="modal-body">
                    <div class="mb-2">
                        <label for="editNamaMataKuliah" class="form-label small fw-semibold">
                            Nama Mata Kuliah <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            id="editNamaMataKuliah"
                            name="nama_mata_kuliah"
                            class="form-control @if(old('_form_mode') === 'edit' && $errors->has('nama_mata_kuliah')) is-invalid @endif"
                            value="{{ old('_form_mode') === 'edit' ? old('nama_mata_kuliah') : '' }}"
                            required
                            maxlength="150"
                        >
                        @if (old('_form_mode') === 'edit' && $errors->has('nama_mata_kuliah'))
                            <div class="invalid-feedback">{{ $errors->first('nama_mata_kuliah') }}</div>
                        @endif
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

{{-- Modal Hapus Mata Kuliah --}}
<div class="modal fade" id="hapusMatkulModal" tabindex="-1" aria-labelledby="hapusMatkulModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold text-danger" id="hapusMatkulModalLabel">
                    Hapus Mata Kuliah
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form id="hapusMatkulForm" method="POST" action="#">
                @csrf
                @method('DELETE')

                <div class="modal-body">
                    <p class="small text-muted mb-2">
                        Apakah Anda yakin ingin menghapus mata kuliah <strong class="text-dark" id="hapusMatkulNama"></strong>?
                    </p>
                    <p class="small text-danger mb-0 d-none" id="hapusMatkulWarning">
                        Perhatian: Mata kuliah ini memiliki <strong id="hapusMatkulTugasCount"></strong> tugas terkait yang juga akan ikut terhapus.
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
        new DataTable('#mataKuliahTable', {
            processing: true,
            serverSide: true,
            ajax: @json(route('user.mata-kuliah.index')),
            order: [[1, 'asc']],
            lengthMenu: [10, 20, 30, 50],
            pagingType: 'simple_numbers',
            language: window.sspDataTableLanguage('Mata Kuliah'),
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-muted fw-medium' },
                { data: 'nama_mata_kuliah', name: 'nama_mata_kuliah' },
                { data: 'tugas_count', name: 'tugas_count', searchable: false },
                { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' }
            ]
        });

        const editForm = document.getElementById('editMatkulForm');
        const editIdInput = document.getElementById('editMatkulId');
        const editNamaInput = document.getElementById('editNamaMataKuliah');
        const hapusForm = document.getElementById('hapusMatkulForm');
        const hapusNama = document.getElementById('hapusMatkulNama');
        const hapusWarning = document.getElementById('hapusMatkulWarning');
        const hapusTugasCount = document.getElementById('hapusMatkulTugasCount');

        document.addEventListener('click', function (event) {
            const editBtn = event.target.closest('.btn-edit-matkul');
            if (editBtn) {
                editForm.action = editBtn.dataset.url;
                editIdInput.value = editBtn.dataset.id;
                editNamaInput.value = editBtn.dataset.nama;
                return;
            }

            const hapusBtn = event.target.closest('.btn-hapus-matkul');
            if (hapusBtn) {
                hapusForm.action = hapusBtn.dataset.url;
                hapusNama.textContent = hapusBtn.dataset.nama;
                const count = parseInt(hapusBtn.dataset.tugasCount || '0', 10);
                if (count > 0) {
                    hapusTugasCount.textContent = count;
                    hapusWarning.classList.remove('d-none');
                } else {
                    hapusWarning.classList.add('d-none');
                }
            }
        });

        @if ($errors->any())
            const mode = @json(old('_form_mode'));
            if (mode === 'create') {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('tambahMatkulModal')).show();
            } else if (mode === 'edit') {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('editMatkulModal')).show();
            }
        @endif
    });
</script>
@endpush
