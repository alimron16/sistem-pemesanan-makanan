
<?php

use App\Http\Controllers\ReportController;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ShopController;
use App\Http\Middleware\AdminMiddleware;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {

        // Cetak struk pesanan offline
        Route::get('/orders/{order}/print', [OrderController::class, 'print'])->name('orders.print');
    // Fitur Shop (Customer)
    Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
    Route::post('/shop/add/{id}', [ShopController::class, 'addToCart'])->name('shop.add');
    Route::get('/cart', [ShopController::class, 'cart'])->name('shop.cart');
    Route::patch('/cart/update/{id}', [ShopController::class, 'updateCart'])->name('shop.updateCart');
    Route::post('/checkout', [ShopController::class, 'checkout'])->name('shop.checkout');
    Route::get('/shop/payment/{order}', [ShopController::class, 'paymentForm'])->name('shop.payment');
    Route::post('/shop/pay', [ShopController::class, 'pay'])->name('shop.pay');

    // Fitur Order (Akses untuk semua role yang login, logic pembatasan data ada di Controller)

    Route::resource('orders', OrderController::class);
    Route::post('/orders/{order}/payments', [PaymentController::class,'store'])->name('orders.payments.store');

    // Nested resource untuk order items (hapus item)
    Route::delete('/orders/{order}/items/{item}', [OrderController::class, 'destroyItem'])->name('orders.items.destroy');

    // Fitur Admin (Hanya Admin yang boleh kelola Menu & Kategori)
    Route::middleware([AdminMiddleware::class])->group(function () {
        Route::resource('categories', CategoryController::class);
        Route::resource('menus', MenuController::class);
        Route::resource('bank-accounts', \App\Http\Controllers\BankAccountController::class);
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });

});
