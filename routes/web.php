<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DriverController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');


    //Driver
    Route::get('/driver', [DriverController::class, 'driver'])->name('admin.driver');
    Route::get('/driver/create', [DriverController::class, 'create'])->name('admin.driver.create');
    Route::post('/driver', [DriverController::class, 'store'])->name('admin.driver.store');
    Route::get('/driver/{id}/edit', [DriverController::class, 'edit'])->name('admin.driver.edit');
    Route::patch('/driver/{id}', [DriverController::class, 'update'])->name('admin.driver.update');
    Route::delete('/driver/{id}', [DriverController::class, 'destroy'])->name('admin.driver.destroy');
});

require __DIR__ . '/auth.php';
