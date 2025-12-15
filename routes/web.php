<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('mahasiswa', App\Http\Controllers\MahasiswaController::class);
Route::resource('dosen', App\Http\Controllers\DosenController::class);
Route::resource('proyek', App\Http\Controllers\ProyekController::class);
