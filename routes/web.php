<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReviewAnnotationController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\SentimentDashboardController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Store\AddressController;
use App\Http\Controllers\Store\CartController;
use App\Http\Controllers\Store\CheckoutController;
use App\Http\Controllers\Store\HomeController;
use App\Http\Controllers\Store\OrderController;
use App\Http\Controllers\Store\ProductCatalogController;
use App\Http\Controllers\Store\ProfileController;
use App\Http\Controllers\Store\ReviewController;
use Illuminate\Support\Facades\Route;

// Public Storefront
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/store-reviews', [ReviewController::class, 'storeIndex'])->name('store-reviews.index');
Route::get('/categories', [ProductCatalogController::class, 'categories'])->name('categories.index');
Route::get('/shop', [ProductCatalogController::class, 'index'])->name('shop.index');
Route::get('/products/{product:slug}', [ProductCatalogController::class, 'show'])->name('products.show');

// Shopping Cart (guests & authenticated shoppers)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/items', [CartController::class, 'store'])->name('cart.store');
Route::patch('/cart/items/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/items/{product}', [CartController::class, 'destroy'])->name('cart.destroy');

// Authentication
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'store'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Authenticated Customer Account, Checkout & Orders
Route::middleware('auth')->group(function (): void {
    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::post('/store-reviews', [ReviewController::class, 'storeShopReview'])->name('store-reviews.store');
    Route::post('/products/{product:slug}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    Route::post('/profile/addresses', [AddressController::class, 'store'])->name('profile.addresses.store');
    Route::put('/profile/addresses/{address}', [AddressController::class, 'update'])->name('profile.addresses.update');
    Route::patch('/profile/addresses/{address}/default', [AddressController::class, 'setDefault'])->name('profile.addresses.default');
    Route::delete('/profile/addresses/{address}', [AddressController::class, 'destroy'])->name('profile.addresses.destroy');
});

// Administration
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', AdminCategoryController::class)->except('show');
        Route::resource('products', AdminProductController::class)->except('show');
        Route::delete('/products/{product}/images/{image}', [AdminProductController::class, 'destroyImage'])
            ->name('products.images.destroy');

        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status.update');

        Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers.index');
        Route::get('/customers/{customer}', [AdminCustomerController::class, 'show'])->name('customers.show');
        Route::patch('/customers/{customer}/toggle-status', [AdminCustomerController::class, 'toggleStatus'])->name('customers.toggle-status');

        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::get('/reviews/{review}', [AdminReviewController::class, 'show'])->name('reviews.show');
        Route::patch('/reviews/{review}/moderate', [AdminReviewController::class, 'moderate'])->name('reviews.moderate');
        Route::patch('/reviews/{review}/reply', [AdminReviewController::class, 'reply'])->name('reviews.reply');

        Route::get('/sentiment', [SentimentDashboardController::class, 'index'])->name('sentiment.index');
        Route::post('/sentiment/analyze-pending', [SentimentDashboardController::class, 'analyzePending'])->name('sentiment.analyze-pending');
        Route::get('/sentiment/export-csv', [SentimentDashboardController::class, 'exportCsv'])->name('sentiment.export');
        Route::get('/sentiment/export-labeled-csv', [SentimentDashboardController::class, 'exportLabeledCsv'])->name('sentiment.export-labeled');
        Route::get('/sentiment/annotations', [ReviewAnnotationController::class, 'index'])->name('sentiment.annotations.index');
        Route::post('/sentiment/annotations/{review}', [ReviewAnnotationController::class, 'store'])->name('sentiment.annotations.store');
        Route::delete('/sentiment/annotations/{review}', [ReviewAnnotationController::class, 'destroy'])->name('sentiment.annotations.destroy');
        Route::post('/sentiment/import-csv', [ReviewAnnotationController::class, 'import'])->name('sentiment.import');
        Route::get('/sentiment/import-template', [ReviewAnnotationController::class, 'downloadImportTemplate'])->name('sentiment.import-template');
    });
