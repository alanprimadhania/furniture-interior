<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\FurnitureController;
use App\Http\Controllers\FurniturePublicController;
use App\Http\Controllers\Admin\DashboardController;

// PUBLIC WEBSITE
Route::get('/', [FurniturePublicController::class, 'home']);
Route::get('/about', [FurniturePublicController::class, 'about'])->name('about');
Route::get('/catalog', [FurniturePublicController::class, 'index'])->name('catalog');
Route::get('/catalog/{slug}', [FurniturePublicController::class, 'show'])->name('catalog.show');

// AUTHENTICATED ROUTES
Route::middleware(['auth'])->group(function () {

    // KELOMPOK RUTE ADMIN (Menggunakan prefix /admin dan nama rute admin.*)
    Route::prefix('admin')->name('admin.')->group(function () {
        
        // DASHBOARD (Menjadi: /admin/dashboard -> route('admin.dashboard'))
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // CATEGORY (Menjadi: /admin/categories -> route('admin.categories.index'), dll.)
        Route::resource('/categories', CategoryController::class);

        // FURNITURE (Menjadi: /admin/furnitures -> route('admin.furnitures.index'), dll.)
        Route::resource('/furnitures', FurnitureController::class);
    });

    // PROFILE USER (Tetap tanpa prefix admin)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';