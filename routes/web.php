<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\TagihanController;
use App\Http\Controllers\Admin\WargaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Warga\DashboardController as WargaDashboardController;
use App\Http\Controllers\Warga\ProfilController;
use App\Http\Controllers\Warga\TagihanWargaController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Retribusi Lingkungan RT/RW (WargaCare)
|--------------------------------------------------------------------------
*/

// Halaman utama: redirect otomatis ke dashboard yang tepat atau ke halaman login
Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('warga.dashboard');
    }

    return redirect()->route('login');
});

// Emergency Database Setup Route for Serverless / Cloud
Route::get('/setup-database', function () {
    try {
        Artisan::call('migrate:fresh', [
            '--force' => true,
            '--seed' => true,
        ]);

        return response('<h3>Database Berhasil Dimigrasi & Diseed Otomatis!</h3><p>Akun Admin: <b>081234567890</b> | Password: <b>admin123</b></p><br><a href="/login" style="padding: 10px 20px; background: #2563eb; color: white; border-radius: 6px; text-decoration: none;">Klik di Sini untuk Login</a>');
    } catch (Throwable $e) {
        return response('Gagal migrasi: '.$e->getMessage(), 500);
    }
});

// Autentikasi Guest (Warga & Admin)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Autentikasi User (Semua Role)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/ganti-password', [AuthController::class, 'showChangePasswordForm'])->name('password.change');
    Route::post('/ganti-password', [AuthController::class, 'updatePassword'])->name('password.update');
});

// Rute Khusus Admin / Pengurus RT/RW
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin', 'must.change.password'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Manajemen Warga & Approval
        Route::get('/warga', [WargaController::class, 'index'])->name('warga.index');
        Route::get('/warga/pending', [WargaController::class, 'pending'])->name('warga.pending');
        Route::post('/warga/{user}/approve', [WargaController::class, 'approve'])->name('warga.approve');
        Route::delete('/warga/{user}/reject', [WargaController::class, 'reject'])->name('warga.reject');
        Route::get('/warga/tambah', [WargaController::class, 'create'])->name('warga.create');
        Route::post('/warga/tambah', [WargaController::class, 'store'])->name('warga.store');
        Route::get('/warga/{user}/edit', [WargaController::class, 'edit'])->name('warga.edit');
        Route::put('/warga/{user}', [WargaController::class, 'update'])->name('warga.update');
        Route::delete('/warga/{user}', [WargaController::class, 'destroy'])->name('warga.destroy');
        Route::post('/warga/{user}/toggle-status', [WargaController::class, 'toggleStatus'])->name('warga.toggle-status');
        Route::get('/warga/download-template', [WargaController::class, 'downloadTemplate'])->name('warga.template');
        Route::post('/warga/import-excel', [WargaController::class, 'import'])->name('warga.import');

        // Pengaturan QRIS & Tarif Retribusi
        Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');

        // Manajemen Tagihan Air & Retribusi
        Route::get('/tagihan', [TagihanController::class, 'index'])->name('tagihan.index');
        Route::post('/tagihan/generate-massal', [TagihanController::class, 'generateMassal'])->name('tagihan.generate');
        Route::put('/tagihan/{tagihan}/meteran', [TagihanController::class, 'updateMeteran'])->name('tagihan.meteran');
        Route::get('/tagihan/verifikasi', [TagihanController::class, 'verifikasiList'])->name('tagihan.verifikasi');
        Route::post('/tagihan/{tagihan}/setujui', [TagihanController::class, 'setujui'])->name('tagihan.setujui');
        Route::post('/tagihan/{tagihan}/tolak', [TagihanController::class, 'tolak'])->name('tagihan.tolak');
        Route::post('/tagihan/{tagihan}/bayar-tunai', [TagihanController::class, 'bayarTunai'])->name('tagihan.bayar-tunai');
        Route::get('/tagihan/laporan-pdf', [TagihanController::class, 'exportPdf'])->name('tagihan.pdf');
    });

// Rute Khusus Warga / Masyarakat
Route::prefix('warga')
    ->name('warga.')
    ->middleware(['auth', 'role:masyarakat', 'must.change.password'])
    ->group(function () {
        Route::get('/dashboard', [WargaDashboardController::class, 'index'])->name('dashboard');
        Route::get('/tagihan/{tagihan}', [TagihanWargaController::class, 'show'])->name('tagihan.show');
        Route::post('/tagihan/{tagihan}/bayar', [TagihanWargaController::class, 'uploadBukti'])->name('tagihan.bayar');
        Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
        Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    });
