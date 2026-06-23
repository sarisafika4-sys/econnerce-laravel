<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;

// GUEST
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('welcome');
    });

    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/post-register', [AuthController::class, 'post_register'])->name('post.register');

    Route::post('/post-login', [AuthController::class, 'login'])->name('login');
});

// ADMIN
Route::middleware('auth:admin')->group(function () {
    // Menggunakan AdminController untuk dashboard admin
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Route Product Baru
    Route::get('/product', [ProductController::class, 'index'])->name('admin.product');

    Route::get('/admin-logout', [AuthController::class, 'admin_logout'])->name('admin.logout'); 
});

// USER
Route::middleware('auth:user')->group(function () {
    // Menggunakan UserController untuk halaman index user
    Route::get('/user', [UserController::class, 'index'])->name('user.dashboard');

    Route::get('/user-logout', [AuthController::class, 'user_logout'])->name('user.logout'); 
});