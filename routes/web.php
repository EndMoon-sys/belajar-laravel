<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/halo', function () {
    return view('halo', ['nama' => 'Dunia']);
});

Route::get('/profile', function () {
    return view('profile', ['nama' => 'Henry Dounand Sirait']);
});

Route::get('/kontak', function () {
    return view('kontak');
});