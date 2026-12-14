<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/kursus', [PageController::class, 'kursus'])->name('kursus');
Route::get('/galeri', [PageController::class, 'galeri'])->name('galeri');

Route::get('/testimoni', [PageController::class, 'testimoni'])->name('testimoni');
Route::post('/testimoni', [PageController::class, 'simpanTestimoni'])->name('testimoni.simpan');
Route::put('/testimoni/{id}', [PageController::class, 'ubahTestimoni'])->name('testimoni.ubah');
Route::delete('/testimoni/{id}', [PageController::class, 'hapusTestimoni'])->name('testimoni.hapus');