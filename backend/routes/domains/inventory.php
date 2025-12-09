<?php

use Illuminate\Support\Facades\Route;
use App\Domains\Inventory\Controllers\InventoryController;
use App\Domains\Inventory\Controllers\ProductController;
use App\Domains\Inventory\Controllers\ProductPriceController;
use App\Domains\Inventory\Controllers\ProductVariantController;
use App\Domains\Inventory\Controllers\ProductImageController;
use App\Domains\Inventory\Controllers\StockTransferController;
use App\Domains\Inventory\Controllers\StocktakeController;
use App\Domains\Inventory\Controllers\InventoryAdjustmentController;

// Inventory domain routes
Route::prefix('inventory')->middleware('auth:sanctum')->group(function () {
    // Product management
    Route::apiResource('products', ProductController::class)->middleware('permission:manage-products');
    Route::post('products/{product}/prices', [ProductPriceController::class, 'store'])->middleware('permission:manage-products');
    Route::post('products/{product}/variants', [ProductVariantController::class, 'store'])->middleware('permission:manage-products');
    Route::post('products/{product}/images', [ProductImageController::class, 'store'])->middleware('permission:manage-products');

    // Inventory management
    Route::apiResource('', InventoryController::class)->only(['index'])->middleware('permission:view-inventory');
    Route::apiResource('adjustments', InventoryAdjustmentController::class)->middleware('permission:manage-inventory-adjustments');

    // Stock transfers
    Route::apiResource('stock-transfers', StockTransferController::class)->middleware('permission:manage-stock-transfers');
    Route::post('stock-transfers/{stockTransfer}/receive', [StockTransferController::class, 'receive'])->middleware('permission:manage-stock-transfers');

    // Stocktake
    Route::apiResource('stocktakes', StocktakeController::class)->middleware('permission:manage-stocktake');
    Route::post('stocktakes/{stocktake}/record-count', [StocktakeController::class, 'recordCount'])->middleware('permission:manage-stocktake');
    Route::post('stocktakes/{stocktake}/complete', [StocktakeController::class, 'complete'])->middleware('permission:complete-stocktake');
});