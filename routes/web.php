<?php

use Illuminate\Support\Facades\Route;

// Halaman Beranda (B.1 & B.2)
Route::get('/', function () {
    return view('pages.beranda');
});

// Halaman About (B.1 & SOAL 1)
Route::get('/about', function () {
    return view('pages.about', [
        'nama'  => 'Pandu Satria Athariq',
        'kelas' => 'D4SM-48-01',
        'nim'   => '707082400058',
    ]);
});

// Halaman Contact (B.1 & SOAL 1)
Route::view('/contact', 'pages.contact');

// Latihan Pemanasan (Page 8)
Route::get('/latihan', function () {
    $matakuliah = ['Pemrograman Web', 'Basis Data', 'UI/UX'];
    return view('pages.latihan', ['matakuliah' => $matakuliah]);
});

// Halaman Product (B.1 & SOAL 2)
Route::get('/product', function () {
    $produk = [
        ['nama' => 'Sepatu', 'jumlah' => 10, 'harga' => 150000],
        ['nama' => 'Baju', 'jumlah' => 5, 'harga' => 80000],
        ['nama' => 'Celana', 'jumlah' => 8, 'harga' => 120000],
        ['nama' => 'Tas', 'jumlah' => 12, 'harga' => 200000],
    ];
    return view('pages.product', ['produk' => $produk]);
});

// Rute modul sebelumnya
Route::get('/profil', function () {
    return view('pages.profil');
});

Route::get('/home', function () {
    return 'Selamat Pagi Dunia, 707082400058';
});
