<?php

use Illuminate\Support\Facades\Route;
use App\Domains\Sales\Controllers\SalesInvoiceController;
use App\Domains\Sales\Controllers\CustomerController;
use App\Domains\Sales\Controllers\SalesReturnController;
use App\Domains\Sales\Controllers\SalesOrderController;
use App\Domains\Sales\Controllers\CustomerPaymentController;

// Sales domain routes
Route::prefix('sales')->middleware('auth:sanctum')->group(function () {
    // Customers
    Route::apiResource('customers', CustomerController::class)->middleware('permission:manage-customers');

    // Sales Orders
    Route::apiResource('orders', SalesOrderController::class)->middleware('permission:create-sales-order');

    // Sales Invoices
    Route::apiResource('invoices', SalesInvoiceController::class)->middleware('permission:create-sales-invoice');

    // Sales Returns
    Route::apiResource('returns', SalesReturnController::class)->middleware('permission:process-sales-return');

    // Customer Payments
    Route::apiResource('customer-payments', CustomerPaymentController::class)->only(['index', 'show'])->middleware('permission:record-customer-payment');
    Route::post('customer-payments', [CustomerPaymentController::class, 'store'])->middleware('permission:process-customer-payment');
    Route::get('customers/{customer}/balance', [CustomerPaymentController::class, 'getBalance'])->middleware('permission:record-customer-payment');
});
