<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

// Routes for authenticated users, including dashboard, user viewing, and (for admins) user and role management.
Route::middleware('auth')->group(function () { 
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('users', [UserController::class, 'index'])->name('users.index');

    Route::middleware('admin')->group(function () {
        Route::resource('users', UserController::class)->only(['store', 'update', 'destroy']);
        Route::resource('user-roles', RoleController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->parameters(['user-roles' => 'role']);
    });
});


Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);
});


// Route for logging out the authenticated user
Route::post('logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
