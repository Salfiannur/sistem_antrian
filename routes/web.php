<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\ProfileController; 
use Illuminate\Support\Facades\Route;

// Halaman customer (publik)
Route::get('/', [CustomerController::class, 'index'])->name('customer.index');

// Group route dengan middleware auth untuk admin
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AntrianController::class, 'index'])->name('dashboard');
    Route::post('/antrian/next', [AntrianController::class, 'next'])->name('antrian.next');
    Route::post('/antrian/add', [AntrianController::class, 'add'])->name('antrian.add');
    Route::post('/antrian/reset', [AntrianController::class, 'reset'])->name('antrian.reset');
    Route::get('/cek-antrian', [CustomerController::class, 'cekForm'])->name('customer.cek.form');
    Route::post('/cek-antrian', [CustomerController::class, 'cekStatus'])->name('customer.cek');
    Route::patch('/antrian/{antrian}/estimasi', [AntrianController::class, 'updateEstimasi'])->name('antrian.updateEstimasi');
    Route::post('/antrian/done', [AntrianController::class, 'done'])->name('antrian.done');
    Route::get('/antrian/{id}', [CustomerController::class, 'show'])->name('customer.antrian.show');

    // Rute profile bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';