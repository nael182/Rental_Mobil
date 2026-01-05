<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

// HOME - Public homepage
Route::get('/', function () {
    return view('home');
});

// AUTH
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// USER (protected)
Route::middleware('auth')->group(function () {
    Route::get('/pesan', [PesananController::class, 'form']);
    Route::post('/pesan', [PesananController::class, 'store']);
    Route::get('/riwayat', [PesananController::class, 'riwayat']);
    Route::get('/api/riwayat', [PesananController::class, 'apiRiwayat']);
    Route::get('/status', [PesananController::class, 'status']);
    // User pages
    Route::get('/profile', [UserController::class, 'profile']);
    Route::post('/profile', [UserController::class, 'updateProfile']);
    Route::get('/cars', [UserController::class, 'cars']);
    Route::get('/cars/{id}', [UserController::class, 'carDetail']);
});

// ADMIN (protected - auth + admin role)
Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/admin/mobil', [AdminController::class, 'mobil']);
    Route::get('/admin/mobil/create', [AdminController::class, 'createMobil']);
    Route::post('/admin/mobil', [AdminController::class, 'storeMobil']);
    Route::delete('/admin/mobil/{id}', [AdminController::class, 'destroyMobil']);
    Route::get('/admin/mobil/{id}/edit', [AdminController::class, 'editMobil']);
    Route::put('/admin/mobil/{id}', [AdminController::class, 'updateMobil']);
    Route::get('/admin/pesanan', [AdminController::class, 'pesanan']);
    Route::post('/admin/pesanan/{id}/kembalikan', [AdminController::class, 'kembalikanPesanan']);
    Route::get('/admin/pesanan/{id}/edit', [AdminController::class, 'editPesanan']);
    Route::put('/admin/pesanan/{id}', [AdminController::class, 'updatePesanan']);
    Route::post('/admin/pesanan/{id}/setujui', [AdminController::class, 'setujui']);
});
