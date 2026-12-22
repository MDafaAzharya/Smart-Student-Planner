<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\JadwalBelajarController;
use App\Http\Controllers\User\MataKuliahController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\ScheduleController;
use App\Http\Controllers\User\TugasController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

    Route::get('/auth/google/redirect', [AuthController::class, 'redirectToGoogle'])->name('auth.google.redirect');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:user')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('mata-kuliah', MataKuliahController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->names('user.mata-kuliah')
            ->parameters(['mata-kuliah' => 'mata_kuliah']);

        Route::resource('manajemen-tugas', TugasController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->names('user.tugas')
            ->parameters(['manajemen-tugas' => 'tugas']);

        Route::patch('/manajemen-tugas/{tugas}/status', [TugasController::class, 'updateStatus'])
            ->name('user.tugas.status');
        Route::get('/manajemen-tugas/{tugas}/download/{type}', [TugasController::class, 'download'])
            ->whereIn('type', ['tugas', 'jawaban'])
            ->name('user.tugas.download');

        Route::resource('manajemen-jadwal-belajar', JadwalBelajarController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->names('user.jadwal-belajar')
            ->parameters(['manajemen-jadwal-belajar' => 'jadwal_belajar']);

        Route::patch('/manajemen-jadwal-belajar/{jadwal_belajar}/status', [JadwalBelajarController::class, 'updateStatus'])
            ->name('user.jadwal-belajar.status');

        Route::get('/schedule', [ScheduleController::class, 'index'])
            ->name('user.schedule.index');
        Route::get('/schedule/detail/{jenis}/{id}', [ScheduleController::class, 'show'])
            ->whereIn('jenis', ['tugas', 'jadwal_belajar'])
            ->name('user.schedule.detail');

        Route::get('/profile', [ProfileController::class, 'index'])
            ->name('user.profile.index');
        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('user.profile.update');
        Route::get('/profile/avatar', [ProfileController::class, 'avatar'])
            ->name('user.profile.avatar');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/management-user', [UserManagementController::class, 'index'])
            ->name('users.index');
        Route::post('/management-user', [UserManagementController::class, 'store'])
            ->name('users.store');
        Route::delete('/management-user/{account}', [UserManagementController::class, 'destroy'])
            ->name('users.destroy');
    });
});
