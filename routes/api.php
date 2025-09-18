<?php

use App\Http\Controllers\InventoryItemController;
use App\Http\Controllers\StockController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StockTransferController;


Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('warehouses', WarehouseController::class);
    Route::apiResource('inventory-items', InventoryItemController::class);
    Route::get('inventory', [InventoryItemController::class, 'index']);

    Route::apiResource('stocks', StockController::class);

    Route::post('stock-transfers', [StockTransferController::class, 'store']);
    Route::get('warehouses/{warehouse}/inventory', [WarehouseController::class, 'inventory']);
});

Route::post('login', [AuthController::class, 'login']);