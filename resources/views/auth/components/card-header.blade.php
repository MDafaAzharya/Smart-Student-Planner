<div class="text-center">
    <img
        src="{{ asset('assets/logo/SSP-Main-Logo.png') }}"
        alt="Smart Student Planner"
        class="auth-logo"
    >
    <div class="auth-accent-bar"></div>
    <h1 class="auth-title">{{ $title }}</h1>
    <p class="auth-subtitle">
        {{ $line1 }}<br>
        {{ $line2 }}
    </p>
</div>

@if (session('status'))
    <div class="alert alert-success py-2 px-3 small mb-3" role="alert">
        {{ session('status') }}
    </div>
@endif

<div id="auth-info-notice" class="alert alert-info py-2 px-3 small mb-3 d-none" role="alert">
    <span id="auth-info-notice-text"></span>
</div>
