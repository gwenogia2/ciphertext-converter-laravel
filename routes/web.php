<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CipController;

// Menampilkan form input teks
Route::get('/', [CipController::class, 'index']);

// Memproses encrypt / decrypt
Route::post('/convert', [CipController::class, 'convert']);