<?php

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DaftarPenggunaController extends Controller
{
    public function index()
    {
        $pengguna = DB::table('pengguna')->get();

        return view('daftarpengguna', compact('pengguna'));
    }
}