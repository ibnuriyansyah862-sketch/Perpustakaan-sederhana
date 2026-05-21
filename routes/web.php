<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SiswaController;
use App\Http\Controllers\BukuController;
use App\Models\siswa;
use App\Models\buku;
use App\Http\Controllers\PeminjamanController;

Route::get('/', function () {

    $siswa = Siswa::all();

    $buku = Buku::all();

    return view('welcome', compact(
        'siswa',
        'buku'
    ));
});
    Route::resource('peminjaman', PeminjamanController::class); 
    Route::resource('buku', BukuController::class); 
    Route::resource('siswa', SiswaController::class); 