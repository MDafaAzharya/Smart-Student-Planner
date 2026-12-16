@php
    $account = auth()->user();
    $dashboardRoute = $account?->isAdmin() ? route('admin.dashboard') : route('dashboard');
    $isDashboardActive = request()->routeIs('dashboard', 'admin.dashboard');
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
            <li>
                <a href="#" class="ssp-nav-link">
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
                <a href="#" class="ssp-nav-link">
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
                <a href="#" class="ssp-nav-link">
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
        </ul>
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
