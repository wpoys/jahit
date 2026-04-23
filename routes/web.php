<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TailorController;

Route::get('/', [TailorController::class, 'home']);
Route::get('/tentang', [TailorController::class, 'tentang']);
Route::get('/layanan', [TailorController::class, 'layanan']);
Route::get('/galeri', [TailorController::class, 'galeri']);
Route::get('/harga', [TailorController::class, 'harga']);
Route::get('/cara-order', [TailorController::class, 'cara']);
Route::get('/kontak', [TailorController::class, 'kontak']);
Route::post('/kontak', [TailorController::class, 'storeKontak'])->name('kontak.store');
Route::get('/testimoni', [TailorController::class, 'testimoni']);
Route::get('/faq', [TailorController::class, 'faq']);

