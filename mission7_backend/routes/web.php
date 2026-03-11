<?php

use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;

// http://127.0.0.1:8091/admin/login

Route::get('/', function () {
    return view('welcome');
});

// --- ADMIN ROUTES ---
Route::prefix('admin')->name('admin.')->group(function () {

    // Routes for guests (not logged in)
    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [AuthController::class, 'login']);
    });

    // Routes for authenticated admins
    Route::middleware('auth:admin')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Add more admin routes here, e.g., for managing users
         Route::get('users', [UserController::class, 'index'])->name('users.index');
        // Route::get('users', [UserController::class, 'index'])->name('users.index');
    });
});
