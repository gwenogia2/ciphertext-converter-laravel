<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CipController;

Route::get('/login', function () {
    return view('login');
    });
    

Route::get('/dashboard', function () {
    return view('dashboard');
    });
    
// Menampilkan form input teks
Route::get('/', [CipController::class, 'index']);

// Memproses encrypt / decrypt
Route::post('/convert', [CipController::class, 'convert']);