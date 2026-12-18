<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Placeholder sementara sebelum Tahap 5
    Route::get('/students', fn () => view('admin.placeholder', ['title' => 'Mahasiswa']))->name('students.index');
    Route::get('/devices', fn () => view('admin.placeholder', ['title' => 'Perangkat RFID']))->name('devices.index');
    Route::get('/visits', fn () => view('admin.placeholder', ['title' => 'Riwayat Kunjungan']))->name('visits.index');
    Route::get('/reports', fn () => view('admin.placeholder', ['title' => 'Laporan']))->name('reports.index');
    Route::get('/settings', fn () => view('admin.placeholder', ['title' => 'Pengaturan']))->name('settings.index');
});
