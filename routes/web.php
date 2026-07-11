<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\JurusanController as AdminJurusanController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PendaftaranController as AdminPendaftaranController;
use App\Http\Controllers\Siswa\PendaftaranController as SiswaPendaftaranController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'))->name('home');

// ---------- Guest / Auth ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Calon Siswa ----------
Route::middleware(['auth', 'role:calon_siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaPendaftaranController::class, 'dashboard'])->name('dashboard');
    Route::get('/pendaftaran/create', [SiswaPendaftaranController::class, 'createBiodataDanForm'])->name('pendaftaran.create');
    Route::post('/pendaftaran', [SiswaPendaftaranController::class, 'store'])->name('pendaftaran.store');
    Route::get('/pendaftaran/{pendaftaran}/upload', [SiswaPendaftaranController::class, 'uploadForm'])->name('pendaftaran.upload');
    Route::post('/pendaftaran/{pendaftaran}/upload', [SiswaPendaftaranController::class, 'storeBerkas'])->name('pendaftaran.upload.store');
    Route::get('/pendaftaran/{pendaftaran}', [SiswaPendaftaranController::class, 'status'])->name('pendaftaran.status');
});

// ---------- Admin PSB & Panitia Verifikator ----------
Route::middleware(['auth', 'role:admin,panitia'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminPendaftaranController::class, 'dashboard'])->name('dashboard');

    Route::get('/pendaftaran', [AdminPendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::get('/pendaftaran/{pendaftaran}', [AdminPendaftaranController::class, 'show'])->name('pendaftaran.show');
    Route::post('/berkas/{berkas}/verifikasi', [AdminPendaftaranController::class, 'verifikasiBerkas'])->name('berkas.verifikasi');
    Route::post('/pendaftaran/{pendaftaran}/nilai', [AdminPendaftaranController::class, 'simpanNilai'])->name('pendaftaran.nilai');
    Route::post('/pendaftaran/{pendaftaran}/pengumuman', [AdminPendaftaranController::class, 'simpanPengumuman'])->name('pendaftaran.pengumuman');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');

    // Kelola jurusan (khusus admin, panitia hanya lihat)
    Route::resource('jurusan', AdminJurusanController::class)->except(['show']);
});
