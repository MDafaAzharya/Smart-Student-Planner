@extends('auth.layouts.app')

@section('Title', 'Register - Smart Student Planner')

@section('content')
<div class="auth-card">
    @include('auth.components.card-header', [
        'title' => 'Register',
        'line1' => 'Selamat datang di SSP!',
        'line2' => 'Mulai menata rencana belajarmu hari ini?',
    ])

    <form method="POST" action="{{ route('register.store') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label for="username" class="form-label auth-label">Username</label>
            <div class="auth-input-group">
                <span class="auth-input-icon" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </span>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username') }}"
                    class="form-control auth-input @error('username') is-invalid @enderror"
                    placeholder="Masukkan username"
                    autocomplete="name"
                    required
                    autofocus
                >
            </div>
            @error('username')
                <div class="invalid-feedback d-block small">{{ $message }}</div>
            @enderror
        </div>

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
                >
            </div>
            @error('email')
                <div class="invalid-feedback d-block small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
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
                    autocomplete="new-password"
                    required
                >
                @include('auth.components.password-toggle', ['target' => 'password'])
            </div>
            @error('password')
                <div class="invalid-feedback d-block small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label auth-label">Confirm password</label>
            <div class="auth-input-group">
                <span class="auth-input-icon" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                </span>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-control auth-input has-toggle"
                    placeholder="Ulangi password"
                    autocomplete="new-password"
                    required
                >
                @include('auth.components.password-toggle', ['target' => 'password_confirmation'])
            </div>
        </div>

        <button type="submit" class="btn btn-ssp-primary w-100 d-flex align-items-center justify-content-center gap-2">
            <span>Register</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14"/>
                <path d="m12 5 7 7-7 7"/>
            </svg>
        </button>
    </form>

    @include('auth.components.google-button')

    <p class="auth-footer text-center">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="auth-footer-link">Masuk sekarang</a>
    </p>
</div>
@endsection
