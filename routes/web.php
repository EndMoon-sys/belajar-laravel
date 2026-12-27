<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CatatanController;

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

Route::get('/catatan', [CatatanController::class, 'index']);
Route::post('/catatan', [CatatanController::class, 'store']);
Route::delete('/catatan/{catatan}', [CatatanController::class, 'destroy']);