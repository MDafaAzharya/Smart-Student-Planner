@extends('auth.layouts.app')

@section('Title', 'Lupa Password - Smart Student Planner')

@section('content')
<div class="auth-card">
    @include('auth.components.card-header', [
        'title' => 'Lupa password?',
        'line1' => 'Masukkan email yang terdaftar di akunmu.',
        'line2' => 'Kami akan mengirimkan link untuk mengatur ulang password melalui email.',
    ])

    <form method="POST" action="{{ route('password.email') }}" novalidate>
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

        <button type="submit" class="btn btn-ssp-primary w-100 d-flex align-items-center justify-content-center gap-2">
            <span>Kirim link reset password</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14"/>
                <path d="m12 5 7 7-7 7"/>
            </svg>
        </button>
    </form>

    <p class="auth-footer text-center">
        <a href="{{ route('login') }}" class="auth-footer-link">Kembali ke login</a>
    </p>
</div>
@endsection
