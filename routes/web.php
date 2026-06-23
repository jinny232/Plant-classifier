<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PlantController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\CategoryController;
use Illuminate\Support\Facades\Route;

// 1. Public Routes (Accessible without login)
Route::get('/', [PlantController::class, 'home'])->name('home');
Route::get('/library', [PlantController::class, 'index'])->name('library.index');
Route::get('/library/plant/{id}', [PlantController::class, 'show'])->name('library.show');

// 2. Authenticated Routes (Must be logged in)
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard (Redirects to home or a specific dashboard view)
    Route::get('/dashboard', [PlantController::class, 'home'])->name('dashboard');

    // AI Identification & History
    Route::get('/identify', [PlantController::class, 'identify'])->name('plant.identify');
    Route::post('/identify', [PlantController::class, 'upload'])->name('plant.upload');
    Route::get('/results/{id}', [PlantController::class, 'results'])->name('plant.results');
    Route::get('/history', [PlantController::class, 'history'])->name('plant.history');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// 3. Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    // This is the main Admin Dashboard (The stats page we just built)
    Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.dashboard');

    // Category Management
    Route::resource('categories', CategoryController::class)->names([
        'index'   => 'admin.categories.index',
        'store'   => 'admin.categories.store',
        'destroy' => 'admin.categories.destroy',
    ]);
    Route::get('/admin/logs', [AdminController::class, 'showLogs'])->name('admin.logs');

    // Plant Management (Add, Edit, Delete plants)
    Route::resource('plants', App\Http\Controllers\Admin\PlantController::class)->names('admin.plants');
});
require __DIR__.'/auth.php';
