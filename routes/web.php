<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BomController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MaterialAllocationController;
use App\Http\Controllers\PurchaseIntentController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // BOM Upload — Admin, Engineer only (register before /bom/{bom} to avoid route conflict)
    Route::middleware('role:Admin|Engineer')->group(function () {
        Route::get('/bom/upload', [BomController::class, 'create'])->name('bom.create');
        Route::post('/bom', [BomController::class, 'store'])->name('bom.store');
    });

    // BOM View — all authenticated roles
    Route::middleware('role:Admin|Engineer')->group(function () {
        Route::get('/bom', [BomController::class, 'index'])->name('bom.index');
        Route::get('/bom/{bom}', [BomController::class, 'show'])->name('bom.show');
        Route::get('/bom/{bom}/status', [BomController::class, 'status'])->name('bom.status');
    });

    // Purchase Intents — Admin, Purchase Dept only
    Route::middleware('role:Admin|Purchase Dept')->group(function () {
        Route::get('/purchase-intents', [PurchaseIntentController::class, 'index'])->name('purchase-intents.index');
        Route::patch('/purchase-intents/{intent}/status', [PurchaseIntentController::class, 'updateStatus'])
            ->name('purchase-intents.update-status');
    });

    // Material Allocations — Admin, Store Manager only
    Route::middleware('role:Admin|Store Manager')->group(function () {
        Route::get('/allocations', [MaterialAllocationController::class, 'index'])->name('allocations.index');
    });
});
