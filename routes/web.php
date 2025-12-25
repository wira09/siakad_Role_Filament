<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;

Route::get('/', function () {
    return view('/');
});

// routes/web.php
Route::middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/siswa', [SiswaController::class, 'dashboard'])->name('siswa.dashboard');
    Route::post('/siswa/update-profile', [SiswaController::class, 'updateProfile'])->name('siswa.update');
});
