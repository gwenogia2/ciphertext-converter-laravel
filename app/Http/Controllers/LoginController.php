<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        if ($request->email == "jane@gmail.com" && $request->password == "888888") {
            
            session(['is_login' => true]);

            return redirect('/dashboard');
        }

        return back()->with('error', 'Email and password do not match!');
    }

    public function logout()
    {
        session()->forget('is_login');
        return redirect('/login');
    }
}
