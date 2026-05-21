<?php

use App\Http\Controllers\ProductController;

Route::get('/katalog', [ProductController::class, 'index']);

Route::get('/produk/tambah', [ProductController::class, 'create']);

Route::post('/produk/simpan', [ProductController::class, 'store']);
