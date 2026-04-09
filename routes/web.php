<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

// --- GUEST ROUTES (Halaman sebelum login) ---
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('welcome');
    });
 // Pastikan middleware sesuai dengan stack trace Anda
Route::middleware(['auth', 'CheckRole:user'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'index'])->name('user.dashboard');
});
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
});

// Logout bisa diakses oleh siapa saja yang sudah login
Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// --- AUTHENTICATED ROUTES (Harus Login) ---
Route::middleware(['auth'])->group(function () {

    // 1. Pintu Masuk Umum (Otomatis redirect sesuai role di Controller)
    Route::get('home', [DashboardController::class, 'index'])->name('home');
    

    // 2. --- ADMIN ROUTES (Hanya untuk Admin) ---
    Route::middleware([CheckRole::class.':admin'])->prefix('admin')->group(function () {
        // Dashboard Utama
        Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/home', [AdminDashboardController::class, 'index'])->name('admin.home');
        
        // Fitur Laporan & Data
        Route::get('/laporan-aspirasi', [AdminDashboardController::class, 'laporanAspirasi'])->name('admin.laporan-aspirasi');
        Route::get('/data-siswa', [SiswaController::class, 'adminIndex'])->name('admin.data-siswa');
        Route::get('/kategori', [KategoriController::class, 'adminIndex'])->name('admin.kategori');
        Route::get('/umpan-balik', [AdminDashboardController::class, 'feedback'])->name('admin.feedback');
        
        // Resource Admin (CRUD Siswa & Kategori)
        Route::resource('siswas', SiswaController::class)->except(['create', 'edit', 'show']);
        Route::resource('kategoris', KategoriController::class)->except(['create', 'edit', 'show']);
    });

    // 3. --- USER ROUTES (Hanya untuk Siswa/Pengadu) ---
    Route::middleware([CheckRole::class.':user'])->group(function () {
        // Dashboard Utama User
        Route::get('/dashboard', [UserController::class, 'index'])->name('user.dashboard');
        
        // Fitur User
        Route::get('user/histori-aspirasi', [UserDashboardController::class, 'historiAspirasi'])->name('user.aspirasi-histori');
        Route::get('user/umpan-balik', [UserDashboardController::class, 'umpanBalik'])->name('user.umpan-balik');
        Route::get('user/progres-perbaikan', [UserDashboardController::class, 'progresPerbaikan'])->name('user.progres-perbaikan');
        
        // Resource Aspirasi
        Route::resource('aspirasis', AspirasiController::class);
        Route::post('aspirasis/{aspirasi}/feedback', [AspirasiController::class, 'updateFeedback'])->name('aspirasi.feedback');
        
        // Cadangan nama rute lama jika masih ada link yang mengarah ke 'dashboard'
        Route::get('dashboard-alias', [UserDashboardController::class, 'index'])->name('dashboard');
    });

});