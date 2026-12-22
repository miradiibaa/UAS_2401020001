<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PermintaanController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/permintaan');
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.proses');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/permintaan', [PermintaanController::class, 'index'])->name('permintaan.index');
    Route::post('/permintaan', [PermintaanController::class, 'store'])->middleware('can:pemohon')->name('permintaan.store');
    Route::get('/permintaan/{permintaan}', [PermintaanController::class, 'show'])->name('permintaan.show');
    Route::patch('/permintaan/{permintaan}/putusan', [PermintaanController::class, 'putusan'])->middleware('can:admin')->name('permintaan.putusan');
    Route::delete('/permintaan/{permintaan}', [PermintaanController::class, 'destroy'])->middleware('can:pemohon')->name('permintaan.destroy');
});
