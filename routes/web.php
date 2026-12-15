<?php

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Support\Locales;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

require __DIR__.'/admin.php';

// "/" → the visitor's saved or browser language.
Route::get('/', fn (Request $request) => redirect()->route('home', ['locale' => Locales::preferred($request)]));

Route::prefix('{locale}')
    ->where(['locale' => implode('|', Locales::codes())])
    ->middleware('locale')
    ->group(function () {
        Route::get('/', HomeController::class)->name('home');

        Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
        Route::get('/produk/{product:slug}', [ProductController::class, 'show'])->name('products.show');

        Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
        Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');

        Route::get('/bayar/{order}', [PaymentController::class, 'show'])->name('payment.show');
        Route::post('/bayar/{order}', [PaymentController::class, 'store'])->middleware('throttle:10,1')->name('payment.store');

        Route::get('/order/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::get('/cek-order', [OrderController::class, 'check'])->name('orders.check');
        Route::post('/cek-order', [OrderController::class, 'lookup'])->middleware('throttle:10,1')->name('orders.lookup');
    });

// A path without a locale prefix (e.g. /produk) → same path in the visitor's language.
Route::fallback(function (Request $request) {
    abort_if(Locales::isSupported($request->segment(1)) || $request->is('admin', 'admin/*'), 404);

    $query = $request->getQueryString();

    return redirect('/'.Locales::preferred($request).'/'.ltrim($request->path(), '/').($query ? '?'.$query : ''));
});
