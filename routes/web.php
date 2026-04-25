<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// 🔥 Dashboard (langsung tanpa login)
Route::get('/', [ProductController::class, 'index'])->name('products.index');

// =========================
// CRUD PRODUCT
// =========================

// create
Route::get('/product/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/product', [ProductController::class, 'store'])->name('products.store');

// show
Route::get('/product/{product}', [ProductController::class, 'show'])->name('products.show');

// edit
Route::get('/product/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/product/{product}', [ProductController::class, 'update'])->name('products.update');

// delete
Route::delete('/product/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

// =========================
// EXPORT
// =========================
Route::get('/product-export', [ProductController::class, 'export'])->name('products.export');
Route::get('/product-export-pdf', [ProductController::class, 'exportPdf'])->name('products.exportPdf');