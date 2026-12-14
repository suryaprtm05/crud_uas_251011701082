<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EkstrakurikulerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfilController;

// Halaman Publik (Masing-masing Halaman Terpisah)
Route::get('/', [EkstrakurikulerController::class, 'landing'])->name('landing');
Route::get('/profil', [EkstrakurikulerController::class, 'profil'])->name('profil');
Route::get('/ekskul', [EkstrakurikulerController::class, 'daftarEkskul'])->name('publik.ekskul');
Route::get('/ekskul/{id}', [EkstrakurikulerController::class, 'detailEkskul'])->name('publik.ekskul.show');
Route::get('/tentang', [EkstrakurikulerController::class, 'tentang'])->name('tentang');
Route::get('/kontak', [EkstrakurikulerController::class, 'kontak'])->name('kontak');

// Autentikasi Manual
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Admin (Wajib Login)
Route::middleware('auth')->prefix('admin')->group(function () {
    // Kelola Kegiatan Ekstrakurikuler
    Route::get('/ekskul/export-pdf', [EkstrakurikulerController::class, 'exportPdf'])->name('ekskul.pdf');
    Route::resource('ekskul', EkstrakurikulerController::class);

    // Kelola User Admin
    Route::resource('users', UserController::class)->except(['show']);

    // Edit Visi & Misi
    Route::get('/profil', [ProfilController::class, 'edit'])->name('admin.profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('admin.profil.update');

    Route::get('/setup-db-rahasia', function () {
    \Illuminate\Support\Facades\Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);
    return 'Database berhasil diisi! Silakan hapus route ini setelah selesai.';
});
});