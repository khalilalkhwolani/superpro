<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\ProductPriceController;
use App\Http\Controllers\Api\ProductVariantController;
use App\Http\Controllers\Api\ProductImageController;
use App\Http\Controllers\Api\PurchaseOrderController;
use App\Http\Controllers\Api\PurchaseOrderItemController;
use App\Http\Controllers\Api\GoodsReceiptController;
use App\Http\Controllers\Api\PurchaseReturnController;
use App\Http\Controllers\Api\SalesReturnController;
use App\Http\Controllers\Api\SalesInvoiceController;
use App\Http\Controllers\Api\SalesInvoiceItemController;
use App\Http\Controllers\Api\InventoryController;
use App\Http\Controllers\Api\InventoryAdjustmentController;
use App\Http\Controllers\Api\StockTransferController;
use App\Http\Controllers\Api\StocktakeController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\ChartOfAccountController;
use App\Http\Controllers\Api\CustomerPaymentController;
use App\Http\Controllers\Api\SupplierPaymentController;
use App\Http\Controllers\Api\CashierSessionController;
use App\Http\Controllers\Api\JournalEntryController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Authentication routes (public)
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Protected routes
Route::middleware('auth:sanctum')->get('/user', [AuthController::class, 'user']);

Route::post('/users', [UserController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('products', ProductController::class);
    Route::apiResource('customers', CustomerController::class);
    Route::apiResource('purchase-orders', PurchaseOrderController::class)->only(['index', 'show'])
        ->middleware(['permission:view-purchase-orders']);

    Route::apiResource('purchase-orders', PurchaseOrderController::class)
        ->only(['store', 'update', 'destroy'])
        ->middleware(['permission:create-purchase-order']);
    Route::apiResource('sales-invoices', SalesInvoiceController::class)->middleware('permission:create-sales-invoice');

    // Product-related routes
    Route::post('products/{product}/prices', [ProductPriceController::class, 'store']);
    Route::post('products/{product}/variants', [ProductVariantController::class, 'store']);
    Route::post('products/{product}/images', [ProductImageController::class, 'store']);

    // Purchase order items route
    Route::post('purchase-orders/{purchaseOrder}/items', [PurchaseOrderItemController::class, 'store'])->middleware('permission:receive-goods');

    // Goods receipt and purchase return routes
    Route::post('goods-receipts', [GoodsReceiptController::class, 'store'])->middleware('permission:receive-goods');
    Route::post('purchase-returns', [PurchaseReturnController::class, 'store'])->middleware('permission:receive-goods');

    // Sales return route
    Route::post('sales-returns', [SalesReturnController::class, 'store'])->middleware('permission:process-sales-return');

    // Customer payment routes
    Route::apiResource('customer-payments', CustomerPaymentController::class)->only(['index', 'show'])->middleware('permission:record-customer-payment');
    Route::post('customer-payments', [CustomerPaymentController::class, 'store'])->middleware('permission:process-customer-payment');
    Route::get('customers/{customer}/balance', [CustomerPaymentController::class, 'getBalance'])->middleware('permission:record-customer-payment');

    // Supplier payment route
    Route::post('supplier-payments', [SupplierPaymentController::class, 'store'])->middleware('permission:make-supplier-payment');

    // Cashier session routes
    Route::post('cashier-sessions/open', [CashierSessionController::class, 'openSession'])->middleware('permission:open-cashier-session');
    Route::post('cashier-sessions/{cashSession}/close', [CashierSessionController::class, 'closeSession'])->middleware('permission:close-cashier-session');

    // Sales invoice items route
    Route::post('sales-invoices/{salesInvoice}/items', [SalesInvoiceItemController::class, 'store'])->middleware('permission:create-sales-invoice');

    // Inventory management routes
    Route::apiResource('inventory', InventoryController::class)->only(['index'])->middleware('permission:view-inventory');
    Route::apiResource('inventory-adjustments', InventoryAdjustmentController::class)->middleware('permission:manage-inventory-adjustments');
    Route::apiResource('stock-transfers', StockTransferController::class)->middleware('permission:manage-stock-transfers');
    Route::post('stock-transfers/{stockTransfer}/receive', [StockTransferController::class, 'receive'])->middleware('permission:manage-stock-transfers');

    // Stocktake routes
    Route::apiResource('stocktakes', StocktakeController::class)->middleware('permission:manage-stocktake');
    Route::post('stocktakes/{stocktake}/record-count', [StocktakeController::class, 'recordCount'])->middleware('permission:manage-stocktake');
    Route::post('stocktakes/{stocktake}/complete', [StocktakeController::class, 'complete'])->middleware('permission:complete-stocktake');

    // Supplier routes
    Route::apiResource('suppliers', SupplierController::class)->middleware('permission:manage-suppliers');

    // Chart of Accounts routes
    Route::get('chart-of-accounts/active', [ChartOfAccountController::class, 'active'])->middleware('permission:manage-chart-of-accounts');
    Route::apiResource('chart-of-accounts', ChartOfAccountController::class)->middleware('permission:manage-chart-of-accounts');

    // Journal Entries routes
    Route::apiResource('journal-entries', JournalEntryController::class)->middleware('permission:manage-journal-entries');
});
 