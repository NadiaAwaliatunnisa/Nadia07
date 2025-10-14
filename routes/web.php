<?php

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\EkstrakurikulerController;
use App\Http\Controllers\GaleriController;
use App\Models\Galeri;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('index');
});
Route::get('/profil', function () {
    return view('profil');
});
// Route::get('/ekstrakurikuler', function () {
//     return view('ekstrakurikuler');
// });
Route::get('/galeri', function () {
    return view('galeri');
});

Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');

//Rute Ekskul
Route::resource('/ekskuls', EkstrakurikulerController::class);
Route::get('/ekstrakurikuler', [EkstrakurikulerController::class, 'index'])->name('ekstrakurikuler');
Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri');