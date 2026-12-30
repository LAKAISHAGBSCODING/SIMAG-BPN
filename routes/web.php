<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\StatusController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('landing');

Route::middleware('guest')->group(function () {
    // Halaman yang sama dengan landing, dengan pop-up langsung terbuka.
    Route::view('/masuk', 'landing', ['modal' => 'masuk'])->name('masuk');
    Route::view('/daftar', 'landing', ['modal' => 'daftar'])->name('daftar');

    Route::middleware('throttle:10,1')->group(function () {
        Route::post('/masuk', [AuthController::class, 'login']);
        Route::post('/daftar', [AuthController::class, 'register']);
    });
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('keluar');

    Route::view('/beranda', 'beranda')->name('beranda');

    Route::get('/pendaftaran', [RegistrationController::class, 'create'])->name('pendaftaran');
    Route::post('/pendaftaran', [RegistrationController::class, 'store']);
    Route::get('/pendaftaran/berkas', [RegistrationController::class, 'files'])->name('berkas');
    Route::post('/pendaftaran/berkas', [RegistrationController::class, 'submit']);
    Route::get('/pendaftaran/terkirim', [RegistrationController::class, 'sent'])->name('berkas.terkirim');

    Route::get('/status', [StatusController::class, 'show'])->name('status');
    Route::post('/status/wawancara', [StatusController::class, 'respond'])->name('status.jawab');
});
