@php
    $account = auth()->user();
    $displayName = $account?->display_name ?? 'Pengguna';
    $email = $account?->email ?? 'pengguna@email.com';
    $initial = strtoupper(mb_substr($displayName, 0, 1));
    $roleLabel = $account?->isAdmin() ? 'Admin' : 'Mahasiswa';
    $avatarUrl = $account?->isUser() ? $account->user?->profile_picture_url : null;
    $profileRoute = $account?->isUser() ? route('user.profile.index') : '#';
@endphp

<header class="ssp-header">
    <div class="d-flex align-items-center gap-3">
        <button
            type="button"
            id="sspMobileMenuBtn"
            class="ssp-header-icon-btn d-lg-none"
            aria-label="Buka menu navigasi"
        >
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="4" x2="20" y1="12" y2="12"/>
                <line x1="4" x2="20" y1="6" y2="6"/>
                <line x1="4" x2="20" y1="18" y2="18"/>
            </svg>
        </button>

        <div>
            <div id="sspLiveTime" class="ssp-clock-time">{{ now()->format('H.i') }}</div>
            <div id="sspLiveDate" class="ssp-clock-date">{{ now()->translatedFormat('l, j F') }}</div>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2 gap-sm-3">
        <a
            href="{{ $profileRoute }}"
            class="ssp-header-icon-btn text-decoration-none"
            aria-label="Profil dan Pengaturan"
            title="Profil & Pengaturan"
        >
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>
        </a>

        <div class="dropdown">
            <button
                type="button"
                class="ssp-user-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false"
            >
                @if ($avatarUrl)
                    <img src="{{ $avatarUrl }}" alt="{{ $displayName }}" class="ssp-avatar" style="object-fit: cover;">
                @else
                    <span class="ssp-avatar">{{ $initial }}</span>
                @endif
                <span class="ssp-user-email d-none d-sm-inline">{{ $email }}</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m6 9 6 6 6-6"/>
                </svg>
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                <li class="px-3 py-2">
                    <div class="fw-semibold small text-dark">{{ $displayName }}</div>
                    <div class="text-muted" style="font-size: 0.75rem;">{{ $email }}</div>
                    <span class="badge mt-1" style="background-color: var(--ssp-secondary); font-size: 0.68rem;">
                        {{ $roleLabel }}
                    </span>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                @if ($account?->isUser())
                    <li>
                        <a href="{{ route('user.profile.index') }}" class="dropdown-item small fw-semibold d-flex align-items-center gap-2">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            <span>Profil Saya</span>
                        </a>
                    </li>
                @endif
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger small fw-semibold d-flex align-items-center gap-2">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                <polyline points="16 17 21 12 16 7"/>
                                <line x1="21" x2="9" y1="12" y2="12"/>
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
