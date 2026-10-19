<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.beranda');
});

// menampilkan data diri Anda
Route::get('/about', function () {
    return view('pages.about', [
        'nama'  => 'Pandu Satria Athariq',
        'kelas' => 'TRM-00',
        'nim'   => '707082400058',
    ]);
});

Route::get('/profil', function () {
    return view('pages.profil');
});

Route::get('/home', function () {
    return 'Selamat Pagi Dunia, 707082400058';
});
