<?php

// ============================================================
// FILE: routes/web.php
// ============================================================

use Illuminate\Support\Facades\Route;

// ── Public Routes ──────────────────────────────────────────
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Menu & Food Detail
Route::get('/menu', [App\Http\Controllers\MenuController::class, 'index'])->name('menu');
Route::get('/menu/{food:slug}', [App\Http\Controllers\MenuController::class, 'show'])->name('food.show');

// Cart (session-based, no auth required)
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/',         [App\Http\Controllers\CartController::class, 'index'])->name('index');
    Route::post('/add',     [App\Http\Controllers\CartController::class, 'add'])->name('add');
    Route::post('/update',  [App\Http\Controllers\CartController::class, 'update'])->name('update');
    Route::post('/remove',  [App\Http\Controllers\CartController::class, 'remove'])->name('remove');
    Route::get('/count',    [App\Http\Controllers\CartController::class, 'count'])->name('count');
});

// Checkout
Route::get('/checkout',               [App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout',              [App\Http\Controllers\CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/order-success/{number}', [App\Http\Controllers\CheckoutController::class, 'success'])->name('order.success');

// ── Auth Routes ────────────────────────────────────────────
Route::get('/login',    [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login',   [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('/logout',  [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register',[App\Http\Controllers\Auth\RegisterController::class, 'register']);

// ── User Dashboard ─────────────────────────────────────────
Route::middleware(['auth'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/',         [App\Http\Controllers\User\DashboardController::class, 'index'])->name('index');
    Route::get('/profile',  [App\Http\Controllers\User\DashboardController::class, 'profile'])->name('profile');
    Route::post('/profile', [App\Http\Controllers\User\DashboardController::class, 'updateProfile'])->name('profile.update');
});

// ── Admin Routes ───────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {

    // Admin Login (public)
    Route::get('/login',   [App\Http\Controllers\Admin\AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login',  [App\Http\Controllers\Admin\AdminAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [App\Http\Controllers\Admin\AdminAuthController::class, 'logout'])->name('logout');

    // Protected admin routes
    Route::middleware(['auth.admin'])->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
        Route::resource('foods', App\Http\Controllers\Admin\FoodController::class);

        Route::get('/orders',                  [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}',          [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.status');

        Route::get('/users',        [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'show'])->name('users.show');
    });
});
