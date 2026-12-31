<?php
use App\Http\Controllers\{AuthController, TugasController};
use Illuminate\Support\Facades\Route;

config(['app.timezone' => 'Asia/Jakarta']);
date_default_timezone_set('Asia/Jakarta');

Route::middleware('guest')->group(function () {
    Route::view('/masuk', 'auth', ['daftar' => false])->name('login');
    Route::view('/daftar', 'auth', ['daftar' => true])->name('register');
    Route::post('/masuk', [AuthController::class, 'masuk'])->middleware('throttle:5,1');
    Route::post('/daftar', [AuthController::class, 'daftar']);
});

Route::middleware('auth')->group(function () {
    Route::redirect('/', '/tugas');
    Route::patch('/tugas/{tugas}/status', [TugasController::class, 'status'])->name('tugas.status');
    Route::resource('tugas', TugasController::class)->except('show')->parameters(['tugas' => 'tugas']);
    Route::post('/keluar', [AuthController::class, 'keluar'])->name('logout');
});
