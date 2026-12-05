<?php

use App\Http\Controllers\Admin\BookingManagementController;
use App\Http\Controllers\Admin\MechanicController;
use App\Http\Controllers\Admin\ServiceTypeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\BookingController;
use App\Http\Controllers\User\CatalogController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('register'));

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ---------- ADMIN ----------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('service-types', ServiceTypeController::class)->except('show');
    Route::resource('mechanics', MechanicController::class)->except('show');
    Route::get('bookings', [BookingManagementController::class, 'index'])->name('bookings.index');
    Route::get('bookings/{booking}', [BookingManagementController::class, 'show'])->name('bookings.show');
    Route::patch('bookings/{booking}', [BookingManagementController::class, 'update'])->name('bookings.update');
});

// ---------- USER ----------
Route::middleware(['auth', 'role:user'])->name('user.')->group(function () {
    Route::get('catalog', [CatalogController::class, 'index'])->name('catalog.index');
    Route::resource('bookings', BookingController::class);
});

require __DIR__.'/auth.php';
