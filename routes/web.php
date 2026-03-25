<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

// Halaman Portfolio
Route::get('/work', function () {
    return view('portfolio');
});
// Halaman Contact
Route::get('/contact', function () {
    return view('contact');
});