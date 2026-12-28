<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DisplayTvController;
use App\Http\Controllers\DonasiNaturaController;
use App\Http\Controllers\IdentitasMasjidController;
use App\Http\Controllers\KategoriPenggunaanController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\MusafirController;
use App\Http\Controllers\MustahikController;
use App\Http\Controllers\ProgramMasjidController;
use App\Http\Controllers\TakmirDashboardController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\UserManagementController;
use App\Services\RoleNotificationService;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('takmir.dashboard'));

// Autentikasi Login / Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Display Digital TV Masjid (Kiosk URL Publik & Smart Polling API)
Route::get('/display/{slug}', [DisplayTvController::class, 'show'])->name('display.tv');
Route::get('/api/display/{slug}/state', [DisplayTvController::class, 'state'])->name('api.display.state');

// Panel Takmir & Petugas Jaga 24 Jam (Terproteksi Auth & Role)
Route::middleware(['auth', 'role:superadmin,takmir,marbot'])
    ->prefix('takmir')
    ->name('takmir.')
    ->group(function () {
        Route::get('/', [TakmirDashboardController::class, 'index'])->name('dashboard');
        Route::post('/transaksi', [TakmirDashboardController::class, 'storeTransaksi'])
            ->middleware('role:superadmin,takmir')
            ->name('transaksi.store');
        Route::post('/transaksi/{id}/koreksi', [TakmirDashboardController::class, 'koreksiTransaksi'])
            ->middleware('role:superadmin,takmir')
            ->name('transaksi.koreksi');
        Route::post('/kategori-penggunaan', [TakmirDashboardController::class, 'storeKategoriPenggunaan'])
            ->middleware('role:superadmin,takmir')
            ->name('kategori.store');
        Route::post('/toggle-live', [TakmirDashboardController::class, 'toggleLive'])
            ->middleware('role:superadmin,takmir')
            ->name('toggle-live');
        Route::get('/laporan-jumat', [TakmirDashboardController::class, 'laporanJumat'])->name('laporan-jumat');

        // Superadmin Multi-Tenant (Tambah & Kelola Banyak Masjid dari Web)
        Route::middleware('role:superadmin')->group(function () {
            Route::get('/tenant', [TenantController::class, 'index'])->name('tenant.index');
            Route::post('/tenant', [TenantController::class, 'store'])->name('tenant.store');
            Route::post('/tenant/{id}/switch', [TenantController::class, 'switchActive'])->name('tenant.switch');
        });

        // Master Kategori & Jenis Pengeluaran (Diatur Ketua Takmir sebelum dipakai di Transaksi)
        Route::middleware('role:superadmin,takmir')->group(function () {
            Route::get('/kategori', [KategoriPenggunaanController::class, 'index'])->name('kategori.index');
            Route::post('/kategori', [KategoriPenggunaanController::class, 'store'])->name('kategori.master.store');
            Route::post('/kategori/{id}/toggle', [KategoriPenggunaanController::class, 'toggleActive'])->name('kategori.toggle');

            // Data Master Masjid (ID Utilitas, Pengurus/Marbot/Khatib, Aset Barang)
            Route::get('/master', [MasterDataController::class, 'index'])->name('master.index');
            Route::post('/master/utilitas', [MasterDataController::class, 'storeUtilitas'])->name('master.utilitas.store');
            Route::post('/master/pengurus', [MasterDataController::class, 'storePengurus'])->name('master.pengurus.store');
            Route::post('/master/pengurus/{id}/foto', [MasterDataController::class, 'updateFotoPengurus'])->name('master.pengurus.foto');
            Route::post('/master/aset', [MasterDataController::class, 'storeAset'])->name('master.aset.store');
            Route::post('/master/aset/{id}/foto', [MasterDataController::class, 'updateFotoAset'])->name('master.aset.foto');
            Route::post('/master/aset/{id}/kondisi', [MasterDataController::class, 'updateKondisiAset'])->name('master.aset.kondisi');

            // Identitas & Profil Masjid
            Route::get('/identitas', [IdentitasMasjidController::class, 'index'])->name('identitas.index');
            Route::put('/identitas', [IdentitasMasjidController::class, 'update'])->name('identitas.update');

            // Manajemen Akun Pengguna & Peran
            Route::get('/akun', [UserManagementController::class, 'index'])->name('akun.index');
            Route::post('/akun', [UserManagementController::class, 'store'])->name('akun.store');
            Route::post('/akun/{id}/role', [UserManagementController::class, 'updateRole'])->name('akun.role');
            Route::post('/akun/{id}/toggle', [UserManagementController::class, 'toggleActive'])->name('akun.toggle');
            Route::post('/akun/{id}/reset-password', [UserManagementController::class, 'resetPassword'])->name('akun.reset');

            // Master Program Masjid Dinamis (Tidak bisa dihapus jika sudah punya transaksi)
            Route::get('/program', [ProgramMasjidController::class, 'index'])->name('program.index');
            Route::post('/program', [ProgramMasjidController::class, 'store'])->name('program.store');
            Route::put('/program/{id}', [ProgramMasjidController::class, 'update'])->name('program.update');
            Route::post('/program/{id}/toggle', [ProgramMasjidController::class, 'toggleActive'])->name('program.toggle');
            Route::delete('/program/{id}', [ProgramMasjidController::class, 'destroy'])->name('program.destroy');
        });

        // Modul Data Penerima Manfaat (Mustahik 8 Asnaf & Yatim/Sosial — Privat AES-256)
        Route::middleware('role:superadmin,takmir')->group(function () {
            Route::get('/mustahik', [MustahikController::class, 'index'])->name('mustahik.index');
            Route::post('/mustahik', [MustahikController::class, 'store'])->name('mustahik.store');
            Route::post('/mustahik/{id}/verifikasi', [MustahikController::class, 'verify'])->name('mustahik.verify');
            Route::get('/mustahik/{id}', [MustahikController::class, 'show'])->name('mustahik.show');
        });

        // Modul Masjid Ramah Musafir 24 Jam (OCR + Foto Wajah Terenkripsi AES-256)
        Route::get('/musafir', [MusafirController::class, 'index'])->name('musafir.index');
        Route::post('/musafir', [MusafirController::class, 'store'])->name('musafir.store');
        Route::post('/musafir/{id}/checkout', [MusafirController::class, 'checkout'])->name('musafir.checkout');
        Route::get('/musafir/{id}/foto/{type}', [MusafirController::class, 'viewPhoto'])
            ->middleware('role:superadmin,takmir')
            ->name('musafir.photo');
        Route::get('/musafir/laporan', [MusafirController::class, 'laporan'])->name('musafir.laporan');

        // Modul Donasi Natura (Makanan, Minuman & Sayur/Bahan Masak — Terpisah dari Kas Uang)
        Route::get('/natura', [DonasiNaturaController::class, 'index'])->name('natura.index');
        Route::post('/natura', [DonasiNaturaController::class, 'store'])->name('natura.store');
        Route::post('/natura/{id}/status', [DonasiNaturaController::class, 'updateStatus'])->name('natura.status');

        // Tandai semua notifikasi sesuai peran sudah dibaca
        Route::post('/notifikasi/baca', function () {
            if (auth()->check()) {
                app(RoleNotificationService::class)->markAllRead(auth()->user());
            }

            return back();
        })->name('notifikasi.baca');
    });
