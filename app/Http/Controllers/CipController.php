<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class CipController extends Controller
{
    // menampilkan form
    public function index() {
        return view('cipher');
    }

    // proses encrypt / decrypt
    public function convert(Request $request) {

        $text = $request->input('text');
        $key = $request->input('key');
        $method = $request->input('method');

        if($method == 'encrypt') {
            $result = $this->encrypt($text, $key);
        } else {
            $result = $this->decrypt($text, $key);
        }

        return view('cipher', ['result' => $result]);
    }

    private function encrypt($text, $key) {

        $result = "";

        for ($i = 0; $i < strlen($text); $i++) {

            $char = $text[$i];

            if (ctype_alpha($char)) {

                $base = ctype_upper($char) ? ord('A') : ord('a');

                $result .= chr((ord($char) - $base + $key) % 26 + $base);

            } else {
                $result .= $char;
            }
        }

        return $result;
    }

    private function decrypt($text, $key) {

        $result = "";

        for ($i = 0; $i < strlen($text); $i++) {

            $char = $text[$i];

            if (ctype_alpha($char)) {

                $base = ctype_upper($char) ? ord('A') : ord('a');

                $result .= chr((ord($char) - $base - $key + 26) % 26 + $base);

            } else {
                $result .= $char;
            }
        }

        return $result;
    }
}