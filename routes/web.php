<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\CampaignController as AdminCampaignController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductReviewController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\StoreController as AdminStoreController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VoucherController;
use App\Http\Controllers\Buyer\OrderCancellationController;
use App\Http\Controllers\Buyer\ProductReviewController as BuyerProductReviewController;
use App\Http\Controllers\Buyer\ShippingAddressController;
use App\Http\Controllers\Buyer\WishlistController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MidtransPaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicStoreController;
use App\Http\Controllers\Seller\CampaignProductController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Seller\ProductController as SellerProductController;
use App\Http\Controllers\Seller\StoreController as SellerStoreController;
use Illuminate\Support\Facades\Route;

// HALAMAN PUBLIK
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/products', [CatalogController::class, 'index'])
    ->name('products.index');

Route::get('/products/{product:slug}', [CatalogController::class, 'show'])
    ->name('products.show');
Route::get('/stores/{store:slug}', [PublicStoreController::class, 'show'])
    ->name('stores.show');
Route::get('/campaigns', [CampaignController::class, 'index'])
    ->name('campaigns.index');

Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'seller' => redirect()->route('seller.dashboard'),
        default => redirect()->route('home'),
    };
})->middleware('auth')->name('dashboard');

Route::post('/midtrans/notifications', [MidtransPaymentController::class, 'notification'])
    ->name('midtrans.notifications');

// HALAMAN CUSTOMER
Route::middleware('auth')->group(function () {

    Route::get('/seller/apply', [SellerStoreController::class, 'apply'])->name('seller.apply');
    Route::post('/seller/apply', [SellerStoreController::class, 'submitApplication'])->name('seller.apply.store');

    Route::get('/addresses', [ShippingAddressController::class, 'index'])->name('addresses.index');
    Route::post('/addresses', [ShippingAddressController::class, 'store'])->name('addresses.store');
    Route::put('/addresses/{shippingAddress}', [ShippingAddressController::class, 'update'])->name('addresses.update');
    Route::delete('/addresses/{shippingAddress}', [ShippingAddressController::class, 'destroy'])->name('addresses.destroy');

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{product}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');

    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart', [CartController::class, 'store'])
        ->name('cart.store');

    Route::patch('/cart/{cartItem}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])
        ->name('cart.destroy');

    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    Route::get('/orders/{order}/payment', [MidtransPaymentController::class, 'show'])
        ->name('orders.payment');
    Route::post('/orders/{order}/payment/refresh', [MidtransPaymentController::class, 'refreshStatus'])
        ->middleware('throttle:30,1')
        ->name('orders.payment.refresh');
    Route::get('/orders', [CustomerOrderController::class, 'index'])
        ->name('orders.index');
    Route::get('/orders/{order}', [CustomerOrderController::class, 'show'])
        ->name('orders.show');
    Route::post('/orders/{order}/cancellation', [OrderCancellationController::class, 'store'])
        ->name('orders.cancellation.store');
    Route::post('/orders/{order}/seller-orders/{sellerOrder}/complete', [CustomerOrderController::class, 'completeSellerOrder'])
        ->name('orders.seller-orders.complete');
    Route::post('/orders/{order}/items/{orderItem}/reviews', [BuyerProductReviewController::class, 'store'])
        ->name('orders.items.reviews.store');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::prefix('seller')
    ->name('seller.')
    ->middleware(['auth', 'seller'])
    ->group(function (): void {
        Route::get('/', [SellerStoreController::class, 'dashboard'])->name('dashboard');
        Route::get('/store/edit', [SellerStoreController::class, 'edit'])->name('store.edit');
        Route::put('/store', [SellerStoreController::class, 'update'])->name('store.update');
        Route::resource('products', SellerProductController::class)->except(['show']);
        Route::get('/orders', [SellerOrderController::class, 'index'])->name('orders.index');
        Route::patch('/orders/{sellerOrder}', [SellerOrderController::class, 'update'])->name('orders.update');
        Route::get('/campaigns', [CampaignProductController::class, 'index'])->name('campaigns.index');
        Route::post('/campaigns', [CampaignProductController::class, 'store'])->name('campaigns.store');
    });

// HALAMAN ADMIN
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('categories', CategoryController::class)
            ->except(['show']);

        Route::resource('products', ProductController::class)
            ->except(['show']);
        Route::patch('/products/{product}/moderation', [ProductController::class, 'moderate'])
            ->name('products.moderation.update');
        Route::patch('/products/{product}/featured', [ProductController::class, 'toggleFeatured'])
            ->name('products.featured.update');

        Route::resource('orders', OrderController::class)
            ->only(['index', 'show', 'update']);
        Route::patch('/orders/{order}/cancellation', [OrderController::class, 'reviewCancellation'])
            ->name('orders.cancellation.update');
        Route::get('/reviews', [ProductReviewController::class, 'index'])
            ->name('reviews.index');
        Route::patch('/reviews/{review}', [ProductReviewController::class, 'update'])
            ->name('reviews.update');
        Route::get('/audit-logs', [AuditLogController::class, 'index'])
            ->name('audit-logs.index');
        Route::get('/campaigns', [AdminCampaignController::class, 'index'])->name('campaigns.index');
        Route::post('/campaigns', [AdminCampaignController::class, 'store'])->name('campaigns.store');
        Route::patch('/campaigns/{campaign}', [AdminCampaignController::class, 'update'])->name('campaigns.update');
        Route::patch('/campaigns/{campaign}/submissions/{submission}', [AdminCampaignController::class, 'reviewSubmission'])
            ->name('campaigns.submissions.update');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::resource('vouchers', VoucherController::class)->except(['show', 'destroy']);

        Route::resource('users', UserController::class)
            ->only(['index', 'show', 'update', 'destroy']);
        Route::get('/stores', [AdminStoreController::class, 'index'])->name('stores.index');
        Route::patch('/stores/{store}', [AdminStoreController::class, 'update'])->name('stores.update');
    });

require __DIR__.'/auth.php';
