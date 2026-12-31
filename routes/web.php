<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController as L;
use Illuminate\Support\Facades\Route;

Route::get('/', [L::class, 'index']);
Route::get('/laporan/{laporan}', [L::class, 'show'])->whereNumber('laporan');
Route::middleware('guest')->group(function () {
    Route::view('/login', 'masuk')->name('login');
    Route::view('/daftar', 'daftar')->name('daftar');
    Route::post('/login', [AuthController::class, 'masuk'])->middleware('throttle:5,1');
    Route::post('/daftar', [AuthController::class, 'daftar']);
});
Route::middleware('auth')->group(function () {
    Route::view('/lapor', 'lapor');
    Route::post('/lapor', [L::class, 'store']);
    Route::get('/saya', [L::class, 'saya']);
    Route::get('/admin', [L::class, 'admin']);
    Route::patch('/admin/{laporan}', [L::class, 'status']);
    Route::post('/keluar', [AuthController::class, 'keluar']);
});
