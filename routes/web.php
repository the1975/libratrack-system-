<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StudentController;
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

    // Modul 5A: Manajemen Mahasiswa
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
    Route::post('/students', [StudentController::class, 'store'])->name('students.store');
    Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
    Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
    Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
    Route::patch('/students/{student}/toggle-status', [StudentController::class, 'toggleStatus'])->name('students.toggle-status');

    // Placeholder sementara sebelum Tahap 5B-5E
    Route::get('/devices', fn () => view('admin.placeholder', ['title' => 'Perangkat RFID']))->name('devices.index');
    Route::get('/visits', fn () => view('admin.placeholder', ['title' => 'Riwayat Kunjungan']))->name('visits.index');
    Route::get('/reports', fn () => view('admin.placeholder', ['title' => 'Laporan']))->name('reports.index');
    Route::get('/settings', fn () => view('admin.placeholder', ['title' => 'Pengaturan']))->name('settings.index');
});
