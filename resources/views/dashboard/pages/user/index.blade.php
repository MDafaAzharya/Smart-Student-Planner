@extends('dashboard.layouts.app')

@section('Title', 'Dashboard - Smart Student Planner')

@push('style')
<style>
    .ssp-dash-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }

    .ssp-dash-title {
        font-size: 1.55rem;
        font-weight: 700;
        color: var(--ssp-shell);
        margin-bottom: 0.15rem;
    }

    .ssp-btn-add {
        background-color: var(--ssp-secondary);
        border: 1px solid var(--ssp-secondary);
        color: #FFFFFF;
        font-size: 0.85rem;
        font-weight: 600;
        padding: 0.55rem 1.2rem;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        text-decoration: none;
        transition: filter 0.15s ease;
    }

    .ssp-btn-add:hover {
        color: var(--ssp-secondary);
        border: 1px solid var(--ssp-secondary);
    }

    .ssp-stat-card {
        background-color: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 1.1rem 1.25rem;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.025);
        height: 100%;
    }

    .ssp-stat-label {
        font-size: 0.82rem;
        font-weight: 500;
        color: var(--ssp-text-muted);
        margin-bottom: 0.45rem;
    }

    .ssp-stat-value-row {
        display: flex;
        align-items: baseline;
        gap: 0.65rem;
    }

    .ssp-stat-number {
        font-size: 1.75rem;
        font-weight: 700;
        line-height: 1;
        font-variant-numeric: tabular-nums;
    }

    .ssp-stat-sub {
        font-size: 0.76rem;
        color: var(--ssp-text-muted);
    }

    .ssp-section-card {
        background-color: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 1.2rem 1.35rem;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.025);
    }

    .ssp-section-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--ssp-shell);
        margin: 0;
    }

    .ssp-pill-link {
        background-color: #E6F7F4;
        color: #1D8E7A;
        border: 1px solid #B5EAE0;
        font-size: 0.74rem;
        font-weight: 600;
        padding: 0.28rem 0.78rem;
        border-radius: 999px;
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .ssp-pill-link:hover {
        background-color: var(--ssp-secondary);
        border-color: var(--ssp-secondary);
        color: #FFFFFF;
    }

    .ssp-deadline-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.85rem;
        padding: 0.75rem 0;
        border-bottom: 1px solid #EEF2F6;
    }

    .ssp-deadline-row:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .ssp-date-box {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background-color: #F1F5F9;
        border: 1px solid #E2E8F0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        line-height: 1.1;
    }

    .ssp-date-box-day {
        font-size: 0.92rem;
        font-weight: 700;
        color: var(--ssp-shell);
    }

    .ssp-date-box-month {
        font-size: 0.62rem;
        font-weight: 600;
        color: var(--ssp-text-muted);
        text-transform: uppercase;
    }

    .ssp-due-pill {
        font-size: 0.73rem;
        font-weight: 600;
        padding: 0.24rem 0.75rem;
        border-radius: 999px;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .ssp-due-normal {
        background-color: #E6F7F4;
        color: #1D8E7A;
        border: 1px solid #B5EAE0;
    }

    .ssp-due-urgent {
        background-color: #FEE2E2;
        color: #DC2626;
        border: 1px solid #FECACA;
    }

    .ssp-today-item {
        background-color: #F8FAFC;
        border: 1px solid #EEF2F6;
        border-left: 3px solid var(--ssp-secondary);
        border-radius: 10px;
        padding: 0.85rem 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }

    .ssp-course-tile {
        display: block;
        background-color: #F8FAFC;
        border: 1px solid #EEF2F6;
        border-radius: 10px;
        padding: 0.75rem 0.85rem;
        text-decoration: none;
        transition: all 0.15s ease;
        height: 100%;
    }

    .ssp-course-tile:hover {
        background-color: #F1F5F9;
        border-color: #CBD5E1;
    }

    .ssp-quick-card {
        background: linear-gradient(145deg, var(--ssp-shell) 0%, var(--ssp-primary) 100%);
        color: #FFFFFF;
        border-radius: 14px;
        padding: 1.35rem;
        box-shadow: 0 4px 16px rgba(13, 35, 70, 0.14);
    }

    .ssp-quick-cta {
        background-color: var(--ssp-secondary);
        border: 1px solid var(--ssp-secondary);
        color: #FFFFFF;
        font-size: 0.85rem;
        font-weight: 600;
        padding: 0.65rem 1rem;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        text-decoration: none;
        transition: filter 0.15s ease;
    }

    .ssp-quick-cta:hover {
        color: #FFFFFF;
        filter: brightness(0.95);
    }

    .ssp-quick-sub-link {
        background-color: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #E2E8F0;
        font-size: 0.76rem;
        font-weight: 600;
        padding: 0.45rem 0.65rem;
        border-radius: 8px;
        text-decoration: none;
        text-align: center;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .ssp-quick-sub-link:hover {
        background-color: rgba(255, 255, 255, 0.16);
        color: #FFFFFF;
    }

    .ssp-profile-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background-color: var(--ssp-secondary);
        color: #FFFFFF;
        font-weight: 700;
        font-size: 1rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')
<nav aria-label="breadcrumb" class="mb-1">
    <ol class="breadcrumb mb-0" style="font-size: 0.74rem;">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}" class="text-decoration-none" style="color: var(--ssp-secondary); font-weight: 600;">
                Home
            </a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
    </ol>
</nav>

<div class="ssp-dash-header">
    <div>
        <h1 class="ssp-dash-title">Dashboard</h1>
        <p class="text-muted small mb-0">
            Ringkasan tugas dan aktivitas belajarmu dalam satu tempat.
        </p>
    </div>

    <a href="{{ route('user.tugas.index') }}" class="ssp-btn-add">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="12" x2="12" y1="5" y2="19"/>
            <line x1="5" x2="19" y1="12" y2="12"/>
        </svg>
        <span>Tambah Tugas</span>
    </a>
</div>

{{-- 4 KPI Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="ssp-stat-card">
            <div class="ssp-stat-label">Total tugas</div>
            <div class="ssp-stat-value-row">
                <span class="ssp-stat-number" style="color: var(--ssp-shell);">{{ $totalTugas }}</span>
                <span class="ssp-stat-sub">Seluruh tugas</span>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="ssp-stat-card">
            <div class="ssp-stat-label">Selesai</div>
            <div class="ssp-stat-value-row">
                <span class="ssp-stat-number" style="color: var(--ssp-secondary);">{{ $selesaiCount }}</span>
                <span class="ssp-stat-sub">Tugas sudah dikerjakan</span>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="ssp-stat-card">
            <div class="ssp-stat-label">Dalam proses</div>
            <div class="ssp-stat-value-row">
                <span class="ssp-stat-number" style="color: var(--ssp-primary);">{{ $prosesCount }}</span>
                <span class="ssp-stat-sub">Sedang dikerjakan</span>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="ssp-stat-card">
            <div class="ssp-stat-label">Perlu perhatian</div>
            <div class="ssp-stat-value-row">
                <span class="ssp-stat-number text-danger">{{ $perluPerhatianCount }}</span>
                <span class="ssp-stat-sub">{{ $terlambatCount }} terlambat • {{ $mendesakCount }} mendesak</span>
            </div>
        </div>
    </div>
</div>

{{-- Main 2-Column Area --}}
<div class="row g-4 align-items-start">
    <div class="col-xl-8 col-lg-8 d-flex flex-column gap-4">
        {{-- Deadline Terdekat --}}
        <div class="ssp-section-card">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                <h2 class="ssp-section-title">Deadline terdekat</h2>
                <a href="{{ route('user.tugas.index') }}" class="ssp-pill-link">Lihat semua</a>
            </div>

            @forelse ($deadlineTerdekat as $tugas)
                @php
                    $isUrgent = in_array($tugas->status, ['Terlambat', 'Mendesak'], true);
                    $daysDiff = today()->diffInDays($tugas->deadline->copy()->startOfDay(), false);
                    if ($isUrgent) {
                        $dueLabel = $tugas->status;
                    } elseif ($daysDiff === 0) {
                        $dueLabel = 'Hari ini';
                    } elseif ($daysDiff === 1) {
                        $dueLabel = 'Besok';
                    } else {
                        $dueLabel = $daysDiff . ' hari lagi';
                    }
                @endphp
                <div class="ssp-deadline-row">
                    <div class="d-flex align-items-center gap-3 min-w-0">
                        <div class="ssp-date-box">
                            <span class="ssp-date-box-day">{{ $tugas->deadline->format('d') }}</span>
                            <span class="ssp-date-box-month">{{ strtoupper($tugas->deadline->translatedFormat('M')) }}</span>
                        </div>
                        <div class="min-w-0">
                            <div class="fw-semibold small text-dark text-truncate">{{ $tugas->nama_tugas }}</div>
                            <div class="text-muted text-truncate" style="font-size: 0.76rem;">
                                {{ $tugas->tempat_pengumpulan ?: ($tugas->mataKuliah?->nama_mata_kuliah ?? '-') }}
                            </div>
                        </div>
                    </div>

                    <span class="ssp-due-pill {{ $isUrgent ? 'ssp-due-urgent' : 'ssp-due-normal' }}">
                        {{ $dueLabel }}
                    </span>
                </div>
            @empty
                <div class="text-center py-4 text-muted small">
                    Belum ada deadline tugas terdekat.
                </div>
            @endforelse
        </div>

        {{-- Jadwal Hari Ini --}}
        <div class="ssp-section-card">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                <h2 class="ssp-section-title">Jadwal hari ini</h2>
                <span class="text-muted small">{{ now()->translatedFormat('j F Y') }}</span>
            </div>

            <div class="d-flex flex-column gap-2">
                @forelse ($jadwalHariIni as $jadwal)
                    @php
                        $isDone = $jadwal->status === \App\Models\JadwalBelajar::STATUS_SELESAI;
                    @endphp
                    <div class="ssp-today-item">
                        <div class="min-w-0">
                            <div class="fw-semibold small text-dark text-truncate">{{ $jadwal->materi }}</div>
                            <div class="text-muted text-truncate" style="font-size: 0.76rem;">
                                {{ $jadwal->mataKuliah?->nama_mata_kuliah ?? '-' }} • {{ $jadwal->durasi_belajar }} menit
                            </div>
                        </div>
                        <span class="ssp-due-pill {{ $isDone ? 'ssp-due-normal' : 'bg-white text-secondary border' }}">
                            {{ $isDone ? 'Selesai' : 'Belum selesai' }}
                        </span>
                    </div>
                @empty
                    <div class="text-center py-3 text-muted small">
                        Belum ada jadwal belajar untuk hari ini.
                        <a href="{{ route('user.jadwal-belajar.index') }}" class="text-decoration-none fw-semibold" style="color: var(--ssp-secondary);">
                            Buat jadwal
                        </a>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Mata Kuliah Saya --}}
        <div class="ssp-section-card">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                <h2 class="ssp-section-title">Mata kuliah saya</h2>
                <span class="text-muted small">{{ $mataKuliahs->count() }} mata kuliah</span>
            </div>

            @if ($mataKuliahs->isNotEmpty())
                <div class="row row-cols-2 row-cols-md-4 g-2">
                    @foreach ($mataKuliahs as $matkul)
                        <div class="col">
                            <a href="{{ route('user.tugas.index') }}" class="ssp-course-tile">
                                <div class="fw-semibold small text-dark text-truncate">{{ $matkul->nama_mata_kuliah }}</div>
                                <div class="text-muted mt-1" style="font-size: 0.72rem;">
                                    {{ $matkul->tugas_count }} tugas • {{ $matkul->jadwal_belajar_count }} jadwal
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-3 text-muted small">
                    Belum ada mata kuliah terdaftar.
                    <a href="{{ route('user.mata-kuliah.index') }}" class="text-decoration-none fw-semibold" style="color: var(--ssp-secondary);">
                        Tambah mata kuliah
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Right Column: Quick Action to Schedule + Profil Pengguna --}}
    <div class="col-xl-4 col-lg-4 d-flex flex-column gap-4">
        <div class="ssp-quick-card">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3" style="width: 34px; height: 34px; background-color: rgba(56, 182, 160, 0.2); color: #5EEAD4;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                        <line x1="16" x2="16" y1="2" y2="6"/>
                        <line x1="8" x2="8" y1="2" y2="6"/>
                        <line x1="3" x2="21" y1="10" y2="10"/>
                    </svg>
                </span>
                <h2 class="fs-6 fw-bold mb-0">Quick Action</h2>
            </div>

            <p class="small mb-3" style="color: #B4C5DF;">
                Lihat kalender akademik, tenggat tugas, dan jadwal belajarmu secara lengkap di halaman Schedule.
            </p>

            <a href="{{ route('user.schedule.index') }}" class="ssp-quick-cta mb-3">
                <span>Lihat Schedule Lengkap</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14"/>
                    <path d="m12 5 7 7-7 7"/>
                </svg>
            </a>

            <div class="row g-2">
                <div class="col-6">
                    <a href="{{ route('user.tugas.index') }}" class="ssp-quick-sub-link d-block">
                        Manajemen Tugas
                    </a>
                </div>
                <div class="col-6">
                    <a href="{{ route('user.jadwal-belajar.index') }}" class="ssp-quick-sub-link d-block">
                        Jadwal Belajar
                    </a>
                </div>
                <div class="col-12">
                    <a href="{{ route('user.mata-kuliah.index') }}" class="ssp-quick-sub-link d-block">
                        Master Data Mata Kuliah
                    </a>
                </div>
            </div>
        </div>

        <div class="ssp-section-card">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                <h2 class="ssp-section-title">Profil pengguna</h2>
                <a href="{{ route('user.profile.index') }}" class="ssp-pill-link">Edit</a>
            </div>

            <div class="d-flex align-items-center gap-3 pb-3 border-bottom" style="border-color: #EEF2F6 !important;">
                @if ($student->profile_picture_url)
                    <img src="{{ $student->profile_picture_url }}" alt="{{ $student->nama }}" class="ssp-profile-avatar" style="object-fit: cover;">
                @else
                    <span class="ssp-profile-avatar">
                        {{ strtoupper(mb_substr($student->nama, 0, 1)) }}
                    </span>
                @endif
                <div class="min-w-0">
                    <div class="fw-bold small text-dark text-truncate">{{ $student->nama }}</div>
                    <div class="text-muted text-truncate" style="font-size: 0.76rem;">{{ $account->email }}</div>
                    @if ($student->institusi)
                        <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ $student->institusi }}</div>
                    @endif
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between pt-3 small">
                <span class="text-muted" style="font-size: 0.76rem;">Akun pribadi</span>
                <span class="fw-semibold" style="color: var(--ssp-secondary); font-size: 0.76rem;">Smart Student Planner</span>
            </div>
        </div>
    </div>
</div>
@endsection
