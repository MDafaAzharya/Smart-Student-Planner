@extends('dashboard.layouts.app')

@section('Title', 'Management User - Smart Student Planner')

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
        filter: brightness(0.94);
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

    .ssp-role-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.24rem 0.72rem;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 600;
        border: 1px solid transparent;
        white-space: nowrap;
    }

    .ssp-role-user {
        background-color: #E6F7F4;
        color: #1D8E7A;
        border-color: #B5EAE0;
    }

    .ssp-role-admin {
        background-color: #EBF2FA;
        color: var(--ssp-primary);
        border-color: #B8CEE8;
    }
</style>
@endpush

@section('content')
<div class="ssp-module-header">
    <div class="ssp-module-title-wrap">
        <span class="ssp-module-icon" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
        </span>
        <h1 class="ssp-module-title">Management User</h1>
    </div>

    <button
        type="button"
        class="btn ssp-btn-add"
        data-bs-toggle="modal"
        data-bs-target="#tambahAkunModal"
    >
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="12" x2="12" y1="5" y2="19"/>
            <line x1="5" x2="19" y1="12" y2="12"/>
        </svg>
        <span>Tambah Akun</span>
    </button>
</div>

{{-- Filter Bar --}}
<div class="ssp-filter-bar">
    <div id="filterRoleWrap" class="ssp-filter-select-wrap">
        <span class="ssp-filter-select-icon" aria-hidden="true">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
            </svg>
        </span>
        <select id="filterRole" class="ssp-filter-select" aria-label="Filter role akun">
            <option value="">Semua Role</option>
            <option value="user">Mahasiswa</option>
            <option value="admin">Admin</option>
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

<div class="ssp-dt-card">
    <div class="table-responsive ssp-table-wrap">
        <table id="managementUserTable" class="table ssp-table">
            <thead>
                <tr>
                    <th style="width: 56px;">No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Pekerjaan</th>
                    <th>No. Telepon</th>
                    <th>Institusi</th>
                    <th style="width: 115px;">Role</th>
                    <th class="text-center" style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah Akun --}}
<div class="modal fade" id="tambahAkunModal" tabindex="-1" aria-labelledby="tambahAkunModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold" style="color: var(--ssp-primary);" id="tambahAkunModalLabel">
                    Tambah Akun Baru
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="createRole" class="form-label small fw-semibold">
                                Role <span class="text-danger">*</span>
                            </label>
                            <select
                                id="createRole"
                                name="role"
                                class="form-select @error('role') is-invalid @enderror"
                                required
                            >
                                <option value="user" {{ old('role', 'user') === 'user' ? 'selected' : '' }}>Mahasiswa (User)</option>
                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="createNama" class="form-label small fw-semibold">
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                id="createNama"
                                name="nama"
                                class="form-control @error('nama') is-invalid @enderror"
                                value="{{ old('nama') }}"
                                placeholder="Masukkan nama lengkap"
                                required
                                maxlength="100"
                            >
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="createEmail" class="form-label small fw-semibold">
                                Email <span class="text-danger">*</span>
                            </label>
                            <input
                                type="email"
                                id="createEmail"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="nama@email.com"
                                required
                                maxlength="255"
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="createPassword" class="form-label small fw-semibold">
                                Password <span class="text-danger">*</span>
                            </label>
                            <input
                                type="password"
                                id="createPassword"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Minimal 8 karakter"
                                required
                                minlength="8"
                            >
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="createPasswordConfirmation" class="form-label small fw-semibold">
                                Konfirmasi Password <span class="text-danger">*</span>
                            </label>
                            <input
                                type="password"
                                id="createPasswordConfirmation"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Ulangi password"
                                required
                                minlength="8"
                            >
                        </div>

                        <div id="studentExtraFields" class="col-12 {{ old('role', 'user') === 'admin' ? 'd-none' : '' }}">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="createPekerjaan" class="form-label small fw-semibold">Pekerjaan</label>
                                    <input
                                        type="text"
                                        id="createPekerjaan"
                                        name="pekerjaan"
                                        class="form-control @error('pekerjaan') is-invalid @enderror"
                                        value="{{ old('pekerjaan') }}"
                                        placeholder="Contoh: Mahasiswa S1"
                                        maxlength="100"
                                    >
                                    @error('pekerjaan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="createNoTelepon" class="form-label small fw-semibold">No. Telepon</label>
                                    <input
                                        type="text"
                                        id="createNoTelepon"
                                        name="no_telepon"
                                        class="form-control @error('no_telepon') is-invalid @enderror"
                                        value="{{ old('no_telepon') }}"
                                        placeholder="Contoh: 081234567890"
                                        maxlength="20"
                                    >
                                    @error('no_telepon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="createInstitusi" class="form-label small fw-semibold">Institusi</label>
                                    <input
                                        type="text"
                                        id="createInstitusi"
                                        name="institusi"
                                        class="form-control @error('institusi') is-invalid @enderror"
                                        value="{{ old('institusi') }}"
                                        placeholder="Contoh: Universitas"
                                        maxlength="150"
                                    >
                                    @error('institusi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm px-4 text-white fw-semibold" style="background-color: var(--ssp-secondary);">
                        Buat Akun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Lihat Detail Akun --}}
<div class="modal fade" id="lihatAkunModal" tabindex="-1" aria-labelledby="lihatAkunModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold" style="color: var(--ssp-primary);" id="lihatAkunModalLabel">
                    Detail Akun
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <dl class="row small mb-0 gy-2">
                    <dt class="col-4 text-muted">Nama</dt>
                    <dd class="col-8 fw-semibold text-dark" id="detailNama"></dd>

                    <dt class="col-4 text-muted">Email</dt>
                    <dd class="col-8" id="detailEmail"></dd>

                    <dt class="col-4 text-muted">Role</dt>
                    <dd class="col-8 fw-semibold" id="detailRole"></dd>

                    <dt class="col-4 text-muted">Pekerjaan</dt>
                    <dd class="col-8" id="detailPekerjaan"></dd>

                    <dt class="col-4 text-muted">No. Telepon</dt>
                    <dd class="col-8" id="detailTelepon"></dd>

                    <dt class="col-4 text-muted">Institusi</dt>
                    <dd class="col-8" id="detailInstitusi"></dd>

                    <dt class="col-4 text-muted">Terdaftar</dt>
                    <dd class="col-8 text-muted" id="detailCreated"></dd>
                </dl>
            </div>

            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-light btn-sm px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Hapus Akun --}}
<div class="modal fade" id="hapusAkunModal" tabindex="-1" aria-labelledby="hapusAkunModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold text-danger" id="hapusAkunModalLabel">
                    Hapus Akun
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form id="hapusAkunForm" method="POST" action="#">
                @csrf
                @method('DELETE')

                <div class="modal-body">
                    <p class="small text-muted mb-0">
                        Apakah Anda yakin ingin menghapus akun <strong class="text-dark" id="hapusAkunNama"></strong>
                        (<span id="hapusAkunEmail"></span>)? Semua data terkait akun ini akan ikut terhapus.
                    </p>
                </div>

                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm px-4 fw-semibold">
                        Ya, Hapus Akun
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
        const filterRole = document.getElementById('filterRole');
        const filterRoleWrap = document.getElementById('filterRoleWrap');
        const resetFilterBtn = document.getElementById('resetFilterBtn');

        function syncFilterAppearance() {
            const active = Boolean(filterRole.value);
            filterRole.classList.toggle('is-filtered', active);
            filterRoleWrap.classList.toggle('is-filtered', active);
            resetFilterBtn.classList.toggle('d-none', !active);
        }

        const userTable = new DataTable('#managementUserTable', {
            processing: true,
            serverSide: true,
            ajax: {
                url: @json(route('admin.users.index')),
                data: function (d) {
                    d.role = filterRole.value;
                }
            },
            order: [[1, 'asc']],
            lengthMenu: [10, 20, 30, 50],
            pagingType: 'simple_numbers',
            language: window.sspDataTableLanguage('Akun'),
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-muted fw-medium' },
                { data: 'nama', name: 'nama' },
                { data: 'email', name: 'accounts.email' },
                { data: 'pekerjaan', name: 'pekerjaan' },
                { data: 'no_telepon', name: 'no_telepon' },
                { data: 'institusi', name: 'institusi' },
                { data: 'role', name: 'accounts.role' },
                { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' }
            ]
        });

        filterRole.addEventListener('change', function () {
            syncFilterAppearance();
            userTable.ajax.reload();
        });

        resetFilterBtn.addEventListener('click', function () {
            filterRole.value = '';
            syncFilterAppearance();
            userTable.ajax.reload();
        });

        const createRoleSelect = document.getElementById('createRole');
        const studentExtraFields = document.getElementById('studentExtraFields');
        if (createRoleSelect && studentExtraFields) {
            createRoleSelect.addEventListener('change', function () {
                studentExtraFields.classList.toggle('d-none', this.value === 'admin');
            });
        }

        const hapusForm = document.getElementById('hapusAkunForm');
        document.addEventListener('click', function (event) {
            const lihatBtn = event.target.closest('.btn-lihat-akun');
            if (lihatBtn) {
                document.getElementById('detailNama').textContent = lihatBtn.dataset.nama;
                document.getElementById('detailEmail').textContent = lihatBtn.dataset.email;
                document.getElementById('detailRole').textContent = lihatBtn.dataset.role;
                document.getElementById('detailPekerjaan').textContent = lihatBtn.dataset.pekerjaan;
                document.getElementById('detailTelepon').textContent = lihatBtn.dataset.telepon;
                document.getElementById('detailInstitusi').textContent = lihatBtn.dataset.institusi;
                document.getElementById('detailCreated').textContent = lihatBtn.dataset.created;
                return;
            }

            const hapusBtn = event.target.closest('.btn-hapus-akun');
            if (hapusBtn) {
                hapusForm.action = hapusBtn.dataset.url;
                document.getElementById('hapusAkunNama').textContent = hapusBtn.dataset.nama;
                document.getElementById('hapusAkunEmail').textContent = hapusBtn.dataset.email;
            }
        });

        @if ($errors->any() && !$errors->has('account'))
            bootstrap.Modal.getOrCreateInstance(document.getElementById('tambahAkunModal')).show();
        @endif
    });
</script>
@endpush
