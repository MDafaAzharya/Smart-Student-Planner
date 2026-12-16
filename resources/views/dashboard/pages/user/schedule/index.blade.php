@extends('dashboard.layouts.app')

@section('Title', 'Schedule - Smart Student Planner')

@push('style')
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

    .ssp-type-select-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
    }

    .ssp-type-select-icon {
        position: absolute;
        left: 0.9rem;
        color: #FFFFFF;
        pointer-events: none;
        display: inline-flex;
    }

    .ssp-type-select {
        appearance: none;
        -webkit-appearance: none;
        background-color: var(--ssp-shell);
        border: 1px solid var(--ssp-shell);
        color: #FFFFFF;
        font-size: 0.82rem;
        font-weight: 600;
        padding: 0.48rem 2.2rem 0.48rem 2.2rem;
        border-radius: 999px;
        cursor: pointer;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='13' height='13' viewBox='0 0 24 24' fill='none' stroke='%23FFFFFF' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.85rem center;
    }

    .ssp-type-select:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(22, 58, 112, 0.18);
    }

    .ssp-filter-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.65rem;
        margin-bottom: 1.05rem;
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
        padding: 0.44rem 2.1rem 0.44rem 2.15rem;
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

    /* Calendar Toolbar */
    .ssp-cal-bar {
        background-color: var(--ssp-shell);
        color: #FFFFFF;
        border-radius: 12px;
        padding: 0.5rem 0.75rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.85rem;
    }

    .ssp-cal-nav-btn {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        border: 0;
        background-color: rgba(255, 255, 255, 0.14);
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }

    .ssp-cal-nav-btn:hover {
        background-color: rgba(255, 255, 255, 0.26);
    }

    .ssp-cal-period {
        font-size: 0.96rem;
        font-weight: 700;
        letter-spacing: 0.01em;
    }

    .ssp-view-switch {
        background-color: rgba(255, 255, 255, 0.12);
        border-radius: 999px;
        padding: 2px;
        display: inline-flex;
        align-items: center;
        gap: 2px;
    }

    .ssp-view-btn {
        border: 0;
        background: transparent;
        color: #CBD5E1;
        font-size: 0.76rem;
        font-weight: 600;
        padding: 0.28rem 0.75rem;
        border-radius: 999px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .ssp-view-btn.active {
        background-color: var(--ssp-secondary);
        color: #FFFFFF;
    }

    /* Calendar Grid */
    .ssp-cal-card {
        background-color: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    }

    .ssp-cal-scroll {
        overflow-x: auto;
    }

    .ssp-cal-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(105px, 1fr));
        min-width: 735px;
    }

    .ssp-cal-weekday {
        background-color: var(--ssp-shell);
        color: #FFFFFF;
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-align: center;
        padding: 0.6rem 0.4rem;
        border-right: 1px solid rgba(255, 255, 255, 0.08);
    }

    .ssp-cal-weekday:last-child {
        border-right: 0;
    }

    .ssp-cal-cell {
        min-height: 108px;
        border-right: 1px solid #EEF2F6;
        border-bottom: 1px solid #EEF2F6;
        padding: 0.45rem;
        display: flex;
        flex-direction: column;
        gap: 0.28rem;
        background-color: #FFFFFF;
    }

    .ssp-cal-cell.is-week {
        min-height: 240px;
    }

    .ssp-cal-cell.is-empty {
        background-color: #FAFBFD;
    }

    .ssp-cal-cell:nth-child(7n) {
        border-right: 0;
    }

    .ssp-cal-day-num {
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--ssp-text-dark);
        width: 24px;
        height: 24px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin-bottom: 0.1rem;
    }

    .ssp-cal-day-num.is-today {
        background-color: var(--ssp-secondary);
        color: #FFFFFF;
        font-weight: 700;
    }

    .ssp-cal-event {
        display: block;
        width: 100%;
        text-align: left;
        border: 1px solid transparent;
        border-radius: 6px;
        padding: 0.22rem 0.45rem;
        font-size: 0.71rem;
        font-weight: 600;
        line-height: 1.25;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        cursor: pointer;
        transition: transform 0.1s ease, box-shadow 0.15s ease;
    }

    .ssp-cal-event:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.1);
    }

    .ssp-cal-event.is-selected {
        outline: 2px solid var(--ssp-shell);
        outline-offset: 1px;
    }

    .ssp-cal-event.is-completed {
        opacity: 0.72;
        text-decoration: line-through;
    }

    .ssp-event-tugas {
        background-color: var(--ssp-secondary);
        color: #FFFFFF;
        border-color: var(--ssp-secondary);
    }

    .ssp-event-ujian {
        background-color: #F0F9FF;
        color: var(--ssp-primary);
        border-color: var(--ssp-secondary);
    }

    .ssp-event-belajar {
        background-color: #FEF9EB;
        color: #92400E;
        border-color: var(--ssp-accent);
    }

    .ssp-event-urgent {
        background-color: #FEE2E2;
        color: #DC2626;
        border-color: #FECACA;
    }

    .ssp-legend-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 1.2rem;
        margin-top: 0.85rem;
        font-size: 0.76rem;
        color: var(--ssp-text-muted);
    }

    .ssp-legend-box {
        width: 12px;
        height: 12px;
        border-radius: 3px;
        display: inline-block;
    }

    /* Right Panel */
    .ssp-detail-panel {
        background-color: var(--ssp-shell);
        color: #FFFFFF;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 16px rgba(13, 35, 70, 0.14);
        margin-bottom: 1.15rem;
    }

    .ssp-detail-empty-icon {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background-color: rgba(56, 182, 160, 0.16);
        color: var(--ssp-secondary);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.85rem;
    }

    .ssp-deadline-card {
        background-color: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        padding: 1.15rem 1.25rem;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    }

    .ssp-deadline-item {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        padding: 0.65rem 0.75rem;
        border-radius: 12px;
        border: 1px solid #EEF2F6;
        background-color: #FAFBFD;
        cursor: pointer;
        width: 100%;
        text-align: left;
        transition: all 0.15s ease;
        position: relative;
        overflow: hidden;
    }

    .ssp-deadline-item:hover {
        background-color: #F1F5F9;
        border-color: #CBD5E1;
    }

    .ssp-deadline-item.is-selected {
        border-color: var(--ssp-secondary);
        background-color: #F0FDFB;
    }

    .ssp-date-badge {
        width: 42px;
        height: 44px;
        border-radius: 10px;
        background-color: var(--ssp-shell);
        color: #FFFFFF;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        line-height: 1.1;
    }

    .ssp-date-badge-month {
        font-size: 0.6rem;
        font-weight: 600;
        color: #93C5FD;
        text-transform: uppercase;
    }

    .ssp-date-badge-day {
        font-size: 0.98rem;
        font-weight: 700;
    }

    .ssp-deadline-bar {
        width: 4px;
        align-self: stretch;
        border-radius: 4px;
        flex-shrink: 0;
    }

    .ssp-bar-tugas { background-color: var(--ssp-secondary); }
    .ssp-bar-ujian { background-color: var(--ssp-primary); }
    .ssp-bar-belajar { background-color: var(--ssp-accent); }
    .ssp-bar-urgent { background-color: #F87171; }

    /* Floating Action Button */
    .ssp-fab-wrap {
        position: fixed;
        right: 1.75rem;
        bottom: 1.75rem;
        z-index: 1030;
    }

    .ssp-fab-btn {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background-color: var(--ssp-secondary);
        color: #FFFFFF;
        border: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 18px rgba(56, 182, 160, 0.35);
        cursor: pointer;
        transition: transform 0.15s ease, filter 0.15s ease;
    }

    .ssp-fab-btn:hover {
        transform: scale(1.05);
        filter: brightness(0.95);
    }
</style>
@endpush

@section('content')
<div class="row g-4 align-items-start">
    {{-- Left Column: Calendar --}}
    <div class="col-xl-8 col-lg-8">
        <div class="ssp-module-header">
            <div class="ssp-module-title-wrap">
                <span class="ssp-module-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                        <line x1="16" x2="16" y1="2" y2="6"/>
                        <line x1="8" x2="8" y1="2" y2="6"/>
                        <line x1="3" x2="21" y1="10" y2="10"/>
                    </svg>
                </span>
                <h1 class="ssp-module-title">Schedule</h1>
            </div>

            <div class="ssp-type-select-wrap">
                <span class="ssp-type-select-icon" aria-hidden="true">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
                    </svg>
                </span>
                <select id="filterTipe" class="ssp-type-select" aria-label="Filter jenis aktivitas">
                    <option value="">Semua Aktivitas</option>
                    <option value="tugas">Tugas &amp; Ujian</option>
                    <option value="jadwal_belajar">Jadwal Belajar</option>
                </select>
            </div>
        </div>

        {{-- Filter Bar --}}
        <div class="ssp-filter-bar">
            <div id="filterMatkulWrap" class="ssp-filter-select-wrap">
                <span class="ssp-filter-select-icon" aria-hidden="true">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
                    </svg>
                </span>
                <select id="filterMatkul" class="ssp-filter-select" aria-label="Filter mata kuliah">
                    <option value="">Filter mata kuliah</option>
                    @foreach ($mataKuliahs as $matkul)
                        <option value="{{ $matkul->id_mata_kuliah }}">
                            {{ $matkul->nama_mata_kuliah }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="filterWaktuWrap" class="ssp-filter-select-wrap">
                <select id="filterWaktu" class="ssp-filter-select has-no-icon" aria-label="Filter kategori waktu">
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

        {{-- Calendar Navigation Bar --}}
        <div class="ssp-cal-bar">
            <button type="button" id="calPrevBtn" class="ssp-cal-nav-btn" aria-label="Periode sebelumnya" title="Sebelumnya">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6"/>
                </svg>
            </button>

            <div id="calPeriodLabel" class="ssp-cal-period">
                {{ $initialData['period_label'] }}
            </div>

            <div class="d-flex align-items-center gap-2">
                <div class="ssp-view-switch" role="group" aria-label="Tampilan kalender">
                    <button type="button" class="ssp-view-btn" data-view="week">Minggu</button>
                    <button type="button" class="ssp-view-btn active" data-view="month">Bulan</button>
                </div>

                <button type="button" id="calNextBtn" class="ssp-cal-nav-btn" aria-label="Periode berikutnya" title="Berikutnya">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Calendar Grid --}}
        <div class="ssp-cal-card">
            <div class="ssp-cal-scroll">
                <div class="ssp-cal-grid">
                    <div class="ssp-cal-weekday">MIN</div>
                    <div class="ssp-cal-weekday">SEN</div>
                    <div class="ssp-cal-weekday">SEL</div>
                    <div class="ssp-cal-weekday">RAB</div>
                    <div class="ssp-cal-weekday">KAM</div>
                    <div class="ssp-cal-weekday">JUM</div>
                    <div class="ssp-cal-weekday">SAB</div>
                </div>
                <div id="calGridBody" class="ssp-cal-grid"></div>
            </div>
        </div>

        <div class="ssp-legend-row">
            <div class="d-flex align-items-center gap-2">
                <span class="ssp-legend-box" style="background-color: var(--ssp-secondary);"></span>
                <span>Tugas</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="ssp-legend-box" style="background-color: #F0F9FF; border: 1px solid var(--ssp-secondary);"></span>
                <span>Ujian</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="ssp-legend-box" style="background-color: #FEF9EB; border: 1px solid var(--ssp-accent);"></span>
                <span>Jadwal Belajar</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="ssp-legend-box" style="background-color: #FEE2E2; border: 1px solid #FECACA;"></span>
                <span>Terlambat / Mendesak</span>
            </div>
        </div>
    </div>

    {{-- Right Column: Detail Panel + Deadline Mendatang --}}
    <div class="col-xl-4 col-lg-4">
        <div class="ssp-detail-panel">
            <div id="detailEmptyState" class="text-center py-2">
                <div class="ssp-detail-empty-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                        <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                        <path d="M9 12h6"/>
                        <path d="M9 16h4"/>
                    </svg>
                </div>
                <h2 class="fs-5 fw-bold mb-1">Pilih Aktivitas</h2>
                <p class="small mb-0" style="color: #9BB0CF;">
                    Pilih tugas atau jadwal belajar dari kalender untuk melihat detail, lacak kemajuan, atau tandai selesai.
                </p>
            </div>

            <div id="detailActiveState" class="d-none">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                    <span id="panelBadge" class="badge rounded-pill" style="background-color: rgba(56, 182, 160, 0.22); color: #5EEAD4;"></span>
                    <button type="button" id="closeDetailBtn" class="btn-close btn-close-white btn-sm" aria-label="Tutup detail"></button>
                </div>

                <h2 id="panelTitle" class="fs-5 fw-bold mb-1"></h2>
                <div id="panelMatkul" class="small mb-3" style="color: #93C5FD;"></div>

                <div class="d-flex flex-column gap-2 small mb-3" style="color: #E2E8F0;">
                    <div class="d-flex justify-content-between gap-2">
                        <span style="color: #9BB0CF;">Tanggal</span>
                        <span id="panelDate" class="fw-semibold text-end"></span>
                    </div>
                    <div id="panelTempatRow" class="d-flex justify-content-between gap-2 d-none">
                        <span style="color: #9BB0CF;">Tempat</span>
                        <span id="panelTempat" class="fw-semibold text-end"></span>
                    </div>
                    <div id="panelDurasiRow" class="d-flex justify-content-between gap-2 d-none">
                        <span style="color: #9BB0CF;">Durasi</span>
                        <span id="panelDurasi" class="fw-semibold text-end"></span>
                    </div>
                    <div class="d-flex justify-content-between gap-2">
                        <span style="color: #9BB0CF;">Status</span>
                        <span id="panelStatus" class="fw-semibold text-end"></span>
                    </div>
                    <div id="panelNotesRow" class="d-none pt-1 border-top" style="border-color: rgba(255,255,255,0.12) !important;">
                        <div style="color: #9BB0CF;" class="mb-1">Catatan</div>
                        <div id="panelNotes" class="small text-white-50"></div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button
                        type="button"
                        id="panelToggleStatusBtn"
                        class="btn btn-sm flex-grow-1 fw-semibold text-white"
                        style="background-color: var(--ssp-secondary);"
                    >
                        Tandai Selesai
                    </button>
                    <a id="panelManageLink" href="#" class="btn btn-sm btn-outline-light fw-semibold">
                        Kelola
                    </a>
                </div>
            </div>
        </div>

        <div class="ssp-deadline-card">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                <h2 class="fs-6 fw-bold mb-0" style="color: var(--ssp-shell);">Deadline Mendatang</h2>
                <button
                    type="button"
                    id="toggleAllDeadlinesBtn"
                    class="btn btn-sm rounded-pill px-3 py-1 fw-semibold text-white"
                    style="background-color: var(--ssp-secondary); font-size: 0.74rem;"
                >
                    Semua
                </button>
            </div>

            <div id="deadlineList" class="d-flex flex-column gap-2"></div>
        </div>
    </div>
</div>

{{-- Floating Action Button --}}
<div class="ssp-fab-wrap dropup">
    <button
        type="button"
        class="ssp-fab-btn"
        data-bs-toggle="dropdown"
        aria-expanded="false"
        aria-label="Tambah aktivitas baru"
        title="Tambah aktivitas"
    >
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" x2="12" y1="5" y2="19"/>
            <line x1="5" x2="19" y1="12" y2="12"/>
        </svg>
    </button>
    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mb-2">
        <li>
            <a class="dropdown-item small fw-semibold" href="{{ route('user.tugas.index') }}">
                + Tambah Tugas
            </a>
        </li>
        <li>
            <a class="dropdown-item small fw-semibold" href="{{ route('user.jadwal-belajar.index') }}">
                + Tambah Jadwal Belajar
            </a>
        </li>
    </ul>
</div>
@endsection

@push('script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const scheduleUrl = @json(route('user.schedule.index'));
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const state = {
            data: @json($initialData),
            view: @json($initialData['view']),
            anchorDate: @json($initialData['anchor_date']),
            deadlineAll: false,
            selectedUid: null
        };

        const filterTipe = document.getElementById('filterTipe');
        const filterMatkul = document.getElementById('filterMatkul');
        const filterWaktu = document.getElementById('filterWaktu');
        const resetFilterBtn = document.getElementById('resetFilterBtn');
        const calPeriodLabel = document.getElementById('calPeriodLabel');
        const calGridBody = document.getElementById('calGridBody');
        const deadlineList = document.getElementById('deadlineList');
        const toggleAllDeadlinesBtn = document.getElementById('toggleAllDeadlinesBtn');

        const detailEmptyState = document.getElementById('detailEmptyState');
        const detailActiveState = document.getElementById('detailActiveState');
        const panelBadge = document.getElementById('panelBadge');
        const panelTitle = document.getElementById('panelTitle');
        const panelMatkul = document.getElementById('panelMatkul');
        const panelDate = document.getElementById('panelDate');
        const panelTempatRow = document.getElementById('panelTempatRow');
        const panelTempat = document.getElementById('panelTempat');
        const panelDurasiRow = document.getElementById('panelDurasiRow');
        const panelDurasi = document.getElementById('panelDurasi');
        const panelStatus = document.getElementById('panelStatus');
        const panelNotesRow = document.getElementById('panelNotesRow');
        const panelNotes = document.getElementById('panelNotes');
        const panelToggleStatusBtn = document.getElementById('panelToggleStatusBtn');
        const panelManageLink = document.getElementById('panelManageLink');

        function syncFilterAppearance() {
            const pairs = [
                [filterMatkul, document.getElementById('filterMatkulWrap')],
                [filterWaktu, document.getElementById('filterWaktuWrap')]
            ];
            let hasActive = Boolean(filterTipe.value);

            pairs.forEach(function ([selectEl, wrapEl]) {
                const active = Boolean(selectEl.value);
                selectEl.classList.toggle('is-filtered', active);
                wrapEl.classList.toggle('is-filtered', active);
                if (active) hasActive = true;
            });

            resetFilterBtn.classList.toggle('d-none', !hasActive);
        }

        function variantClass(variant) {
            if (variant === 'urgent') return 'ssp-event-urgent';
            if (variant === 'ujian') return 'ssp-event-ujian';
            if (variant === 'belajar') return 'ssp-event-belajar';
            return 'ssp-event-tugas';
        }

        function barClass(variant) {
            if (variant === 'urgent') return 'ssp-bar-urgent';
            if (variant === 'ujian') return 'ssp-bar-ujian';
            if (variant === 'belajar') return 'ssp-bar-belajar';
            return 'ssp-bar-tugas';
        }

        function findActivityByUid(uid) {
            return state.data.activities.find(a => a.uid === uid)
                || state.data.deadlines.find(a => a.uid === uid)
                || null;
        }

        function renderDetailPanel() {
            const item = state.selectedUid ? findActivityByUid(state.selectedUid) : null;
            if (!item) {
                detailEmptyState.classList.remove('d-none');
                detailActiveState.classList.add('d-none');
                return;
            }

            detailEmptyState.classList.add('d-none');
            detailActiveState.classList.remove('d-none');

            panelBadge.textContent = item.kategori_label;
            panelTitle.textContent = item.title;
            panelMatkul.textContent = item.matkul;
            panelDate.textContent = item.date_label;
            panelStatus.textContent = item.status;
            panelManageLink.href = item.manage_url;

            if (item.tempat_pengumpulan) {
                panelTempat.textContent = item.tempat_pengumpulan;
                panelTempatRow.classList.remove('d-none');
            } else {
                panelTempatRow.classList.add('d-none');
            }

            if (item.durasi_belajar) {
                panelDurasi.textContent = item.durasi_belajar;
                panelDurasiRow.classList.remove('d-none');
            } else {
                panelDurasiRow.classList.add('d-none');
            }

            if (item.notes) {
                panelNotes.textContent = item.notes;
                panelNotesRow.classList.remove('d-none');
            } else {
                panelNotesRow.classList.add('d-none');
            }

            panelToggleStatusBtn.textContent = item.is_completed ? 'Tandai Belum Selesai' : 'Tandai Selesai';
            panelToggleStatusBtn.dataset.url = item.status_url;
            panelToggleStatusBtn.dataset.nextStatus = item.next_status;
        }

        function renderCalendar() {
            const payload = state.data;
            calPeriodLabel.textContent = payload.period_label;

            const grouped = {};
            payload.activities.forEach(function (item) {
                if (!grouped[item.date]) grouped[item.date] = [];
                grouped[item.date].push(item);
            });

            calGridBody.innerHTML = '';

            for (let i = 0; i < (payload.leading_empty || 0); i++) {
                const emptyCell = document.createElement('div');
                emptyCell.className = 'ssp-cal-cell is-empty';
                calGridBody.appendChild(emptyCell);
            }

            payload.days_in_range.forEach(function (dayMeta) {
                const cell = document.createElement('div');
                cell.className = 'ssp-cal-cell' + (payload.view === 'week' ? ' is-week' : '');

                const dayHeader = document.createElement('div');
                dayHeader.className = 'ssp-cal-day-num' + (dayMeta.date === payload.today ? ' is-today' : '');
                dayHeader.textContent = dayMeta.day;
                cell.appendChild(dayHeader);

                const dayItems = grouped[dayMeta.date] || [];
                dayItems.forEach(function (item) {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'ssp-cal-event ' + variantClass(item.variant)
                        + (item.is_completed ? ' is-completed' : '')
                        + (state.selectedUid === item.uid ? ' is-selected' : '');
                    btn.textContent = item.title;
                    btn.title = item.title + ' (' + item.kategori_label + ' • ' + item.time_label + ')';
                    btn.dataset.uid = item.uid;
                    btn.addEventListener('click', function () {
                        state.selectedUid = item.uid;
                        renderCalendar();
                        renderDeadlines();
                        renderDetailPanel();
                    });
                    cell.appendChild(btn);
                });

                calGridBody.appendChild(cell);
            });

            const totalCells = (payload.leading_empty || 0) + payload.days_in_range.length;
            const remainder = totalCells % 7;
            if (remainder !== 0) {
                for (let j = 0; j < 7 - remainder; j++) {
                    const trailingCell = document.createElement('div');
                    trailingCell.className = 'ssp-cal-cell is-empty';
                    calGridBody.appendChild(trailingCell);
                }
            }
        }

        function renderDeadlines() {
            const items = state.data.deadlines || [];
            deadlineList.innerHTML = '';

            if (items.length === 0) {
                const emptyEl = document.createElement('div');
                emptyEl.className = 'text-muted small text-center py-3';
                emptyEl.textContent = 'Tidak ada deadline atau jadwal belajar mendatang.';
                deadlineList.appendChild(emptyEl);
                return;
            }

            items.forEach(function (item) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'ssp-deadline-item' + (state.selectedUid === item.uid ? ' is-selected' : '');

                const badge = document.createElement('div');
                badge.className = 'ssp-date-badge';
                const monthEl = document.createElement('span');
                monthEl.className = 'ssp-date-badge-month';
                monthEl.textContent = item.month_short;
                const dayEl = document.createElement('span');
                dayEl.className = 'ssp-date-badge-day';
                dayEl.textContent = item.day_num;
                badge.append(monthEl, dayEl);

                const info = document.createElement('div');
                info.className = 'flex-grow-1 min-w-0';
                const titleEl = document.createElement('div');
                titleEl.className = 'fw-semibold small text-dark text-truncate';
                titleEl.textContent = item.title;
                const subEl = document.createElement('div');
                subEl.className = 'text-muted text-truncate';
                subEl.style.fontSize = '0.74rem';
                subEl.textContent = item.subtitle;
                info.append(titleEl, subEl);

                const bar = document.createElement('span');
                bar.className = 'ssp-deadline-bar ' + barClass(item.variant);

                btn.append(badge, info, bar);
                btn.addEventListener('click', function () {
                    state.selectedUid = item.uid;
                    renderCalendar();
                    renderDeadlines();
                    renderDetailPanel();
                });

                deadlineList.appendChild(btn);
            });
        }

        function fetchScheduleData() {
            const params = new URLSearchParams({
                view: state.view,
                date: state.anchorDate,
                matkul: filterMatkul.value,
                waktu: filterWaktu.value,
                tipe: filterTipe.value,
                deadline_all: state.deadlineAll ? '1' : '0'
            });

            fetch(scheduleUrl + '?' + params.toString(), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .then(response => response.json())
                .then(function (payload) {
                    state.data = payload;
                    state.anchorDate = payload.anchor_date;
                    renderCalendar();
                    renderDeadlines();
                    renderDetailPanel();
                });
        }

        function shiftPeriod(direction) {
            const parts = state.anchorDate.split('-').map(Number);
            const dt = new Date(parts[0], parts[1] - 1, parts[2]);

            if (state.view === 'week') {
                dt.setDate(dt.getDate() + (direction * 7));
            } else {
                dt.setDate(1);
                dt.setMonth(dt.getMonth() + direction);
            }

            const y = dt.getFullYear();
            const m = String(dt.getMonth() + 1).padStart(2, '0');
            const d = String(dt.getDate()).padStart(2, '0');
            state.anchorDate = y + '-' + m + '-' + d;
            fetchScheduleData();
        }

        document.getElementById('calPrevBtn').addEventListener('click', () => shiftPeriod(-1));
        document.getElementById('calNextBtn').addEventListener('click', () => shiftPeriod(1));

        document.querySelectorAll('.ssp-view-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (state.view === this.dataset.view) return;
                state.view = this.dataset.view;
                document.querySelectorAll('.ssp-view-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                fetchScheduleData();
            });
        });

        [filterTipe, filterMatkul, filterWaktu].forEach(function (selectEl) {
            selectEl.addEventListener('change', function () {
                syncFilterAppearance();
                fetchScheduleData();
            });
        });

        resetFilterBtn.addEventListener('click', function () {
            filterTipe.value = '';
            filterMatkul.value = '';
            filterWaktu.value = '';
            syncFilterAppearance();
            fetchScheduleData();
        });

        toggleAllDeadlinesBtn.addEventListener('click', function () {
            state.deadlineAll = !state.deadlineAll;
            this.textContent = state.deadlineAll ? 'Terdekat' : 'Semua';
            fetchScheduleData();
        });

        document.getElementById('closeDetailBtn').addEventListener('click', function () {
            state.selectedUid = null;
            renderCalendar();
            renderDeadlines();
            renderDetailPanel();
        });

        panelToggleStatusBtn.addEventListener('click', function () {
            const url = this.dataset.url;
            const nextStatus = this.dataset.nextStatus;
            if (!url || !nextStatus) return;

            fetch(url, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ status: nextStatus })
            }).then(function (response) {
                if (response.ok) {
                    fetchScheduleData();
                }
            });
        });

        syncFilterAppearance();
        renderCalendar();
        renderDeadlines();
        renderDetailPanel();
    });
</script>
@endpush
