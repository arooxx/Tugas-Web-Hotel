<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\AdminController;

// --- KONSUMEN (PUBLIC) ---
Route::get('/', [GuestController::class, 'index'])->name('home');
Route::get('/rooms', [GuestController::class, 'rooms'])->name('rooms');
Route::get('/history', [GuestController::class, 'history'])->name('history');

// --- ADMIN (PROTECTED SIMULATION) ---
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'login'])->name('admin.login');
    Route::post('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard'); // Post agar seolah-olah login
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard.view');
});