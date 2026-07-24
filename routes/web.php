<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RentalController;
use Illuminate\Support\Facades\Route;

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman 1: Beranda & Katalog Mobil
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman 2: Detail Mobil & Form Pemesanan
Route::get('/cars/{car}', [CarController::class, 'show'])->name('cars.show');

// User Routes: Public Rental & Invoice
Route::get('/rentals', [RentalController::class, 'index'])->name('rentals.index');
Route::post('/rentals', [RentalController::class, 'store'])->name('rentals.store');
Route::get('/rentals/{rental}/invoice', [RentalController::class, 'invoice'])->name('rentals.invoice');
Route::get('/rentals/{rental}/pdf', [RentalController::class, 'downloadPdf'])->name('rentals.pdf');

// Admin Routes: Dashboard & Management (Diproteksi Auth Middleware)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    // Car Management
    Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
    Route::post('/cars', [CarController::class, 'store'])->name('cars.store');
    Route::put('/cars/{car}', [CarController::class, 'update'])->name('cars.update');
    Route::delete('/cars/{car}', [CarController::class, 'destroy'])->name('cars.destroy');
    
    // Rental Management
    Route::get('/rentals', [RentalController::class, 'adminIndex'])->name('rentals.index');
    Route::patch('/rentals/{rental}/status', [RentalController::class, 'updateStatus'])->name('rentals.update-status');
});
