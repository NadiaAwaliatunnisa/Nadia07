<?php

use App\Http\Controllers\BeritaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});
Route::get('/profil', function () {
    return view('profil');
});
Route::get('/ekstrakurikuler', function () {
    return view('ekstrakurikuler');
});
Route::get('/Berita', function () {
    return view('Berita');
});
Route::get('/galeri', function () {
    return view('galeri');
});

route::get('/berita', [BeritaController::class, 'index']);
