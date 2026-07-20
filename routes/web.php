<?php

use App\Http\Controllers\AdminUserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;

// Frontend Routes
Route::get('/', [ShopController::class, 'index'])->name('home');

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', function () {
    return view('backend.pages.register');
})->name('register');

// Protected Routes (Require Authentication)
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('backend.pages.dashboard');
    })->name('dashboard');

    Route::get('/admin-users', function () {
        return view('backend.pages.admin-users');
    })->name('admin-users');

    Route::resource('admin-users', AdminUserController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
});

// Admin Panel Login (redirect to login page)
Route::get('/admin-panel', function () {
    return redirect()->route('login');
})->name('admin-panel');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
