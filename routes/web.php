<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\AdminController;

// --- HOME ---
Route::get('/', function () {
    return view('welcome');
})->name('home');

// --- AUTH (Login & Register) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'registerPage'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// --- USER DASHBOARD & SUBMISSIONS ---
Route::middleware('auth')->group(function () {
    
    // Dashboard Utama User (Sekaligus menampilkan ringkasan/stats)
    Route::get('/dashboard', [SubmissionController::class, 'index'])->middleware('auth')->name('dashboard');

    // Fitur Cek Plagiasi
    Route::prefix('submissions')->name('submissions.')->group(function () {
        Route::get('/', [SubmissionController::class, 'index'])->name('index'); // Daftar riwayat
        Route::get('/upload', [SubmissionController::class, 'create'])->name('create'); // Halaman upload
        Route::post('/store', [SubmissionController::class, 'store'])->name('store'); // Proses simpan
        Route::get('/{id}/report', [SubmissionController::class, 'report'])->name('report'); // Detail laporan
        
        Route::get('/submissions/export', [SubmissionController::class, 'export'])->name('submissions.export');
    });
});

// --- ADMIN DASHBOARD ---
// Menggunakan middleware 'auth' dan 'admin.check' yang sudah Anda buat
Route::middleware(['auth', 'admin.check'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard Admin
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Manajemen Users
    Route::get('/users', [AdminController::class, 'usersIndex'])->name('users.index');
    
    // Manajemen/Lihat Semua Laporan
    Route::get('/reports', [AdminController::class, 'reportsIndex'])->name('reports.index');
    
});