<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('Title', 'Dashboard - Smart Student Planner')</title>

    <link rel="icon" href="{{ asset('assets/logo/SSP.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --ssp-primary: #163A70;
            --ssp-shell: #0D2346;
            --ssp-shell-border: rgba(255, 255, 255, 0.08);
            --ssp-nav-active: #1B3B6F;
            --ssp-secondary: #38B6A0;
            --ssp-accent: #F2B84B;
            --ssp-canvas: #F8FAFC;
            --ssp-text-dark: #0F172A;
            --ssp-text-muted: #64748B;
            --ssp-sidebar-width: 240px;
            --ssp-sidebar-collapsed-width: 76px;
            --ssp-header-height: 68px;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--ssp-shell);
            color: var(--ssp-text-dark);
            min-height: 100vh;
            margin: 0;
        }

        .ssp-shell {
            display: flex;
            min-height: 100vh;
            background-color: var(--ssp-shell);
        }

        /* Sidebar */
        .ssp-sidebar {
            width: var(--ssp-sidebar-width);
            flex-shrink: 0;
            background-color: var(--ssp-shell);
            color: #E2E8F0;
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--ssp-shell-border);
            transition: width 0.2s ease, transform 0.2s ease;
            z-index: 1040;
        }

        .ssp-sidebar-brand {
            height: var(--ssp-header-height);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem 1.25rem;
            border-bottom: 1px solid var(--ssp-shell-border);
            text-decoration: none;
        }

        .ssp-sidebar-brand img {
            height: 44px;
            width: auto;
            object-fit: contain;
        }

        .ssp-sidebar-section {
            padding: 1.25rem 0.75rem 0.5rem;
            flex: 1;
        }

        .ssp-sidebar-label {
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            color: #7D95B8;
            text-transform: uppercase;
            padding: 0 0.75rem;
            margin-bottom: 0.6rem;
            white-space: nowrap;
            overflow: hidden;
        }

        .ssp-nav-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .ssp-nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.68rem 0.85rem;
            border-radius: 8px;
            color: #B4C5DF;
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            transition: background-color 0.15s ease, color 0.15s ease;
            white-space: nowrap;
            overflow: hidden;
        }

        .ssp-nav-link:hover {
            background-color: rgba(255, 255, 255, 0.06);
            color: #FFFFFF;
        }

        .ssp-nav-link.active {
            background: linear-gradient(90deg, rgba(56, 182, 160, 0.16) 0%, rgba(255, 255, 255, 0.08) 100%);
            color: #FFFFFF;
            font-weight: 600;
            box-shadow: inset 3px 0 0 var(--ssp-secondary);
        }

        .ssp-nav-icon {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 18px;
            height: 18px;
        }

        .ssp-sidebar-footer {
            padding: 0.85rem 1rem;
            border-top: 1px solid var(--ssp-shell-border);
            display: flex;
            align-items: center;
        }

        .ssp-collapse-btn {
            background: transparent;
            border: 0;
            color: #8BA3C7;
            padding: 0.35rem 0.45rem;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease, transform 0.2s ease;
        }

        .ssp-collapse-btn:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
        }

        /* Collapsed Sidebar (Desktop) */
        .ssp-shell.sidebar-collapsed .ssp-sidebar {
            width: var(--ssp-sidebar-collapsed-width);
        }

        .ssp-shell.sidebar-collapsed .ssp-sidebar-label,
        .ssp-shell.sidebar-collapsed .ssp-nav-text {
            display: none;
        }

        .ssp-shell.sidebar-collapsed .ssp-nav-link {
            justify-content: center;
            padding: 0.72rem;
        }

        .ssp-shell.sidebar-collapsed .ssp-collapse-btn svg {
            transform: rotate(180deg);
        }

        /* Main Area */
        .ssp-main-column {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            background-color: var(--ssp-canvas);
        }

        /* Header */
        .ssp-header {
            height: var(--ssp-header-height);
            background-color: #FFFFFF;
            color: var(--ssp-primary);
            padding: 0 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            border-bottom: 1px solid #EEF2F6;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
            position: relative;
            z-index: 1020;
        }

        .ssp-clock-time {
            font-size: 1.05rem;
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: 0.02em;
            color: var(--ssp-primary);
            font-variant-numeric: tabular-nums;
        }

        .ssp-clock-date {
            font-size: 0.75rem;
            color: var(--ssp-text-muted);
            line-height: 1.3;
        }

        .ssp-header-icon-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: #F4F7FA;
            border: 1px solid #E2E8F0;
            color: var(--ssp-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .ssp-header-icon-btn:hover {
            background-color: #EBF2FA;
            border-color: #CBD5E1;
            color: var(--ssp-primary);
        }

        .ssp-user-toggle {
            background: transparent;
            border: 0;
            color: var(--ssp-primary);
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.25rem 0.45rem;
            border-radius: 999px;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .ssp-user-toggle:hover {
            background-color: #F4F7FA;
        }

        .ssp-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background-color: var(--ssp-secondary);
            color: #FFFFFF;
            font-size: 0.85rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .ssp-user-email {
            font-size: 0.83rem;
            font-weight: 600;
            color: var(--ssp-primary);
            max-width: 190px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Content Canvas */
        .ssp-content-surface {
            flex: 1;
            background-color: var(--ssp-canvas);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .ssp-content-body {
            flex: 1;
            padding: 1.75rem 2rem;
        }

        .ssp-breadcrumb-card {
            background-color: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 1.25rem 1.5rem;
        }

        .ssp-page-title {
            color: var(--ssp-primary);
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .ssp-footer {
            padding: 1rem 2rem;
            border-top: 1px solid #E2E8F0;
            color: var(--ssp-text-muted);
            font-size: 0.78rem;
            background-color: #FFFFFF;
        }

        /* Mobile Drawer */
        .ssp-mobile-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background-color: rgba(13, 35, 70, 0.55);
            z-index: 1035;
        }

        @media (max-width: 991.98px) {
            .ssp-sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                transform: translateX(-100%);
            }

            .ssp-shell.sidebar-mobile-open .ssp-sidebar {
                transform: translateX(0);
            }

            .ssp-shell.sidebar-mobile-open .ssp-mobile-backdrop {
                display: block;
            }

            .ssp-content-surface {
                border-top-left-radius: 0;
            }

            .ssp-header {
                padding: 0 1rem;
            }

            .ssp-content-body {
                padding: 1.25rem 1rem;
            }
        }
    </style>

    @stack('style')
</head>
<body>
    <div id="sspAppShell" class="ssp-shell">
        <div id="sspMobileBackdrop" class="ssp-mobile-backdrop"></div>

        @include('dashboard.components.sidebar')

        <div class="ssp-main-column">
            @include('dashboard.components.header')

            <div class="ssp-content-surface">
                <main class="ssp-content-body">
                    @yield('content')
                </main>

                @include('dashboard.components.footer')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const shell = document.getElementById('sspAppShell');
            const collapseBtn = document.getElementById('sspSidebarCollapseBtn');
            const mobileToggleBtn = document.getElementById('sspMobileMenuBtn');
            const mobileBackdrop = document.getElementById('sspMobileBackdrop');

            if (collapseBtn && shell) {
                collapseBtn.addEventListener('click', function () {
                    shell.classList.toggle('sidebar-collapsed');
                });
            }

            if (mobileToggleBtn && shell) {
                mobileToggleBtn.addEventListener('click', function () {
                    shell.classList.toggle('sidebar-mobile-open');
                });
            }

            if (mobileBackdrop && shell) {
                mobileBackdrop.addEventListener('click', function () {
                    shell.classList.remove('sidebar-mobile-open');
                });
            }

            const timeEl = document.getElementById('sspLiveTime');
            const dateEl = document.getElementById('sspLiveDate');

            function updateIndonesianClock() {
                if (!timeEl || !dateEl) return;
                const now = new Date();
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                timeEl.textContent = hours + '.' + minutes;

                const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                const months = [
                    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ];
                dateEl.textContent = days[now.getDay()] + ', ' + now.getDate() + ' ' + months[now.getMonth()];
            }

            updateIndonesianClock();
            setInterval(updateIndonesianClock, 30000);
        });
    </script>
    @stack('script')
</body>
</html>
