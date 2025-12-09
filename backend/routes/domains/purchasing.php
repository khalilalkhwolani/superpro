<?php

use Illuminate\Support\Facades\Route;
use App\Domains\Purchasing\Controllers\SupplierController;
use App\Domains\Purchasing\Controllers\SupplierPaymentController;
use App\Domains\Purchasing\Controllers\GoodsReceiptController;
use App\Domains\Purchasing\Controllers\PurchaseOrderController;
use App\Domains\Purchasing\Controllers\PurchaseOrderItemController;
use App\Domains\Purchasing\Controllers\PurchaseReturnController;

// Purchasing domain routes
Route::prefix('purchasing')->middleware('auth:sanctum')->group(function () {

    // Purchase Orders
    Route::apiResource('purchase-orders', PurchaseOrderController::class)->only(['index', 'show'])->middleware('permission:view-purchase-orders');
    Route::apiResource('purchase-orders', PurchaseOrderController::class)->only(['store', 'update', 'destroy'])->middleware('permission:create-purchase-order');
    Route::post('purchase-orders/{purchaseOrder}/items', [PurchaseOrderItemController::class, 'store'])->middleware('permission:receive-goods');

    // Goods Receipt
    Route::apiResource('goods-receipts', GoodsReceiptController::class)->middleware('permission:receive-goods');

    // Purchase Returns
    Route::post('purchase-returns', [PurchaseReturnController::class, 'store'])->middleware('permission:receive-goods');

    // Supplier Management
    Route::apiResource('suppliers', SupplierController::class)->middleware('permission:manage-suppliers');

    // Supplier Payments
    Route::post('supplier-payments', [SupplierPaymentController::class, 'store'])->middleware('permission:make-supplier-payment');

});