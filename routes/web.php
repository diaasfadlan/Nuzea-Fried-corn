<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\Auth\AdminLoginController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminTransactionController;
use App\Http\Controllers\Admin\SalesReportController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;

// =====================
// 🏠 HALAMAN UTAMA
// =====================
Route::get('/', function () {
    return view('landing');
})->name('landing');

// =====================
// 👤 DASHBOARD USER
// =====================
Route::get('/dashboard', function () {
    return view('user.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// =====================
// 🔐 LOGIN ADMIN
// =====================
Route::get('/login_admin', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/login_admin', [AdminLoginController::class, 'login'])->name('admin.login.submit');

// =====================
// 🧭 ADMIN AREA
// =====================
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/users', [AdminDashboardController::class, 'users'])->name('admin.users');
        Route::delete('/users/{id}', [AdminDashboardController::class, 'deleteUser'])->name('admin.users.delete');
        Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('admin.transactions');
        Route::get('/reports', [SalesReportController::class, 'index'])->name('admin.reports');
        Route::post('/reports/generate', [SalesReportController::class, 'generate'])->name('admin.reports.generate');

        // CRUD Produk
        Route::get('/products', [ProductController::class, 'adminIndex'])->name('admin.products');
        Route::get('/products/create', [ProductController::class, 'create'])->name('admin.products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('admin.products.store');
        Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
        Route::put('/products/{id}', [ProductController::class, 'update'])->name('admin.products.update');
        Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('admin.products.destroy');

        // 📜 Transaksi / Pesanan
        Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('admin.transactions');
        Route::post('/transactions/{id}/verify', [AdminTransactionController::class, 'verify'])->name('admin.transactions.verify');
    });

// =====================
// 🛍️ ROUTE USER
// =====================
Route::middleware('auth')->group(function () {
    // Profil
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Produk
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

    // Review
    Route::post('/products/{id}/review', [ReviewController::class, 'store'])->name('products.review.store');

    // 🛒 Keranjang
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    // 💳 Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success/{id}', [CheckoutController::class, 'success'])->name('checkout.success');

    // Contact
    Route::get('/contact', [ContactController::class, 'index'])->name('contact');
});

// =====================
// 🔐 AUTH (BREEZE)
// =====================
require __DIR__.'/auth.php';
