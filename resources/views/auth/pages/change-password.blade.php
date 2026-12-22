@extends('auth.layouts.app')

@section('Title', 'Ubah Password - Smart Student Planner')

@section('content')
<div class="auth-card">
    @include('auth.components.card-header', [
        'title' => 'Ubah password',
        'line1' => 'Buat password baru untuk akunmu,',
        'line2' => 'lalu masukkan kembali untuk konfirmasi.',
    ])

    @if ($errors->has('email') || $errors->has('token'))
        <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
            {{ $errors->first('email') ?: $errors->first('token') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ old('email', $email) }}">

        <div class="mb-3">
            <label for="password" class="form-label auth-label">Password baru</label>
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
                    placeholder="Masukkan password baru"
                    autocomplete="new-password"
                    required
                    autofocus
                >
                @include('auth.components.password-toggle', ['target' => 'password'])
            </div>
            @error('password')
                <div class="invalid-feedback d-block small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label auth-label">Konfirmasi password baru</label>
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
                    class="form-control auth-input has-toggle @error('password_confirmation') is-invalid @enderror"
                    placeholder="Ulangi password baru"
                    autocomplete="new-password"
                    required
                >
                @include('auth.components.password-toggle', ['target' => 'password_confirmation'])
            </div>
        </div>

        <button type="submit" class="btn btn-ssp-primary w-100 d-flex align-items-center justify-content-center gap-2">
            <span>Simpan password baru</span>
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
