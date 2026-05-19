<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// HOME
Route::get('/', function () {
    return view('home');
})->name('home');

// PROFIL
Route::get('/profil', function () {
    return view('profil');
})->name('profil');

// PRODUK
Route::get('/produk', function () {
    return view('produk');
})->name('produk');

// GALERI
Route::get('/galeri', function () {
    return view('galeri');
})->name('galeri');

// KONTAK
Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');

// OPTIONAL: kalau url salah, balik ke home
Route::fallback(function () {
    return redirect()->route('home');
});