<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;       // Controller baru untuk Logic Redirect Awal
use App\Http\Controllers\PermohonanController; // Controller Utama
use App\Http\Controllers\SuperAdminController; // Controller Dashboard Super Admin
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PekerjaanController;
use App\Http\Controllers\Admin\PermohonanController as AdminPermohonanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. ROOT URL (Logic Redirect dipindah ke HomeController)
Route::get('/', [HomeController::class, 'index'])->name('home');

// 2. GUEST (Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// 3. AUTHENTICATED ROUTES
Route::middleware('auth')->group(function () {

    // --- LOGOUT & PROFILE ---
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // --- SHARED ROUTES (Bisa Diakses User, Admin, Super Admin) ---
    // Dipindahkan KELUAR dari grup role spesifik agar Admin tidak kena 403
    Route::get('/permohonan', [PermohonanController::class, 'index'])->name('permohonan.index');
    Route::get('/ajax/items/search', [PermohonanController::class, 'searchItems'])->name('items.search');

    // CRUD Permohonan (Biasanya User yang input, tapi Admin bisa hapus jika perlu)
    Route::post('/permohonan/store', [PermohonanController::class, 'store'])->name('permohonan.store');
    Route::delete('/permohonan/{id}', [PermohonanController::class, 'destroy'])->name('permohonan.destroy');


    // --- DASHBOARD ROLE: SUPER ADMIN ---
    Route::middleware(['role:super_admin'])->prefix('dashboard/super-admin')->group(function () {
        Route::get('/', [SuperAdminController::class, 'index'])->name('dashboard.super');
    });


    // --- DASHBOARD ROLE: ADMIN ---
    Route::middleware(['role:admin'])->prefix('dashboard/admin')->group(function () {
        // Dashboard
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard.admin');

        // Menu Pekerjaan (Proses -> Selesai)
        Route::get('/pekerjaan', [PekerjaanController::class, 'index'])->name('pekerjaan.index');
        Route::post('/pekerjaan/{id}/update', [PekerjaanController::class, 'updateStatus'])->name('pekerjaan.update');
        
        // Menu Realisasi & Laporan (Placeholder route)
        Route::get('/realisasi', [PekerjaanController::class, 'realisasi'])->name('realisasi.index');
        Route::get('/permohonan-masuk', [AdminPermohonanController::class, 'index'])->name('admin.permohonan.index');
        // AKSI APPROVE & REJECT
    Route::post('/permohonan/{id}/approve', [AdminPermohonanController::class, 'approve'])->name('admin.permohonan.approve');
    Route::post('/permohonan/{id}/reject', [AdminPermohonanController::class, 'reject'])->name('admin.permohonan.reject');
    });


    // --- DASHBOARD ROLE: USER ---
    Route::middleware(['role:user'])->prefix('dashboard/user')->group(function () {
        // Dashboard User (Analitik & Chart)
        Route::get('/', [PermohonanController::class, 'dashboard'])->name('dashboard.user');
    });

});