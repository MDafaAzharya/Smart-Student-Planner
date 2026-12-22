@extends('dashboard.layouts.app')

@section('Title', 'Profil Saya - Smart Student Planner')

@push('style')
<style>
    .ssp-profile-welcome {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--ssp-shell);
        margin-bottom: 0.15rem;
    }

    .ssp-profile-date {
        font-size: 0.8rem;
        color: var(--ssp-text-muted);
    }

    .ssp-profile-card {
        background-color: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(15, 23, 42, 0.035);
        overflow: hidden;
    }

    .ssp-profile-banner {
        height: 92px;
        background: linear-gradient(90deg, rgba(22, 58, 112, 0.22) 0%, rgba(56, 182, 160, 0.2) 55%, rgba(242, 184, 75, 0.26) 100%);
        border-bottom: 1px solid #EEF2F6;
    }

    .ssp-profile-body {
        padding: 1.75rem 2rem 2rem;
    }

    @media (max-width: 575.98px) {
        .ssp-profile-body {
            padding: 1.25rem 1.25rem 1.5rem;
        }
    }

    .ssp-profile-avatar-wrap {
        position: relative;
        width: 82px;
        height: 82px;
        flex-shrink: 0;
    }

    .ssp-profile-avatar-lg {
        width: 82px;
        height: 82px;
        border-radius: 50%;
        object-fit: cover;
        background-color: var(--ssp-secondary);
        color: #FFFFFF;
        font-size: 1.75rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 3px solid #FFFFFF;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
    }

    .ssp-avatar-upload-trigger {
        position: absolute;
        right: -2px;
        bottom: -2px;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background-color: var(--ssp-primary);
        color: #FFFFFF;
        border: 2px solid #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.18);
        transition: background-color 0.15s ease;
    }

    .ssp-avatar-upload-trigger:hover {
        background-color: var(--ssp-secondary);
    }

    .ssp-btn-edit {
        background-color: var(--ssp-primary);
        border: 1px solid var(--ssp-primary);
        color: #FFFFFF;
        font-size: 0.84rem;
        font-weight: 600;
        padding: 0.48rem 1.35rem;
        border-radius: 8px;
        transition: filter 0.15s ease;
    }

    .ssp-btn-edit:hover {
        color: #FFFFFF;
        filter: brightness(1.08);
    }

    .ssp-btn-save {
        background-color: var(--ssp-secondary);
        border: 1px solid var(--ssp-secondary);
        color: #FFFFFF;
        font-size: 0.84rem;
        font-weight: 600;
        padding: 0.48rem 1.35rem;
        border-radius: 8px;
        transition: filter 0.15s ease;
    }

    .ssp-btn-save:hover {
        color: #FFFFFF;
        filter: brightness(0.95);
    }

    .ssp-profile-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--ssp-text-dark);
        margin-bottom: 0.42rem;
    }

    .ssp-profile-input {
        background-color: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        padding: 0.65rem 0.9rem;
        font-size: 0.87rem;
        color: var(--ssp-text-dark);
        transition: background-color 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .ssp-profile-input[readonly] {
        color: #475569;
        cursor: default;
    }

    .ssp-profile-input:not([readonly]) {
        background-color: #FFFFFF;
        border-color: #CBD5E1;
    }

    .ssp-profile-input:not([readonly]):focus {
        border-color: var(--ssp-primary);
        box-shadow: 0 0 0 3px rgba(22, 58, 112, 0.1);
    }

    .ssp-email-badge-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #EBF2FA;
        color: var(--ssp-primary);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')
@php
    $isEditingOnLoad = $errors->any();
    $initial = strtoupper(mb_substr($student->nama ?: 'U', 0, 1));
    $avatarUrl = $student->profile_picture_url;
@endphp

<div class="mb-3">
    <h1 class="ssp-profile-welcome">Selamat datang, {{ $student->nama }}</h1>
    <div class="ssp-profile-date">{{ now()->translatedFormat('D, d F Y') }}</div>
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

<div class="ssp-profile-card">
    <div class="ssp-profile-banner"></div>

    <div class="ssp-profile-body">
        <form
            id="profileForm"
            method="POST"
            action="{{ route('user.profile.update') }}"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            {{-- Header Identity Row --}}
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="ssp-profile-avatar-wrap">
                        @if ($avatarUrl)
                            <img
                                id="profileAvatarPreview"
                                src="{{ $avatarUrl }}"
                                alt="{{ $student->nama }}"
                                class="ssp-profile-avatar-lg"
                            >
                            <span id="profileAvatarFallback" class="ssp-profile-avatar-lg d-none">
                                {{ $initial }}
                            </span>
                        @else
                            <img
                                id="profileAvatarPreview"
                                src=""
                                alt="{{ $student->nama }}"
                                class="ssp-profile-avatar-lg d-none"
                            >
                            <span id="profileAvatarFallback" class="ssp-profile-avatar-lg">
                                {{ $initial }}
                            </span>
                        @endif

                        <label
                            for="profilePictureInput"
                            id="avatarCameraBtn"
                            class="ssp-avatar-upload-trigger {{ $isEditingOnLoad ? '' : 'd-none' }}"
                            title="Ganti foto profil"
                        >
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/>
                                <circle cx="12" cy="13" r="3"/>
                            </svg>
                        </label>
                    </div>

                    <div>
                        <div class="fw-bold fs-6 text-dark">{{ $student->nama }}</div>
                        <div class="text-muted small">{{ $account->email }}</div>
                        @if ($student->pekerjaan || $student->institusi)
                            <div class="text-muted" style="font-size: 0.76rem;">
                                {{ collect([$student->pekerjaan, $student->institusi])->filter()->implode(' • ') }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <button
                        type="button"
                        id="enableEditBtn"
                        class="btn ssp-btn-edit {{ $isEditingOnLoad ? 'd-none' : '' }}"
                    >
                        Edit
                    </button>

                    <div id="editActionButtons" class="d-flex align-items-center gap-2 {{ $isEditingOnLoad ? '' : 'd-none' }}">
                        <button type="button" id="cancelEditBtn" class="btn btn-light btn-sm px-3 py-2 fw-semibold">
                            Batal
                        </button>
                        <button type="submit" class="btn ssp-btn-save">
                            Simpan
                        </button>
                    </div>
                </div>
            </div>

            {{-- 2-Column Editable Fields --}}
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="namaInput" class="form-label ssp-profile-label">Nama Lengkap</label>
                    <input
                        type="text"
                        id="namaInput"
                        name="nama"
                        class="form-control ssp-profile-input js-editable-field @error('nama') is-invalid @enderror"
                        value="{{ old('nama', $student->nama) }}"
                        placeholder="Masukkan nama lengkap"
                        {{ $isEditingOnLoad ? '' : 'readonly' }}
                        required
                        maxlength="100"
                    >
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="pekerjaanInput" class="form-label ssp-profile-label">Pekerjaan</label>
                    <input
                        type="text"
                        id="pekerjaanInput"
                        name="pekerjaan"
                        class="form-control ssp-profile-input js-editable-field @error('pekerjaan') is-invalid @enderror"
                        value="{{ old('pekerjaan', $student->pekerjaan) }}"
                        placeholder="Contoh: Mahasiswa S1"
                        {{ $isEditingOnLoad ? '' : 'readonly' }}
                        maxlength="100"
                    >
                    @error('pekerjaan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="noTeleponInput" class="form-label ssp-profile-label">No. Telepon</label>
                    <input
                        type="text"
                        id="noTeleponInput"
                        name="no_telepon"
                        class="form-control ssp-profile-input js-editable-field @error('no_telepon') is-invalid @enderror"
                        value="{{ old('no_telepon', $student->no_telepon) }}"
                        placeholder="Contoh: 081234567890"
                        {{ $isEditingOnLoad ? '' : 'readonly' }}
                        maxlength="20"
                    >
                    @error('no_telepon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="institusiInput" class="form-label ssp-profile-label">Institusi</label>
                    <input
                        type="text"
                        id="institusiInput"
                        name="institusi"
                        class="form-control ssp-profile-input js-editable-field @error('institusi') is-invalid @enderror"
                        value="{{ old('institusi', $student->institusi) }}"
                        placeholder="Contoh: Universitas Indonesia"
                        {{ $isEditingOnLoad ? '' : 'readonly' }}
                        maxlength="150"
                    >
                    @error('institusi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="emailInput" class="form-label ssp-profile-label">Email</label>
                    <input
                        type="email"
                        id="emailInput"
                        name="email"
                        class="form-control ssp-profile-input js-editable-field @error('email') is-invalid @enderror"
                        value="{{ old('email', $account->email) }}"
                        placeholder="nama@email.com"
                        {{ $isEditingOnLoad ? '' : 'readonly' }}
                        required
                        maxlength="255"
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div id="profilePictureFieldWrap" class="col-md-6 {{ $isEditingOnLoad ? '' : 'd-none' }}">
                    <label for="profilePictureInput" class="form-label ssp-profile-label">Foto Profil</label>
                    <input
                        type="file"
                        id="profilePictureInput"
                        name="profile_picture"
                        accept="image/jpeg,image/png,image/webp"
                        class="form-control ssp-profile-input @error('profile_picture') is-invalid @enderror"
                    >
                    <div class="form-text" style="font-size: 0.72rem;">
                        Format JPG, PNG, atau WEBP (maks. 2 MB).
                    </div>
                    @error('profile_picture')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if ($avatarUrl)
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" value="1" id="hapusProfilePictureCheck" name="hapus_profile_picture">
                            <label class="form-check-label small text-danger" for="hapusProfilePictureCheck">
                                Hapus foto profil saat ini
                            </label>
                        </div>
                    @endif
                </div>
            </div>
        </form>

        {{-- Email Summary Section (matching "My email Address" in reference) --}}
        <div class="pt-3 border-top" style="border-color: #EEF2F6 !important;">
            <h2 class="fs-6 fw-bold mb-3" style="color: var(--ssp-shell);">Alamat Email Saya</h2>

            <div class="d-flex align-items-center gap-3">
                <span class="ssp-email-badge-icon" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="20" height="16" x="2" y="4" rx="2"/>
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                    </svg>
                </span>
                <div>
                    <div class="small fw-semibold text-dark">{{ $account->email }}</div>
                    <div class="text-muted" style="font-size: 0.75rem;">
                        Aktif sejak {{ $account->created_at?->translatedFormat('j F Y') ?? '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const enableEditBtn = document.getElementById('enableEditBtn');
        const cancelEditBtn = document.getElementById('cancelEditBtn');
        const editActionButtons = document.getElementById('editActionButtons');
        const avatarCameraBtn = document.getElementById('avatarCameraBtn');
        const pictureWrap = document.getElementById('profilePictureFieldWrap');
        const editableFields = document.querySelectorAll('.js-editable-field');
        const pictureInput = document.getElementById('profilePictureInput');
        const avatarPreview = document.getElementById('profileAvatarPreview');
        const avatarFallback = document.getElementById('profileAvatarFallback');
        const hapusCheck = document.getElementById('hapusProfilePictureCheck');

        const initialValues = {};
        editableFields.forEach(function (field) {
            initialValues[field.name] = field.value;
        });
        const initialAvatarSrc = avatarPreview ? avatarPreview.getAttribute('src') : '';

        function setEditMode(isEditing) {
            editableFields.forEach(function (field) {
                field.readOnly = !isEditing;
            });

            enableEditBtn.classList.toggle('d-none', isEditing);
            editActionButtons.classList.toggle('d-none', !isEditing);
            avatarCameraBtn.classList.toggle('d-none', !isEditing);
            pictureWrap.classList.toggle('d-none', !isEditing);
        }

        enableEditBtn.addEventListener('click', function () {
            setEditMode(true);
            document.getElementById('namaInput').focus();
        });

        cancelEditBtn.addEventListener('click', function () {
            editableFields.forEach(function (field) {
                field.value = initialValues[field.name] ?? '';
                field.classList.remove('is-invalid');
            });
            if (pictureInput) pictureInput.value = '';
            if (hapusCheck) hapusCheck.checked = false;

            if (initialAvatarSrc) {
                avatarPreview.src = initialAvatarSrc;
                avatarPreview.classList.remove('d-none');
                avatarFallback.classList.add('d-none');
            } else {
                avatarPreview.classList.add('d-none');
                avatarFallback.classList.remove('d-none');
            }

            setEditMode(false);
        });

        if (pictureInput) {
            pictureInput.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) return;

                if (hapusCheck) hapusCheck.checked = false;
                avatarPreview.src = URL.createObjectURL(file);
                avatarPreview.classList.remove('d-none');
                avatarFallback.classList.add('d-none');
            });
        }
    });
</script>
@endpush
