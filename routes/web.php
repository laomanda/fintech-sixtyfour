<?php

use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\CustomerCartController;
use App\Http\Controllers\CustomerCheckoutController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\StockMovementController as AdminStockMovementController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\ActivityLogController as AdminActivityLogController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

use App\Http\Controllers\Kasir\DashboardController as KasirDashboardController;
use App\Http\Controllers\Kasir\CartController as KasirCartController;
use App\Http\Controllers\Kasir\TransaksiController as KasirTransaksiController;
use App\Http\Controllers\Kasir\LaporanController as KasirLaporanController;
use App\Http\Controllers\Kasir\PaymentController as KasirPaymentController;

/*
|--------------------------------------------------------------------------
| Public / Landing Routes
|--------------------------------------------------------------------------
*/

// Landing page
Route::get('/', [LandingController::class, 'index'])->name('home');

// Halaman katalog produk
Route::get('/produk', [LandingController::class, 'productList'])->name('produk.list');

// Detail produk
Route::get('/produk/{id}', [LandingController::class, 'showProduct'])->name('produk.show');

// Product availability (AJAX)
Route::get('/produk/{id}/availability', [LandingController::class, 'availability'])->name('produk.availability');

// Kirim ulasan produk (customer review)
Route::post('/produk/{productId}/review', [ReviewController::class, 'store'])->name('produk.review.store');

/*
|--------------------------------------------------------------------------
| Customer Cart & Checkout (Guest, pakai session)
|--------------------------------------------------------------------------
*/

// Cart customer
Route::get('/cart', [CustomerCartController::class, 'index'])->name('customer.cart.index');

// Tambah produk ke cart
Route::post('/cart/add/{productId}', [CustomerCartController::class, 'add'])->name('customer.cart.add');

// Update qty item cart
Route::patch('/cart/item/{item}', [CustomerCartController::class, 'update'])->name('customer.cart.item.update');

// Hapus item dari cart
Route::delete('/cart/item/{item}', [CustomerCartController::class, 'destroy'])->name('customer.cart.item.destroy');

// Kosongkan cart
Route::delete('/cart/clear', [CustomerCartController::class, 'clear'])->name('customer.cart.clear');

// Checkout
Route::get('/checkout', [CustomerCheckoutController::class, 'showCheckout'])->name('customer.checkout.show');
Route::post('/checkout', [CustomerCheckoutController::class, 'processCheckout'])->name('customer.checkout.process');

// Halaman sukses setelah checkout
Route::get('/checkout/success/{id}', [CustomerCheckoutController::class, 'success'])->name('customer.checkout.success');

// Halaman gagal setelah checkout (transaksi dibatalkan)
Route::get('/checkout/failed/{id}', [CustomerCheckoutController::class, 'failed'])->name('customer.checkout.failed');

// Checkout QRIS
Route::get('/checkout/qris/{id}', [CustomerCheckoutController::class, 'showQris'])->name('customer.checkout.qris');
Route::post('/checkout/qris/{transaksi}/confirm', [CustomerCheckoutController::class, 'confirmQrisPayment'])->name('customer.checkout.qris.confirm');


/*
|--------------------------------------------------------------------------
| Auth Routes (Login / Logout)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        // Dashboard admin
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // CRUD Produk
        Route::resource('produk', AdminProductController::class)
            ->parameters(['produk' => 'product'])
            ->names('produk');

        // CRUD Galeri (landing gallery)
        Route::resource('galeri', AdminGalleryController::class)
            ->parameters(['galeri' => 'gallery'])
            ->names('galeri');

        // Manajemen stok (pergerakan stok)
        Route::get('/stok', [AdminStockMovementController::class, 'index'])
            ->name('stok.index');
        Route::get('/stok/create', [AdminStockMovementController::class, 'create'])
            ->name('stok.create');
        Route::post('/stok', [AdminStockMovementController::class, 'store'])
            ->name('stok.store');

        // Laporan penjualan
        Route::get('/laporan', [AdminLaporanController::class, 'index'])
            ->name('laporan.index');
        Route::get('/laporan/print', [AdminLaporanController::class, 'print'])
            ->name('laporan.print');

        // Activity log
        Route::get('/activity-logs', [AdminActivityLogController::class, 'index'])
            ->name('activity-logs.index');

        // CRUD User
        Route::resource('user', AdminUserController::class)
            ->parameters(['user' => 'user'])
            ->names('user');
    });


/*
|--------------------------------------------------------------------------
| Kasir Routes
|--------------------------------------------------------------------------
*/

Route::prefix('kasir')
    ->name('kasir.')
    ->middleware(['auth', 'role:kasir'])
    ->group(function () {

        // Dashboard kasir
        Route::get('/dashboard', [KasirDashboardController::class, 'index'])
            ->name('dashboard');

        // Cart kasir
        Route::get('/cart', [KasirCartController::class, 'index'])
            ->name('cart.index');
        Route::post('/cart/add/{productId}', [KasirCartController::class, 'add'])
            ->name('cart.add');
        Route::patch('/cart/item/{item}', [KasirCartController::class, 'update'])
            ->name('cart.item.update');
        Route::delete('/cart/item/{item}', [KasirCartController::class, 'destroy'])
            ->name('cart.item.destroy');
        Route::delete('/cart/clear', [KasirCartController::class, 'clear'])
            ->name('cart.clear');

        // Transaksi kasir
        Route::get('/transaksi', [KasirTransaksiController::class, 'index'])
            ->name('transaksi.index');
        Route::get('/transaksi/checkout', [KasirTransaksiController::class, 'create'])
            ->name('transaksi.create');
        Route::post('/transaksi', [KasirTransaksiController::class, 'store'])
            ->name('transaksi.store');
        Route::get('/transaksi/{transaksi}', [KasirTransaksiController::class, 'show'])
            ->name('transaksi.show');
        Route::get('/transaksi/{transaksi}/print', [KasirTransaksiController::class, 'print'])
            ->name('transaksi.print');

        // Payment kasir
        Route::get('/payment/waiting-cash', [KasirPaymentController::class, 'waitingCash'])
            ->name('payment.waiting-cash');
        Route::get('/payment/waiting-cash/partial', [KasirPaymentController::class, 'waitingCashPartial'])
            ->name('payment.waiting-cash.partial');
        Route::get('/payment/waiting-qris', [KasirPaymentController::class, 'waitingQris'])
            ->name('payment.waiting-qris');
        Route::get('/payment/waiting-qris/partial', [KasirPaymentController::class, 'waitingQrisPartial'])
            ->name('payment.waiting-qris.partial');
        Route::get('/payment/failed-cash', [KasirPaymentController::class, 'failedCash'])
            ->name('payment.failed-cash');
        Route::post('/payment/confirm-cash/{transaksi}', [KasirPaymentController::class, 'confirmCash'])
            ->name('payment.confirm-cash');
        Route::delete('/payment/cancel-cash/{transaksi}', [KasirPaymentController::class, 'cancelCash'])
            ->name('payment.cancel-cash');
        Route::post('/payment/confirm-qris/{transaksi}', [KasirPaymentController::class, 'confirmQris'])
            ->name('payment.confirm-qris');

        // Laporan kasir
        Route::get('/laporan', [KasirLaporanController::class, 'index'])
            ->name('laporan.index');
        Route::get('/laporan/print', [KasirLaporanController::class, 'print'])
            ->name('laporan.print');
    });


/*
|--------------------------------------------------------------------------
| Fallback 404
|--------------------------------------------------------------------------
*/

Route::fallback(function () {
    return response()
        ->view('errors.404-page', [], Response::HTTP_NOT_FOUND);
})->name('404');
