<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthManualController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('kategori', KategoriController::class);
    Route::resource('penerbit', PenerbitController::class);
    Route::resource('buku', BukuController::class);
    Route::resource('home', HomeController::class);
    Route::post('/beli/{buku}', [HomeController::class, 'beli'])->name('beli');
});

Route::get('/login', [AuthManualController::class, 'index'])->name('login');
Route::post('/login', [AuthManualController::class, 'loginProses'])->name('login.proses');
Route::post('/logout', [AuthManualController::class, 'logout'])->name('logout');

Route::get('/ika-farikha', function () {
    return view('ika-farikha');
});
