@extends('auth.layouts.app')

@section('Title', 'Sign in - Smart Student Planner')

@section('content')
<div class="auth-card">
    @include('auth.components.card-header', [
        'title' => 'Sign in',
        'line1' => 'Selamat datang kembali di SSP!',
        'line2' => 'Siap menata rencana belajarmu hari ini?',
    ])

    <form method="POST" action="{{ route('login.attempt') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label auth-label">Email</label>
            <div class="auth-input-group">
                <span class="auth-input-icon" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="20" height="16" x="2" y="4" rx="2"/>
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                    </svg>
                </span>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control auth-input @error('email') is-invalid @enderror"
                    placeholder="nama@email.com"
                    autocomplete="email"
                    required
                    autofocus
                >
            </div>
            @error('email')
                <div class="invalid-feedback d-block small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-2">
            <label for="password" class="form-label auth-label">Password</label>
            <div class="auth-input-group">
                <span class="auth-input-icon" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                </span>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control auth-input has-toggle @error('password') is-invalid @enderror"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >
                @include('auth.components.password-toggle', ['target' => 'password'])
            </div>
            @error('password')
                <div class="invalid-feedback d-block small">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex justify-content-end mb-3">
            <a
                href="#"
                class="auth-forgot-link"
                data-placeholder-notice="Fitur lupa password belum diaktifkan. Hubungi admin SSP jika membutuhkan bantuan akun."
            >
                Lupa password?
            </a>
        </div>

        <button type="submit" class="btn btn-ssp-primary w-100 d-flex align-items-center justify-content-center gap-2">
            <span>Sign in</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14"/>
                <path d="m12 5 7 7-7 7"/>
            </svg>
        </button>
    </form>

    @include('auth.components.google-button')

    <p class="auth-footer text-center">
        Belum punya akun?
        <a href="{{ route('register') }}" class="auth-footer-link">Daftar sekarang</a>
    </p>
</div>
@endsection
