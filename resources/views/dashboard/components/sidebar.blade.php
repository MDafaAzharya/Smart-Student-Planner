@php
    $account = auth()->user();
    $isAdmin = $account?->isAdmin() ?? false;
    $dashboardRoute = $isAdmin ? route('admin.dashboard') : route('dashboard');
    $isDashboardActive = request()->routeIs('dashboard', 'admin.dashboard');
    $isTugasActive = request()->routeIs('user.tugas.*');
    $isJadwalActive = request()->routeIs('user.jadwal-belajar.*');
    $isScheduleActive = request()->routeIs('user.schedule.*');
    $isMatkulActive = request()->routeIs('user.mata-kuliah.*');
    $isAdminUsersActive = request()->routeIs('admin.users.*');
@endphp

<aside class="ssp-sidebar" aria-label="Navigasi utama">
    <a href="{{ $dashboardRoute }}" class="ssp-sidebar-brand">
        <img src="{{ asset('assets/logo/SSP.png') }}" alt="Smart Student Planner">
    </a>

    <div class="ssp-sidebar-section">
        <div class="ssp-sidebar-label">Menu Utama</div>
        <ul class="ssp-nav-list">
            <li>
                <a href="{{ $dashboardRoute }}" class="ssp-nav-link {{ $isDashboardActive ? 'active' : '' }}">
                    <span class="ssp-nav-icon" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="7" height="7" x="3" y="3" rx="1"/>
                            <rect width="7" height="7" x="14" y="3" rx="1"/>
                            <rect width="7" height="7" x="14" y="14" rx="1"/>
                            <rect width="7" height="7" x="3" y="14" rx="1"/>
                        </svg>
                    </span>
                    <span class="ssp-nav-text">Dashboard</span>
                </a>
            </li>

            @if ($isAdmin)
                <li>
                    <a href="{{ route('admin.users.index') }}" class="ssp-nav-link {{ $isAdminUsersActive ? 'active' : '' }}">
                        <span class="ssp-nav-icon" aria-hidden="true">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        </span>
                        <span class="ssp-nav-text">Management User</span>
                    </a>
                </li>
            @else
                <li>
                    <a href="{{ route('user.tugas.index') }}" class="ssp-nav-link {{ $isTugasActive ? 'active' : '' }}">
                        <span class="ssp-nav-icon" aria-hidden="true">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="18" x="3" y="3" rx="2"/>
                                <path d="M9 12h6"/>
                                <path d="M9 8h6"/>
                                <path d="M9 16h4"/>
                            </svg>
                        </span>
                        <span class="ssp-nav-text">Manajemen Tugas</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('user.jadwal-belajar.index') }}" class="ssp-nav-link {{ $isJadwalActive ? 'active' : '' }}">
                        <span class="ssp-nav-icon" aria-hidden="true">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                            </svg>
                        </span>
                        <span class="ssp-nav-text">Manajemen Jadwal Belajar</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('user.schedule.index') }}" class="ssp-nav-link {{ $isScheduleActive ? 'active' : '' }}">
                        <span class="ssp-nav-icon" aria-hidden="true">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                                <line x1="16" x2="16" y1="2" y2="6"/>
                                <line x1="8" x2="8" y1="2" y2="6"/>
                                <line x1="3" x2="21" y1="10" y2="10"/>
                            </svg>
                        </span>
                        <span class="ssp-nav-text">Schedule</span>
                    </a>
                </li>
            @endif
        </ul>

        @if (!$isAdmin)
            <div class="ssp-sidebar-label mt-4">Master Data</div>
            <ul class="ssp-nav-list">
                <li>
                    <a href="{{ route('user.mata-kuliah.index') }}" class="ssp-nav-link {{ $isMatkulActive ? 'active' : '' }}">
                        <span class="ssp-nav-icon" aria-hidden="true">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
                            </svg>
                        </span>
                        <span class="ssp-nav-text">Mata Kuliah</span>
                    </a>
                </li>
            </ul>
        @endif
    </div>

    <div class="ssp-sidebar-footer d-none d-lg-flex">
        <button
            type="button"
            id="sspSidebarCollapseBtn"
            class="ssp-collapse-btn"
            aria-label="Kecilkan atau lebarkan sidebar"
            title="Toggle sidebar"
        >
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <path d="m11 17-5-5 5-5"/>
                <path d="m18 17-5-5 5-5"/>
            </svg>
        </button>
    </div>
</aside>
