<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\ObatQbController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PasienQbController;
use App\Http\Controllers\PembukuanController;
use App\Http\Controllers\PembukuanQbController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landingpagemain');
});

Route::get('/admin', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('admin/obat', ObatController::class)->names('obat');
    Route::resource('admin/obat-qb', ObatQbController::class)->names('obat-qb');
    Route::resource('admin/pasien', PasienController::class)->names('pasien');
    Route::resource('admin/pasien-qb', PasienQbController::class)->names('pasien-qb');
    Route::resource('admin/pembukuan', PembukuanController::class)->names('pembukuan');
    Route::resource('admin/pembukuan-qb', PembukuanQbController::class)->names('pembukuan-qb');
});

require __DIR__ . '/auth.php';
