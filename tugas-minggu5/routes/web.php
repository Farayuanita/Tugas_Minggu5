<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DiscountController;
use App\Http\Controllers\ProductLossController;
use App\Http\Controllers\OutletController;

Route::get('/', function () {
    return redirect()->route('admin.diskon.index');
});

Route::prefix('admin')->name('admin.')->group(function () {
    // Diskon
    Route::get('/diskon', [DiscountController::class, 'index'])->name('diskon.index');
    Route::get('/diskon/data-eloquent', [DiscountController::class, 'getDataEloquent'])->name('diskon.data.eloquent');
    Route::get('/diskon/data-qb', [DiscountController::class, 'getDataQB'])->name('diskon.data.qb');
    Route::post('/diskon/store', [DiscountController::class, 'store'])->name('diskon.store');
    Route::post('/diskon/update/{id}', [DiscountController::class, 'update'])->name('diskon.update');
    Route::get('/diskon/search-product', [DiscountController::class, 'searchProduct'])->name('diskon.search-product');
    Route::delete('/diskon/{id}', [DiscountController::class, 'delete'])->name('diskon.delete');

    // Kerugian
    Route::get('/kerugian', [ProductLossController::class, 'index'])->name('kerugian.index');
    Route::get('/kerugian/data-eloquent', [ProductLossController::class, 'getDataEloquent'])->name('kerugian.data.eloquent');
    Route::get('/kerugian/data-qb', [ProductLossController::class, 'getDataQB'])->name('kerugian.data.qb');
    Route::post('/kerugian/store', [ProductLossController::class, 'store'])->name('kerugian.store');
    Route::post('/kerugian/verify/{id}', [ProductLossController::class, 'verify'])->name('kerugian.verify');

    // Outlet
    Route::get('/outlet', [OutletController::class, 'index'])->name('outlet.index');
    Route::get('/outlet/data-eloquent', [OutletController::class, 'getDataEloquent'])->name('outlet.data.eloquent');
    Route::get('/outlet/data-qb', [OutletController::class, 'getDataQB'])->name('outlet.data.qb');
    Route::post('/outlet/store', [OutletController::class, 'store'])->name('outlet.store');
    Route::post('/outlet/update/{id}', [OutletController::class, 'update'])->name('outlet.update');
    Route::delete('/outlet/delete/{id}', [OutletController::class, 'delete'])->name('outlet.delete');
});
