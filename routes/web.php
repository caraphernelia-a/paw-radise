<?php

use App\Http\Controllers\Admin\CatController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Public\AdoptionController;
use App\Http\Controllers\Public\AuthController;
use App\Http\Controllers\Public\CheckoutController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\ShopController;
use Illuminate\Support\Facades\Route;

/* Public Customer Routes */
Route::get('/', [HomeController::class, 'index'])->name('public.home');
Route::get('/adoption', [AdoptionController::class, 'index'])->name('public.adoption');
Route::get('/shop', [ShopController::class, 'index'])->name('public.shop');

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Cart actions
Route::post('/cart/add', [CheckoutController::class, 'addToCart'])->name('public.cart.add');
Route::post('/cart/remove', [CheckoutController::class, 'removeFromCart'])->name('public.cart.remove');
Route::post('/cart/update', [CheckoutController::class, 'updateCart'])->name('public.cart.update');

// Checkout flow
Route::get('/cart', [CheckoutController::class, 'cart'])->name('public.cart');

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'checkout'])->name('public.checkout');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('public.checkout.process');
    Route::get('/payment/{order_code}', [CheckoutController::class, 'payment'])->name('public.payment');
    Route::post('/payment/{order_code}/confirm', [CheckoutController::class, 'confirm'])->name('public.payment.confirm');
    Route::get('/invoice/{order_code}', [CheckoutController::class, 'invoice'])->name('public.invoice');
    Route::get('/orders', [CheckoutController::class, 'orders'])->name('public.orders');
});

/* Admin Panel Routes (Protected by auth and role middleware) */
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    // Redirect /admin to dashboard
    Route::redirect('/', 'admin/dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Orders Management
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{id}', [OrderController::class, 'update'])->name('orders.update');

    // Cats & Products Resource CRUD
    Route::resource('cats', CatController::class);
    Route::resource('products', ProductController::class);
});
