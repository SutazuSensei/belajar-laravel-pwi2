<?php

namespace App\Http\Controllers;

class SapaController extends Controller
{
    public function index()
    {
        $nama = 'Pandu Satria Athariq';

        return view('pages.sapa', [
            'nama' => $nama,
        ]);
    }
}
