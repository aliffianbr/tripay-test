<?php

use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'index'])->name('shop.index');
Route::get('/checkout/{product}', [ShopController::class, 'checkoutData'])->name('shop.checkout-data');
Route::post('/checkout/{product}', [ShopController::class, 'store'])->name('shop.checkout');

Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
Route::post('/invoices/{reference}/check-status', [InvoiceController::class, 'checkStatus'])->name('invoices.check-status');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/invoices', [InvoiceController::class, 'adminIndex'])->name('invoices.index');
});
