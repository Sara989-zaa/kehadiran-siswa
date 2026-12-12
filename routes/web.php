<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfilController;

// ============================================
// ROUTE UNTUK PENGGUNA YANG BELUM LOGIN
// ============================================
Route::middleware('guest')->group(function () {

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

// ============================================
// ROUTE UNTUK PENGGUNA YANG SUDAH LOGIN
// ============================================
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Profil pengguna
    Route::get('/profil', [ProfilController::class, 'edit'])
        ->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])
        ->name('profil.update');

    // CRUD Kelas
    Route::get('/kelas', [KelasController::class, 'index'])
        ->name('kelas.index');
    Route::get('/kelas/tambah', [KelasController::class, 'create'])
        ->name('kelas.create');
    Route::post('/kelas', [KelasController::class, 'store'])
        ->name('kelas.store');
    Route::get('/kelas/{id}/edit', [KelasController::class, 'edit'])
        ->name('kelas.edit');
    Route::put('/kelas/{id}', [KelasController::class, 'update'])
        ->name('kelas.update');
    Route::delete('/kelas/{id}', [KelasController::class, 'destroy'])
        ->name('kelas.destroy');

    // CRUD Siswa
    Route::get('/siswa', [SiswaController::class, 'index'])
        ->name('siswa.index');
    Route::get('/siswa/tambah', [SiswaController::class, 'create'])
        ->name('siswa.create');
    Route::post('/siswa', [SiswaController::class, 'store'])
        ->name('siswa.store');
    Route::get('/siswa/{id}/edit', [SiswaController::class, 'edit'])
        ->name('siswa.edit');
    Route::put('/siswa/{id}', [SiswaController::class, 'update'])
        ->name('siswa.update');
    Route::delete('/siswa/{id}', [SiswaController::class, 'destroy'])
        ->name('siswa.destroy');

    // Export PDF Siswa
    Route::get('/siswa/export-filtered', [SiswaController::class, 'exportFiltered'])
        ->name('siswa.export.filtered');
    Route::get('/siswa/export-all', [SiswaController::class, 'exportAll'])
        ->name('siswa.export.all');

    // CRUD Kehadiran
    Route::get('/kehadiran', [KehadiranController::class, 'index'])
        ->name('kehadiran.index');
    Route::get('/kehadiran/input', [KehadiranController::class, 'create'])
        ->name('kehadiran.create');
    Route::post('/kehadiran', [KehadiranController::class, 'store'])
        ->name('kehadiran.store');
    Route::get('/kehadiran/{id}/edit', [KehadiranController::class, 'edit'])
        ->name('kehadiran.edit');
    Route::put('/kehadiran/{id}', [KehadiranController::class, 'update'])
        ->name('kehadiran.update');
    Route::delete('/kehadiran/{id}', [KehadiranController::class, 'destroy'])
        ->name('kehadiran.destroy');

    // Laporan Kehadiran
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])
        ->name('laporan.pdf');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});