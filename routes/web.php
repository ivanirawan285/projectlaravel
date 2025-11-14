<?php



// routes/web.php

use Illuminate\Support\Facades\Route;

// Rute Home
Route::get('/', function () {
    return view('pages.home');
})->name('home');

// Rute Tentang
Route::get('/tentang', function () {
    return view('pages.tentang');
})->name('tentang');

// Rute Produk
Route::get('/produk', function () {
    return view('pages.produk');
})->name('produk');

// Rute Layanan
Route::get('/layanan', function () {
    return view('pages.layanan');
})->name('layanan');

// Rute Testimoni
Route::get('/testimoni', function () {
    return view('pages.testimoni');
})->name('testimoni');

// Rute Kontak
Route::get('/kontak', function () {
    return view('pages.kontak');
})->name('kontak');