@extends('dashboard.layouts.app')

@section('Title', 'Dashboard Admin - Smart Student Planner')

@section('content')
<div class="ssp-breadcrumb-card">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-2 small">
            <li class="breadcrumb-item">
                <a href="{{ route('admin.dashboard') }}" class="text-decoration-none" style="color: var(--ssp-secondary); font-weight: 600;">
                    Home
                </a>
            </li>
            <li class="breadcrumb-item">Admin</li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
        </ol>
    </nav>

    <h1 class="ssp-page-title">Dashboard Admin</h1>
    <p class="text-muted small mb-0">
        Ringkasan pengelolaan akun pengguna Smart Student Planner.
    </p>
</div>
@endsection
