<?php

use App\Http\Controllers\BookCategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SubscriptionPackageBookController;
use App\Http\Controllers\SubscriptionPackageController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware(['IsGuest'])->group(function () {

    Route::get('/register', function () {
        return view('register');
    })->name('register');

    Route::post('/register', [UserController::class, 'store'])->name('register.store');

    Route::get('/login', function () {
        return view('login');
    })->name('login');
    Route::post('/login', [UserController::class, 'login'])->name('login.store');
});

Route::middleware(['IsLoggedIn'])->group(function () {

    Route::get('/logout', [UserController::class, 'logout'])->name('logout');

    Route::get('/carts', [CartController::class, 'index'])->name('carts');
    Route::post('/carts', [CartController::class, 'store'])->name('carts.store');
    Route::delete('/carts/{id}', [CartController::class, 'destroy'])->name('carts.destroy');

    Route::post('/checkouts', [CheckoutController::class, 'store'])->name('checkouts.store');
    Route::get('checkouts/{id}',  [CheckoutController::class, 'show'])->name('checkouts.show'); 

    Route::get('/subscription-package/{id}/checkout', [SubscriptionPackageController::class, 'checkoutPage'])->name('subscription-package.checkout.page');
    Route::post('/subscription-package/{id}/checkout', [SubscriptionPackageController::class, 'checkout'])->name('subscription-package.checkout');
    Route::get('/riwayat-pembelian', [HistoryController::class, 'index'])
        ->name('purchase-history');

    Route::prefix('admin')->name('admin.')->middleware(['IsAdmin'])->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::get('book-categories/export', [BookCategoryController::class, 'export'])->name('book-categories.export');
        Route::get('subscription-packages/export', [SubscriptionPackageController::class, 'export'])->name('subscription-packages.export');
        Route::get('books/export', [BookController::class, 'export'])->name('books.export');

        Route::resource('books', BookController::class)->except(['show']);
        Route::resource('book-categories', BookCategoryController::class);
        Route::resource('subscription-packages', SubscriptionPackageController::class)->except(['show']);
        Route::get('subscription-packages/{id}/books', [SubscriptionPackageBookController::class, 'show'])->name('subscription-packages.books');
        Route::post('subscription-packages/{id}/books', [SubscriptionPackageBookController::class, 'store'])->name('subscription-packages.books.store');

    });
});

Route::get('/search', [HomeController::class, 'search'])->name('search');
Route::get('/books/{id}', [BookController::class, 'show'])->name('books.show');
Route::get('/kategori/{category}', [HomeController::class, 'category'])->name('categories.show');
Route::get('/detail-paket/{id}', [SubscriptionPackageController::class, 'detail'])->name('subscription-packages.detail');
