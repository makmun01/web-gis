<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\LokasiController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProfilWisataController;
use App\Http\Controllers\Admin\UmkmController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Public\BeritaPublikController;
use App\Http\Controllers\Public\FasilitasPublikController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\LokasiPublikController;
use App\Http\Controllers\Public\PetaController;
use App\Http\Controllers\Public\UmkmPublikController;
use Illuminate\Support\Facades\Route;

// Public Routes (Wisatawan tanpa kewajiban login)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [HomeController::class, 'profil'])->name('profil');
Route::get('/peta', [PetaController::class, 'index'])->name('peta');
Route::get('/api/lokasi/geojson', [PetaController::class, 'geojson'])->name('api.lokasi.geojson');
Route::get('/api/peta/lokasi', [PetaController::class, 'apiLokasi'])->name('api.peta.lokasi');
Route::get('/api/peta/fasilitas', [PetaController::class, 'apiFasilitas'])->name('api.peta.fasilitas');
Route::get('/api/peta/umkm', [PetaController::class, 'apiUmkm'])->name('api.peta.umkm');
Route::get('/api/peta/geojson', [PetaController::class, 'apiCombinedGeojson'])->name('api.peta.geojson');

Route::get('/destinasi', [LokasiPublikController::class, 'index'])->name('destinasi.index');
Route::get('/destinasi/{id}', [LokasiPublikController::class, 'show'])->whereNumber('id')->name('destinasi.show');
Route::get('/lokasi', [LokasiPublikController::class, 'index'])->name('lokasi.index');
Route::get('/lokasi/{id}', [LokasiPublikController::class, 'show'])->whereNumber('id')->name('lokasi.show');

Route::get('/fasilitas', [FasilitasPublikController::class, 'index'])->name('fasilitas.index');
Route::get('/umkm', [UmkmPublikController::class, 'index'])->name('umkm.index');

Route::get('/berita', [BeritaPublikController::class, 'index'])->name('berita.index');
Route::get('/berita/{id}', [BeritaPublikController::class, 'show'])->whereNumber('id')->name('berita.show');

Route::get('/tentang', [HomeController::class, 'tentang'])->name('tentang');

// Shortcut /login agar tetap terarah ke halaman login resmi
Route::redirect('/login', '/admin/login')->name('login');

// Admin & Pengelola Authentication + Role-Based Authorization
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });

    // Area Panel (hanya Admin & Pengelola Wisata; Wisatawan ditolak 403)
    Route::middleware(['auth', 'role:admin,pengelola'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

        // Fasilitas: dapat dikelola penuh oleh Admin & Pengelola
        Route::resource('fasilitas', FasilitasController::class);

        // Lokasi: Admin penuh; Pengelola melihat, menambah, dan memperbarui
        Route::resource('lokasi', LokasiController::class)->except(['destroy']);

        // UMKM: Pengelola melihat daftar/detail; CRUD penuh khusus Admin
        Route::get('umkm', [UmkmController::class, 'index'])->name('umkm.index');

        // Fitur Khusus Administrator
        Route::middleware('role:admin')->group(function () {
            Route::delete('lokasi/{lokasi}', [LokasiController::class, 'destroy'])->name('lokasi.destroy');
            Route::resource('umkm', UmkmController::class)->except(['index', 'show']);
            Route::resource('kategori', KategoriController::class);
            Route::resource('berita', BeritaController::class);
            Route::get('profil-wisata', [ProfilWisataController::class, 'edit'])->name('profil-wisata.edit');
            Route::put('profil-wisata', [ProfilWisataController::class, 'update'])->name('profil-wisata.update');
            Route::resource('users', UserController::class);
            Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
        });

        // Route show UMKM setelah route admin/umkm/create agar tidak tertangkap parameter {umkm}
        Route::get('umkm/{umkm}', [UmkmController::class, 'show'])->whereNumber('umkm')->name('umkm.show');
    });
});
