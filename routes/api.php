<?php

use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/product', function (Request $request) {
    return $request->product();
})->middleware('auth:sanctum');

Route::apiResource("product", ProductController::class);
