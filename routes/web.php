<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DestinasiController;
use App\Http\Controllers\PenginapanController;
use App\Http\Controllers\RestoranController;
use App\Http\Controllers\TravelController;
use App\Http\Controllers\PaketWisataController;



Route::get('/dashboard', function () {
    return view('dashboard'); // nama file blade tanpa .blade.php
})->name('dashboard');

Route::get('/destinasi', [DestinasiController::class, 'index'])
    ->name('destinasi');

Route::get('/penginapan', [PenginapanController::class, 'index'])
    ->name('penginapan');

Route::get('/restoran', [RestoranController::class, 'index'])
     ->name('restoran');

Route::get('/travel-agent', [TravelController::class, 'index'])
     ->name('travel');

Route::get('/paket-wisata', [PaketWisataController::class, 'index'])
->name('paket-wisata');
