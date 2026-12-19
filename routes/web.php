<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangTemuanController;
use App\Http\Controllers\KlaimController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1')->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [MahasiswaController::class, 'editProfil'])->name('profil.edit');
    Route::put('/profil', [MahasiswaController::class, 'updateProfil'])->name('profil.update');
    Route::get('/klaim/{id}/bukti', [KlaimController::class, 'showBukti'])->name('klaim.bukti');
});

Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/dashboard', [MahasiswaController::class, 'dashboard'])->name('dashboard');
    Route::get('/cari-barang', [MahasiswaController::class, 'cariBarang'])->name('barang.cari');
    Route::get('/barang/{id}', [MahasiswaController::class, 'showBarang'])->name('barang.show');
    Route::get('/riwayat', [MahasiswaController::class, 'riwayat'])->name('riwayat.index');

    // Modul L10: Lapor Barang Temuan (Anggota 1) & Ajukan Klaim (Anggota 2)
    Route::get('/lapor-barang', [BarangTemuanController::class, 'create'])->name('barang.lapor');
    Route::post('/lapor-barang', [BarangTemuanController::class, 'store'])->name('barang.store');
    Route::get('/barang/{id}/klaim', [KlaimController::class, 'create'])->name('klaim.create');
    Route::post('/barang/{id}/klaim', [KlaimController::class, 'store'])->name('klaim.store');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/laporan', [AdminController::class, 'laporanIndex'])->name('laporan');
    Route::get('/laporan/{id}', [AdminController::class, 'laporanShow'])->name('laporan.show');
    Route::post('/laporan/{id}/verifikasi', [AdminController::class, 'verifikasiLaporan'])->name('laporan.verifikasi');

    Route::get('/klaim', [AdminController::class, 'klaimIndex'])->name('klaim');
    Route::post('/klaim/{id}/verifikasi', [AdminController::class, 'verifikasiKlaim'])->name('klaim.verifikasi');

    Route::get('/serah-terima', [AdminController::class, 'serahTerimaIndex'])->name('serah');
    Route::post('/serah-terima/{klaimId}', [AdminController::class, 'storeSerahTerima'])->name('serah.store');
    Route::get('/serah-terima/{id}/berita-acara', [AdminController::class, 'beritaAcara'])->name('serah.berita');

    Route::get('/master', [AdminController::class, 'masterIndex'])->name('master');
    Route::post('/kategori', [AdminController::class, 'storeKategori'])->name('kategori.store');
    Route::put('/kategori/{id}', [AdminController::class, 'updateKategori'])->name('kategori.update');
    Route::delete('/kategori/{id}', [AdminController::class, 'destroyKategori'])->name('kategori.destroy');

    Route::get('/rekap', [AdminController::class, 'rekapIndex'])->name('rekap');
});
