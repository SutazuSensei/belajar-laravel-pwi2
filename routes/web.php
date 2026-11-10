<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SapaController;
use Illuminate\Support\Facades\Route;

// Halaman Beranda
Route::get('/', function () {
    return view('pages.beranda');
});

// Halaman About
Route::get('/about', function () {
    return view('pages.about', [
        'nama' => 'Pandu Satria Athariq',
        'kelas' => 'D4SM-48-01',
        'nim' => '707082400058',
    ]);
});

// Halaman Contact
Route::view('/contact', 'pages.contact');

// Modul 8 & 9: Route Product
Route::get('/product', [ProductController::class, 'index']);
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);
// Memasukan data dari form yang diisikan ke dalam database (Modul 9)
Route::post('/product', [ProductController::class, 'store']);

// Rute modul sebelumnya
Route::get('/sapa', [SapaController::class, 'index']);
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
Route::get('/latihan', function () {
    $matakuliah = ['Pemrograman Web', 'Basis Data', 'UI/UX'];

    return view('pages.latihan', ['matakuliah' => $matakuliah]);
});
Route::get('/profil', function () {
    return view('pages.profil');
});
Route::get('/home', function () {
    return 'Selamat Pagi Dunia, 707082400058';
});
