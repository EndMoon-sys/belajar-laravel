<?php

use App\Http\Controllers\CatatanController;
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

Route::get('/catatan', [CatatanController::class, 'index']);
Route::post('/catatan', [CatatanController::class, 'store']);
Route::get('/catatan/{catatan}/edit', [CatatanController::class, 'edit']);
Route::put('/catatan/{catatan}', [CatatanController::class, 'update']);
Route::delete('/catatan/{catatan}', [CatatanController::class, 'destroy']);