<?php

use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\SiswaAuthController;
use App\Http\Controllers\SuratPanggilanPdfController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'beranda'])->name('beranda');
Route::get('/profil', [FrontendController::class, 'profil'])->name('profil');
Route::get('/kontak', [FrontendController::class, 'kontak'])->name('kontak');

Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{artikel:slug}', [ArtikelController::class, 'show'])->name('artikel.show');

Route::get('/login', [SiswaAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [SiswaAuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.submit');
Route::post('/logout', [SiswaAuthController::class, 'logout'])->name('logout');

Route::middleware('auth:siswa')->group(function () {
    Route::get('/akun/ganti-password', [SiswaAuthController::class, 'editPassword'])->name('password.edit');
    Route::put('/akun/ganti-password', [SiswaAuthController::class, 'updatePassword'])->name('password.update');

    Route::middleware('siswa.password.changed')->group(function () {
        Route::get('/layanan', [FrontendController::class, 'layanan'])->name('layanan');
        Route::post('/layanan', [FrontendController::class, 'simpanPengajuan'])
            ->middleware('throttle:5,1')
            ->name('layanan.simpan');
        Route::get('/riwayat-pengajuan', [FrontendController::class, 'riwayatPengajuan'])->name('riwayat-pengajuan');

        Route::get('/chat', [ChatController::class, 'index'])->name('chat');
        Route::post('/chat', [ChatController::class, 'store'])
            ->middleware('throttle:20,1')
            ->name('chat.store');
        Route::get('/chat/messages', [ChatController::class, 'messages'])
            ->middleware('throttle:30,1')
            ->name('chat.messages');
    });
});

Route::get('/admin/surat-panggilan/{suratPanggilan}/pdf', SuratPanggilanPdfController::class)
    ->middleware('auth')
    ->name('surat-panggilan.pdf');
