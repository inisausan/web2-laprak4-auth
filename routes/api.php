<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\CategoryController;

// Bungkus semua rute ke dalam prefix v1
Route::prefix('v1')->group(function () {

    // Rute Publik (Sekarang menjadi api/v1/register & api/v1/login)
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    // Rute Terproteksi Token (Sekarang menjadi api/v1/categories dan api/v1/items)
    Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {

        // CRUD Categories
        Route::apiResource('categories', CategoryController::class)->except(['destroy']);
        Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->middleware('role:admin');

        // CRUD Items
        Route::apiResource('items', ItemController::class)->except(['destroy']);
        Route::delete('items/{item}', [ItemController::class, 'destroy'])->middleware('role:admin');
    });
});


