<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CipController;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashController;
use App\Http\Controllers\DaftarPenggunaController;

//daftar pengguna
Route::get('/daftarpengguna', [DaftarPenggunaController::class, 'index']);

// login page
Route::get('/login', [LoginController::class, 'index']);
Route::post('/login', [LoginController::class, 'login']);

// dashboard pakai DashController
Route::get('/dashboard', [DashController::class, 'index']);

// logout tetap di LoginController
Route::get('/logout', [LoginController::class, 'logout']);
    
// Menampilkan form input teks
Route::get('/', [CipController::class, 'index']);

// Memproses encrypt / decrypt
Route::post('/convert', [CipController::class, 'convert']);

