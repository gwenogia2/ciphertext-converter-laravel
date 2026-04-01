<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;

class DashController extends Controller
{
    public function index()
    {
        // cek login
        if (!session('is_login')) {
            return redirect('/login');
        }

        return view('dashboard');
    }
}