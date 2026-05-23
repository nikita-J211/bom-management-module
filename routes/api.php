<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\BomApiController;
use App\Http\Controllers\Api\MaterialAllocationApiController;
use App\Http\Controllers\Api\PurchaseIntentApiController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthApiController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);

    Route::get('/boms', [BomApiController::class, 'index']);
    Route::post('/boms/upload', [BomApiController::class, 'store']);
    Route::get('/boms/{bom}', [BomApiController::class, 'show']);
    Route::get('/boms/{bom}/status', [BomApiController::class, 'status']);

    Route::get('/purchase-intents', [PurchaseIntentApiController::class, 'index']);
    Route::get('/allocations', [MaterialAllocationApiController::class, 'index']);
});
