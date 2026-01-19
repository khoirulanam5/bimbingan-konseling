<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Guru_bk\DashboardController as GuruBkDashboard;
use App\Http\Controllers\Guru_bk\GuruBkController;
use App\Http\Controllers\Guru_bk\WaliKelasController;
use App\Http\Controllers\Guru_bk\SiswaController as GuruBkSiswa;
use App\Http\Controllers\Guru_bk\KelasController;
use App\Http\Controllers\Guru_bk\JadwalKonselingController;
use App\Http\Controllers\Guru_bk\KonselingController;
use App\Http\Controllers\Wali_kelas\DashboardController as WaliKelasDashboard;
use App\Http\Controllers\Wali_kelas\SiswaController as WaliKelasSiswa;
use App\Http\Controllers\Wali_kelas\KonselingController as WaliKelasKonseling;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboard;
use App\Http\Controllers\Siswa\JadwalKonselingController as Jadwal;
use App\Http\Controllers\Siswa\KonselingController as SiswaKonseling;

// Halaman Utama
Route::get('/', function () {
    return view('auth.login');
});

// Authentikasi
Route::get('login', [AuthController::class, 'index'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('auth.login');
Route::get('logout', [AuthController::class, 'logout'])->name('auth.logout');

// Guru BK
Route::middleware(['auth', 'role:guru_bk'])->prefix('guru_bk')->group(function () {
    Route::get('dashboard', [GuruBkDashboard::class, 'index'])->name('guru_bk.dashboard');
    Route::resource('guru_bk', GuruBkController::class);
    Route::resource('wali_kelas', WaliKelasController::class)->parameters(['wali_kelas' => 'wali_kelas']);
    Route::resource('siswa', GuruBkSiswa::class);
    Route::resource('kelas', KelasController::class)->parameters(['kelas' => 'kelas']);
    Route::resource('jadwal_konseling', JadwalKonselingController::class);
    Route::resource('konseling', KonselingController::class);
});

// Wali Kelas
Route::middleware(['auth', 'role:wali_kelas'])->prefix('wali_kelas')->group(function () {
    Route::get('dashboard', [WaliKelasDashboard::class, 'index'])->name('wali_kelas.dashboard');
    Route::resource('siswa', WaliKelasSiswa::class)->names('wali.siswa');
    Route::get('konseling', [WaliKelasKonseling::class, 'index'])->name('wali_kelas.konseling.index');
    Route::get('konseling/{konseling}', [WaliKelasKonseling::class, 'show'])->name('wali_kelas.konseling.show');
    Route::get('konseling/{konseling}/print', [WaliKelasKonseling::class, 'print'])->name('wali_kelas.konseling.print');
});

// Siswa
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->group(function () {
    Route::get('dashboard', [SiswaDashboard::class, 'index'])->name('siswa.dashboard');
    Route::get('jadwal', [Jadwal::class, 'index'])->name('jadwal.index');
    Route::get('konseling', [SiswaKonseling::class, 'index'])->name('siswa.konseling.index');
    Route::get('konseling/{konseling}', [SiswaKonseling::class, 'show'])->name('siswa.konseling.show');
    Route::get('konseling/{konseling}/print', [SiswaKonseling::class, 'print'])->name('siswa.konseling.print');
});