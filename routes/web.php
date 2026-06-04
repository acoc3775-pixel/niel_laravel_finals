<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;

Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login']);
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/',          fn() => redirect('/dashboard'));
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('dashboard');

    // Customers
    Route::get('/customers',         [CustomerController::class, 'index'])->name('customers.index');
    Route::post('/customers',        [CustomerController::class, 'store'])->name('customers.store');
    Route::put('/customers/{id}',    [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');

    // Users (admin)
    Route::get('/users',         [UserController::class, 'index'])->name('users.index');
    Route::post('/users',        [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}',    [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    // Profile
    Route::get('/profile',          [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile',          [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/avatar',  [ProfileController::class, 'uploadAvatar'])->name('profile.avatar');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});