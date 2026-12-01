<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/login', [LoginController::class, 'show'])->name('login');
// throttle: batasi 5 percobaan/menit untuk mencegah brute-force password
Route::post('/login', [LoginController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.proses');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Lapis 1: harus login (authentication)
Route::middleware('auth')->group(function () {

    // Daftar boleh dilihat admin & pembaca
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');

    // Lapis 2: hanya yang lolos Gate 'kelola-buku' (authorization)
    Route::middleware('can:kelola-buku')->group(function () {
        Route::resource('buku', BukuController::class)->except(['index', 'show']);
    });
});