<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

// Landing page
Route::get('/login', function () {
    return redirect()->route('login');
});

// ================== DASHBOARD ==================
// ================== ROLE ==================

// Anggota
Route::get('/anggota', function () {
    return view('anggota.dashboard');
})->middleware('auth');

// Petugas
Route::get('/petugas', function () {
    return 'Halaman Petugas';
})->middleware('auth');

// Kepala Perpustakaan
Route::get('/kepalaperpustakaan', function () {
    return 'Halaman Kepala Perpustakaan';
})->middleware('auth');


// ================== PROFILE ==================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// ================== BUKU ==================
Route::resource('buku', BukuController::class);


// ================== AUTH ==================
require __DIR__.'/auth.php';