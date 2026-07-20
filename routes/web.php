<?php

use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'beranda'])->name('beranda');
Route::get('/profil', [FrontendController::class, 'profil'])->name('profil');
