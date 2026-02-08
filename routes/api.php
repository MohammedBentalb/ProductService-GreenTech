<?php

use App\Http\Controllers\FavoritController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;


Route::prefix('v1/products')->group(function () {
    Route::get('/', [ProductController::class, 'showAll'])->name('products.index');      // GET /products
    Route::get('/{product}', [ProductController::class, 'show'])->name('products.show'); // GET /products/{id}
    Route::post('/', [ProductController::class, 'create'])->name('products.create');    // POST /products
    Route::put('/{product}', [ProductController::class, 'edit'])->name('products.update'); // PUT /products/{id}
    Route::delete('/{product}', [ProductController::class, 'destroy'])->name('products.destroy'); // DELETE /products/{id}
    });
    
Route::prefix('/v1/favorites')->group(function () {
    Route::get('/', [FavoritController::class, 'showAll']);
    Route::put('/{product}', [FavoritController::class, 'toggle']);
});