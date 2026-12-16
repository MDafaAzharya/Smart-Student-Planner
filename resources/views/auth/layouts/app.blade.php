<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('Title', 'Smart Student Planner')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="icon" href="{{ asset('assets/logo/SSP.png') }}">

    <style>
        :root {
            --ssp-primary: #163A70;
            --ssp-primary-hover: #102B54;
            --ssp-secondary: #38B6A0;
            --ssp-secondary-hover: #2D9684;
            --ssp-accent: #F2B84B;
            --ssp-text-muted: #64748B;
            --ssp-input-bg: #F4F7FA;
            --ssp-border: #E2E8F0;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #FFFFFF;
            color: #1E293B;
            min-height: 100vh;
        }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .auth-card {
            width: 100%;
            max-width: 440px;
            background-color: #FFFFFF;
            border: 1px solid #EEF2F6;
            border-radius: 16px;
            box-shadow: 0 12px 40px rgba(22, 58, 112, 0.08);
            padding: 2.5rem 2.25rem;
        }

        @media (max-width: 575.98px) {
            .auth-card {
                padding: 2rem 1.35rem;
            }
        }

        .auth-logo {
            height: 54px;
            width: auto;
            object-fit: contain;
        }

        .auth-accent-bar {
            width: 28px;
            height: 3px;
            background-color: var(--ssp-accent);
            border-radius: 999px;
            margin: 0.9rem auto 0.75rem;
        }

        .auth-title {
            color: var(--ssp-primary);
            font-size: 1.55rem;
            font-weight: 700;
            margin-bottom: 0.45rem;
        }

        .auth-subtitle {
            color: var(--ssp-text-muted);
            font-size: 0.85rem;
            line-height: 1.5;
            margin-bottom: 1.75rem;
        }

        .auth-label {
            color: var(--ssp-primary);
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 0.4rem;
        }

        .auth-input-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .auth-input-icon {
            position: absolute;
            left: 0.9rem;
            color: var(--ssp-text-muted);
            pointer-events: none;
            display: inline-flex;
            align-items: center;
        }

        .auth-input {
            background-color: var(--ssp-input-bg);
            border: 1px solid var(--ssp-border);
            border-radius: 8px;
            padding: 0.65rem 0.9rem 0.65rem 2.6rem;
            font-size: 0.875rem;
            color: #1E293B;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }

        .auth-input.has-toggle {
            padding-right: 2.6rem;
        }

        .auth-input::placeholder {
            color: #94A3B8;
        }

        .auth-input:focus {
            background-color: #FFFFFF;
            border-color: var(--ssp-primary);
            box-shadow: 0 0 0 3px rgba(22, 58, 112, 0.12);
        }

        .auth-input.is-invalid {
            border-color: #DC3545;
            background-image: none;
        }

        .auth-toggle-password {
            position: absolute;
            right: 0.75rem;
            background: transparent;
            border: 0;
            padding: 0.25rem;
            color: var(--ssp-text-muted);
            display: inline-flex;
            align-items: center;
            cursor: pointer;
        }

        .auth-toggle-password:hover {
            color: var(--ssp-primary);
        }

        .auth-forgot-link {
            color: var(--ssp-primary);
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-forgot-link:hover {
            color: var(--ssp-primary-hover);
            text-decoration: underline;
        }

        .btn-ssp-primary {
            background-color: var(--ssp-primary);
            border-color: var(--ssp-primary);
            color: #FFFFFF;
            font-size: 0.9rem;
            font-weight: 600;
            border-radius: 8px;
            padding: 0.7rem 1rem;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-ssp-primary:hover,
        .btn-ssp-primary:focus {
            background-color: var(--ssp-primary-hover);
            border-color: var(--ssp-primary-hover);
            color: #FFFFFF;
        }

        .auth-divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: #94A3B8;
            font-size: 0.78rem;
            margin: 1.35rem 0;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #E2E8F0;
        }

        .auth-divider::before {
            margin-right: 0.75rem;
        }

        .auth-divider::after {
            margin-left: 0.75rem;
        }

        .btn-ssp-google {
            background-color: #FFFFFF;
            border: 1px solid var(--ssp-border);
            color: var(--ssp-primary);
            font-size: 0.875rem;
            font-weight: 600;
            border-radius: 8px;
            padding: 0.68rem 1rem;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-ssp-google:hover {
            background-color: #F8FAFC;
            border-color: #CBD5E1;
            color: var(--ssp-primary);
        }

        .auth-footer {
            color: var(--ssp-text-muted);
            font-size: 0.82rem;
            margin-top: 1.5rem;
            margin-bottom: 0;
        }

        .auth-footer-link {
            color: var(--ssp-secondary);
            font-weight: 600;
            text-decoration: none;
        }

        .auth-footer-link:hover {
            color: var(--ssp-secondary-hover);
            text-decoration: underline;
        }
    </style>

    @stack('style')
</head>
<body>
    <main class="auth-wrapper">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
                button.addEventListener('click', function () {
                    const targetId = button.getAttribute('data-toggle-password');
                    const input = document.getElementById(targetId);
                    if (!input) return;

                    const isHidden = input.type === 'password';
                    input.type = isHidden ? 'text' : 'password';

                    const eyeOpen = button.querySelector('[data-eye-open]');
                    const eyeClosed = button.querySelector('[data-eye-closed]');
                    if (eyeOpen && eyeClosed) {
                        eyeOpen.classList.toggle('d-none', isHidden);
                        eyeClosed.classList.toggle('d-none', !isHidden);
                    }
                });
            });

            document.querySelectorAll('[data-placeholder-notice]').forEach(function (trigger) {
                trigger.addEventListener('click', function (event) {
                    event.preventDefault();
                    const box = document.getElementById('auth-info-notice');
                    const msgEl = document.getElementById('auth-info-notice-text');
                    if (box && msgEl) {
                        msgEl.textContent = trigger.getAttribute('data-placeholder-notice');
                        box.classList.remove('d-none');
                    }
                });
            });
        });
    </script>
    @stack('script')
</body>
</html>
