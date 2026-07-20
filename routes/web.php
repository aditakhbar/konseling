<?php

use App\Http\Controllers\FrontendController;
use App\Http\Controllers\SuratPanggilanPdfController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'beranda'])->name('beranda');
Route::get('/profil', [FrontendController::class, 'profil'])->name('profil');
Route::get('/layanan', [FrontendController::class, 'layanan'])->name('layanan');
Route::post('/layanan', [FrontendController::class, 'simpanPengajuan'])
    ->middleware('throttle:5,1')
    ->name('layanan.simpan');
Route::get('/kontak', [FrontendController::class, 'kontak'])->name('kontak');

Route::get('/admin/surat-panggilan/{suratPanggilan}/pdf', SuratPanggilanPdfController::class)
    ->middleware('auth')
    ->name('surat-panggilan.pdf');
