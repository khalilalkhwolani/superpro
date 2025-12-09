<?php

use Illuminate\Support\Facades\Route;
use App\Domains\Finance\Controllers\CashierSessionController;
use App\Domains\Finance\Controllers\CustomerPaymentController;
use App\Domains\Finance\Controllers\PaymentVoucherController;
use App\Domains\Finance\Controllers\ReportController;

// Finance domain routes
Route::prefix('finance')->middleware('auth:sanctum')->group(function () {
    // Cashier Sessions
    Route::apiResource('cashier-sessions', CashierSessionController::class)->middleware('permission:manage-cashier');

    // Customer Payments
    Route::apiResource('customer-payments', CustomerPaymentController::class)->middleware('permission:process-customer-payment');

    // Payment Vouchers
    Route::apiResource('payment-vouchers', PaymentVoucherController::class)->middleware('permission:make-supplier-payment');

    // Reports
    Route::prefix('reports')->group(function () {
        Route::get('cash-flow', [ReportController::class, 'cashFlow'])->middleware('permission:view-financial-reports');
        Route::get('receivables', [ReportController::class, 'receivables'])->middleware('permission:view-financial-reports');
        Route::get('payables', [ReportController::class, 'payables'])->middleware('permission:view-financial-reports');
    });
});