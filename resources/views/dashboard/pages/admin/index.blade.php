@extends('dashboard.layouts.app')

@section('Title', 'Dashboard Admin - Smart Student Planner')

@push('style')
<style>
    .ssp-dash-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.35rem;
    }

    .ssp-dash-title {
        font-size: 1.55rem;
        font-weight: 700;
        color: var(--ssp-shell);
        margin-bottom: 0.15rem;
    }

    .ssp-btn-manage {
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

    .ssp-btn-manage:hover {
        color: #FFFFFF;
        filter: brightness(0.94);
    }

    .ssp-stat-card {
        background-color: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 1.2rem 1.35rem;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        height: 100%;
    }

    .ssp-stat-label {
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--ssp-text-muted);
        margin-bottom: 0.35rem;
    }

    .ssp-stat-number {
        font-size: 1.85rem;
        font-weight: 700;
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
    }

    .ssp-stat-sub {
        font-size: 0.76rem;
        color: var(--ssp-text-muted);
        margin-top: 0.25rem;
    }

    .ssp-stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .ssp-chart-card {
        background-color: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 1.35rem 1.5rem;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    }

    .ssp-chart-title {
        font-size: 1.02rem;
        font-weight: 700;
        color: var(--ssp-shell);
        margin-bottom: 0.15rem;
    }

    .ssp-range-group {
        background-color: #F1F5F9;
        border-radius: 999px;
        padding: 3px;
        display: inline-flex;
        align-items: center;
        gap: 2px;
    }

    .ssp-range-link {
        font-size: 0.76rem;
        font-weight: 600;
        color: var(--ssp-text-muted);
        padding: 0.32rem 0.8rem;
        border-radius: 999px;
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .ssp-range-link:hover {
        color: var(--ssp-primary);
    }

    .ssp-range-link.active {
        background-color: var(--ssp-shell);
        color: #FFFFFF;
    }

    .ssp-chart-wrap {
        position: relative;
        height: 320px;
        width: 100%;
    }
</style>
@endpush

@section('content')
<nav aria-label="breadcrumb" class="mb-1">
    <ol class="breadcrumb mb-0" style="font-size: 0.74rem;">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.dashboard') }}" class="text-decoration-none" style="color: var(--ssp-secondary); font-weight: 600;">
                Home
            </a>
        </li>
        <li class="breadcrumb-item">Admin</li>
        <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
    </ol>
</nav>

<div class="ssp-dash-header">
    <div>
        <h1 class="ssp-dash-title">Dashboard Admin</h1>
        <p class="text-muted small mb-0">
            Ringkasan akun terdaftar dan pertumbuhan registrasi pengguna harian Smart Student Planner.
        </p>
    </div>

    <a href="{{ route('admin.users.index') }}" class="ssp-btn-manage">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
        <span>Kelola User</span>
    </a>
</div>

{{-- 3 Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="ssp-stat-card">
            <div>
                <div class="ssp-stat-label">Total Akun</div>
                <div class="ssp-stat-number" style="color: var(--ssp-shell);">{{ $totalAkun }}</div>
                <div class="ssp-stat-sub">Seluruh akun terdaftar</div>
            </div>
            <span class="ssp-stat-icon" style="background-color: #EBF2FA; color: var(--ssp-primary);" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </span>
        </div>
    </div>

    <div class="col-md-4">
        <div class="ssp-stat-card">
            <div>
                <div class="ssp-stat-label">Role Admin</div>
                <div class="ssp-stat-number" style="color: var(--ssp-primary);">{{ $totalAdmin }}</div>
                <div class="ssp-stat-sub">Akun administrator</div>
            </div>
            <span class="ssp-stat-icon" style="background-color: #FEF9EB; color: #B45309;" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
            </span>
        </div>
    </div>

    <div class="col-md-4">
        <div class="ssp-stat-card">
            <div>
                <div class="ssp-stat-label">Role User</div>
                <div class="ssp-stat-number" style="color: var(--ssp-secondary);">{{ $totalUser }}</div>
                <div class="ssp-stat-sub">Akun mahasiswa</div>
            </div>
            <span class="ssp-stat-icon" style="background-color: #E6F7F4; color: #1D8E7A;" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                    <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                </svg>
            </span>
        </div>
    </div>
</div>

{{-- Daily Registration Line Chart --}}
<div class="ssp-chart-card">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="ssp-chart-title">Pertambahan User Register per Hari</h2>
            <p class="text-muted small mb-0">
                Total <strong class="text-dark">{{ $periodTotalRegistrations }}</strong> user baru mendaftar dalam {{ $days }} hari terakhir.
            </p>
        </div>

        <div class="ssp-range-group" role="group" aria-label="Rentang hari grafik">
            @foreach ($allowedDays as $optionDays)
                <a
                    href="{{ route('admin.dashboard', ['days' => $optionDays]) }}"
                    class="ssp-range-link {{ $days === $optionDays ? 'active' : '' }}"
                >
                    {{ $optionDays }} Hari
                </a>
            @endforeach
        </div>
    </div>

    <div class="ssp-chart-wrap">
        <canvas id="userRegistrationChart" aria-label="Grafik pertambahan user register per hari" role="img"></canvas>
    </div>
</div>
@endsection

@push('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const canvas = document.getElementById('userRegistrationChart');
        if (!canvas || typeof Chart === 'undefined') return;

        const labels = @json($chartLabels);
        const values = @json($chartValues);
        const fullDates = @json($chartDates);

        const ctx = canvas.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 320);
        gradient.addColorStop(0, 'rgba(56, 182, 160, 0.28)');
        gradient.addColorStop(1, 'rgba(56, 182, 160, 0.01)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'User Register',
                    data: values,
                    borderColor: '#163A70',
                    backgroundColor: gradient,
                    borderWidth: 2.5,
                    tension: 0.32,
                    fill: true,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#38B6A0',
                    pointBorderColor: '#FFFFFF',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#0D2346',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            title: function (items) {
                                const idx = items[0]?.dataIndex ?? 0;
                                return fullDates[idx] || items[0]?.label || '';
                            },
                            label: function (item) {
                                return ' ' + item.parsed.y + ' user mendaftar';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#64748B',
                            font: {
                                size: 11
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            precision: 0,
                            color: '#64748B',
                            font: {
                                size: 11
                            }
                        },
                        grid: {
                            color: '#EEF2F6'
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
