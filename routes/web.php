<?php

use App\Http\Controllers\Admin\ArtikelController as AdminArtikelController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\LayananController as AdminLayananController;
use App\Http\Controllers\Admin\ProfilPerusahaanController as AdminProfilController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\LayananController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/
Route::get('/', [CompanyProfileController::class, 'home'])->name('home');
Route::get('/profil', [CompanyProfileController::class, 'profile'])->name('profil');
Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');
Route::get('/layanan/{layanan}', [LayananController::class, 'show'])->name('layanan.show');
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{artikel:slug}', [BeritaController::class, 'show'])->name('berita.show');
Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');
Route::get('/kontak', [CompanyProfileController::class, 'contact'])->name('kontak');

/*
|--------------------------------------------------------------------------
| Autentikasi manual (session)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Halaman admin (dilindungi middleware `admin`)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('artikel', AdminArtikelController::class)->except('show')->parameters(['artikel' => 'artikel']);
    Route::resource('profil', AdminProfilController::class)->except('show')->parameters(['profil' => 'profil']);
    Route::resource('layanan', AdminLayananController::class)->except('show')->parameters(['layanan' => 'layanan']);
    Route::resource('galeri', AdminGaleriController::class)->except('show')->parameters(['galeri' => 'galeri']);

    Route::get('laporan/layanan', [AdminLaporanController::class, 'layanan'])->name('laporan.layanan');
    Route::get('laporan/layanan/pdf', [AdminLaporanController::class, 'layananPdf'])->name('laporan.layanan.pdf');
});
