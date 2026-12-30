<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/login', [LoginController::class, 'show'])->name('login');
// throttle: batasi 5 percobaan/menit untuk mencegah brute-force password
Route::post('/login', [LoginController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.proses');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Lapis 1: harus login (authentication)
Route::middleware('auth')->group(function () {
    Route::get('/dokumen', [DokumenController::class, 'index'])->name('dokumen.index');

    Route::middleware('can:kelola-dokumen')->group(function () {
        Route::resource('dokumen', DokumenController::class)
            ->parameters(['dokumen' => 'dokumen'])
            ->except(['index', 'show']);
    });
});