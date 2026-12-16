<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\StoreController as AdminStoreController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VoucherController as AdminVoucherController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Seller\ProductController as SellerProductController;
use App\Http\Controllers\Seller\ReportController as SellerReportController;
use App\Http\Controllers\Seller\StoreProfileController as SellerStoreProfileController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// Public Storefront
// =========================================================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/products/{slug}', [CatalogController::class, 'show'])->name('catalog.show');
Route::get('/stores/{slug}', [CatalogController::class, 'store'])->name('stores.show');

// =========================================================================
// Authentication
// =========================================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// =========================================================================
// Authenticated Shopping & Customer Account Routes (All Active Users)
// =========================================================================
Route::middleware(['auth', 'role:customer,seller,admin'])->group(function () {
    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/select-all', [CartController::class, 'toggleSelectAll'])->name('cart.select-all');
    Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/validate-voucher', [CheckoutController::class, 'validateVoucher'])->name('checkout.validate-voucher');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');

    // Customer Orders, Payment, Invoice & Reviews
    Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{orderCode}', [CustomerOrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{orderCode}/payment', [CustomerOrderController::class, 'payment'])->name('orders.payment');
    Route::post('/orders/{orderCode}/payment/proof', [CustomerOrderController::class, 'uploadProof'])->name('orders.upload-proof');
    Route::post('/orders/{orderCode}/payment/simulate', [CustomerOrderController::class, 'simulatePay'])->name('orders.simulate-pay');
    Route::post('/orders/{orderCode}/confirm-received', [CustomerOrderController::class, 'confirmReceived'])->name('orders.confirm-received');
    Route::post('/orders/{orderCode}/cancel', [CustomerOrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{orderCode}/reviews', [CustomerOrderController::class, 'storeReview'])->name('orders.review');
    Route::get('/orders/{orderCode}/invoice', [CustomerOrderController::class, 'invoice'])->name('orders.invoice');

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    // Account Profile & Addresses
    Route::get('/account/profile', [AccountController::class, 'profile'])->name('account.profile');
    Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password.update');
    Route::post('/account/open-store', [AccountController::class, 'openStore'])->name('account.open-store');

    Route::get('/account/addresses', [AccountController::class, 'addresses'])->name('account.addresses.index');
    Route::post('/account/addresses', [AccountController::class, 'storeAddress'])->name('account.addresses.store');
    Route::put('/account/addresses/{address}', [AccountController::class, 'updateAddress'])->name('account.addresses.update');
    Route::patch('/account/addresses/{address}/default', [AccountController::class, 'setDefaultAddress'])->name('account.addresses.default');
    Route::delete('/account/addresses/{address}', [AccountController::class, 'destroyAddress'])->name('account.addresses.destroy');
});

// =========================================================================
// Seller Center Routes (role: seller)
// =========================================================================
Route::prefix('seller')->name('seller.')->middleware(['auth', 'role:seller'])->group(function () {
    Route::get('/dashboard', [SellerDashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', SellerProductController::class)->except(['show']);

    Route::get('/orders', [SellerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [SellerOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [SellerOrderController::class, 'updateStatus'])->name('orders.status');

    Route::get('/store', [SellerStoreProfileController::class, 'edit'])->name('store.edit');
    Route::put('/store', [SellerStoreProfileController::class, 'update'])->name('store.update');

    Route::get('/reports', [SellerReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [SellerReportController::class, 'exportCsv'])->name('reports.export');
});

// =========================================================================
// Admin Panel Routes (role: admin)
// =========================================================================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', AdminCategoryController::class)->except(['show']);
    Route::resource('products', AdminProductController::class)->except(['show']);
    Route::resource('users', AdminUserController::class)->except(['show']);
    Route::resource('vouchers', AdminVoucherController::class)->except(['show']);

    Route::get('/stores', [AdminStoreController::class, 'index'])->name('stores.index');
    Route::patch('/stores/{store}/verify', [AdminStoreController::class, 'toggleVerify'])->name('stores.verify');
    Route::patch('/stores/{store}/status', [AdminStoreController::class, 'toggleStatus'])->name('stores.status');

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments/{payment}/approve', [AdminPaymentController::class, 'approve'])->name('payments.approve');
    Route::post('/payments/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('payments.reject');

    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [AdminReportController::class, 'exportCsv'])->name('reports.export');
});
