<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FoodController as AdminFoodController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PromotionController as AdminPromotionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderTrackingController;
use Illuminate\Support\Facades\Route;

// Health Check (Render keep-alive & uptime monitoring, no DB query)
Route::get('/health', function () {
    return response('OK', 200)->header('Content-Type', 'text/plain');
})->name('health');

// Storefront
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/foods/{food:slug}', [MenuController::class, 'show'])->name('foods.show');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/items/{cartItem}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/items/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');

// Checkout & Sandbox Payment
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/sandbox-payment/{order:order_code}', [CheckoutController::class, 'sandboxShow'])->name('sandbox.payment');
Route::post('/sandbox-payment/{order:order_code}', [CheckoutController::class, 'sandboxComplete'])->name('sandbox.payment.complete');

// Order Tracking (6 statuses + real-time poll)
Route::get('/orders/track', [OrderTrackingController::class, 'trackForm'])->name('orders.track');
Route::get('/orders/{order:order_code}', [OrderTrackingController::class, 'show'])->name('orders.show');
Route::get('/orders/{order:order_code}/status-poll', [OrderTrackingController::class, 'statusPoll'])->name('orders.status-poll');
Route::post('/orders/{order:order_code}/cancel', [OrderTrackingController::class, 'cancel'])->name('orders.cancel');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Customer Account
Route::middleware('auth')->prefix('account')->name('account.')->group(function () {
    Route::get('/', [AccountController::class, 'index'])->name('index');
    Route::put('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
    Route::put('/password', [AccountController::class, 'updatePassword'])->name('password.update');
    Route::post('/addresses', [AccountController::class, 'storeAddress'])->name('addresses.store');
    Route::put('/addresses/{address}/default', [AccountController::class, 'setDefaultAddress'])->name('addresses.default');
    Route::delete('/addresses/{address}', [AccountController::class, 'destroyAddress'])->name('addresses.destroy');
    Route::get('/orders', [AccountController::class, 'orders'])->name('orders');
});

// Admin Portal
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Foods
    Route::resource('foods', AdminFoodController::class)->except(['show']);
    Route::patch('foods/{food}/toggle-availability', [AdminFoodController::class, 'toggleAvailability'])
        ->name('foods.toggle-availability');

    // Categories
    Route::resource('categories', AdminCategoryController::class)->except(['show']);

    // Orders (6-step workflow)
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order:order_code}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order:order_code}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');

    // Customers
    Route::get('customers', [AdminCustomerController::class, 'index'])->name('customers.index');
    Route::get('customers/{customer}', [AdminCustomerController::class, 'show'])->name('customers.show');
    Route::patch('customers/{customer}/toggle-status', [AdminCustomerController::class, 'toggleStatus'])
        ->name('customers.toggle-status');

    // Promotions
    Route::resource('promotions', AdminPromotionController::class)->except(['show']);
});
