<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/phpinfo', function () {
    phpinfo();
});

Route::get('/login', [AuthController::class , 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class , 'login']);

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class , 'logout'])->name('logout');
    Route::get('/dashboard', function () {
            return view('dashboard');
        }
        )->name('dashboard');

        Route::resource('surat', \App\Http\Controllers\SuratController::class);
        Route::resource('sertifikat', \App\Http\Controllers\SertifikatController::class);

        Route::get('/surat/{surat}/pdf', [\App\Http\Controllers\PdfController::class , 'surat'])->name('surat.pdf');
        Route::get('/sertifikat/{sertifikat}/pdf', [\App\Http\Controllers\PdfController::class , 'sertifikat'])->name('sertifikat.pdf');
    });

Route::get('/verifikasi/{kode}', [\App\Http\Controllers\VerifikasiController::class , 'show'])->name('verifikasi.show');
