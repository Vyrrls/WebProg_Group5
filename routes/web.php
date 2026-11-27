<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ManageProductController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'home'])->name('home');
Route::get('/search', [ProductController::class, 'search'])->name('search');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth', 'role:member'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::put('/cart/{item}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{item}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/checkout', [TransactionController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [TransactionController::class, 'process'])->name('checkout.process');
    Route::get('/history', [TransactionController::class, 'history'])->name('history');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
});

Route::middleware(['auth', 'role:admin'])->prefix('manage')->group(function () {
    Route::get('/products', [ManageProductController::class, 'index'])->name('manage.products');
    Route::get('/products/create', [ManageProductController::class, 'create'])->name('manage.products.create');
    Route::post('/products', [ManageProductController::class, 'store'])->name('manage.products.store');
    Route::get('/products/{product}/edit', [ManageProductController::class, 'edit'])->name('manage.products.edit');
    Route::put('/products/{product}', [ManageProductController::class, 'update'])->name('manage.products.update');

    Route::get('/categories', [CategoryController::class, 'index'])->name('manage.categories');
    Route::post('/categories', [CategoryController::class, 'store'])->name('manage.categories.store');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('manage.categories.update');
});
