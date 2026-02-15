<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\FrontendPageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendPageController::class, 'home'])->name('frontend.home');

Route::get('/shop', [FrontendPageController::class, 'shop'])->name('frontend.shop');
Route::get('/product-details', [FrontendPageController::class, 'productDetails'])->name('frontend.product-details');
Route::get('/cart', [FrontendPageController::class, 'cart'])->name('frontend.cart');
Route::get('/checkout', [FrontendPageController::class, 'checkout'])->name('frontend.checkout');
Route::get('/contact', [FrontendPageController::class, 'contact'])->name('frontend.contact');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        if (request()->user()?->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('frontend.home');
    })->name('dashboard');

    Route::get('/my-account', [FrontendPageController::class, 'myAccount'])->name('frontend.my-account');
    Route::get('/wishlist', [FrontendPageController::class, 'wishlist'])->name('frontend.wishlist');
    Route::get('/orders', [FrontendPageController::class, 'orders'])->name('frontend.orders');
    Route::get('/order-details', [FrontendPageController::class, 'orderDetails'])->name('frontend.order-details');
    Route::get('/address', [FrontendPageController::class, 'address'])->name('frontend.address');
    Route::get('/add-address', [FrontendPageController::class, 'addAddress'])->name('frontend.add-address');
    Route::get('/update-address', [FrontendPageController::class, 'updateAddress'])->name('frontend.update-address');
    Route::get('/account-details', [FrontendPageController::class, 'accountDetails'])->name('frontend.account-details');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('home');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
});

require __DIR__.'/auth.php';

Route::get('/{page}.html', function (string $page) {
    return redirect('/' . strtolower($page), 301);
})->where('page', '[A-Za-z0-9\-]+');

Route::get('/{page}', [FrontendPageController::class, 'show'])
    ->where('page', '[A-Za-z0-9\-]+')
    ->name('frontend.page');
