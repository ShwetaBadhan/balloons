<?php

use App\Http\Controllers\AdminUserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\BookingController;

// Frontend Routes
Route::get('/', [ShopController::class, 'index'])->name('home');

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', function () {
    return view('backend.pages.register');
})->name('register');


Route::get('/blogs', [ShopController::class, 'blogs'])->name('blogs');
Route::get('/blog-details/{post:url}', [ShopController::class, 'show'])->name('blog-details');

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

Route::resource('posts', PostController::class);



Route::middleware('auth')->group(function () {
    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
});



Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');

Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');

Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');