<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ProductController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// REVISI 1: Tambahkan rute /check di bawah ini untuk tes awal di Postman
Route::get('/check', function () {
    return response()->json([
        'message' => 'API route works'
    ]);
});

Route::middleware(['App\Http\Middleware\Cors'])->group(function () {
    Route::post('products/{id}/reduce-stock', [ProductController::class, 'reduceStock']);
    Route::post('products/{id}/upload-image', [ProductController::class, 'uploadImage']);
    Route::apiResource('products', ProductController::class);
});