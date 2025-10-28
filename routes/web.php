<?php

use Illuminate\Support\Facades\Route;

// Halaman awal
Route::get('/', function () {
    return view('home');
});

// Halaman tiket wisata dengan parameter
Route::get('/tiket/{tempat}/{harga}', function ($tempat, $harga) {
    return view('tiket', compact('tempat', 'harga'));
});
