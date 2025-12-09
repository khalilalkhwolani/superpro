<?php

use Illuminate\Support\Facades\Route;
use App\Domains\Accounting\Controllers\ChartOfAccountController;
use App\Domains\Accounting\Controllers\JournalEntryController;
use App\Domains\Accounting\Controllers\ReportController;

// Accounting domain routes
Route::prefix('accounting')->middleware('auth:sanctum')->group(function () {
    // Chart of Accounts
    Route::get('chart-of-accounts/active', [ChartOfAccountController::class, 'active'])->middleware('permission:manage-chart-of-accounts');
    Route::apiResource('chart-of-accounts', ChartOfAccountController::class)->middleware('permission:manage-chart-of-accounts');

    // Journal Entries
    Route::apiResource('journal-entries', JournalEntryController::class)->middleware('permission:manage-journal-entries');

    // Reports
    Route::prefix('reports')->group(function () {
        // Financial Reports
        Route::get('financial/profit-and-loss', [ReportController::class, 'profitAndLoss'])->middleware('permission:view-financial-reports');
        Route::get('financial/balance-sheet', [ReportController::class, 'balanceSheet'])->middleware('permission:view-financial-reports');
        Route::get('financial/cash-flow', [ReportController::class, 'cashFlow'])->middleware('permission:view-financial-reports');
        Route::get('financial/trial-balance', [ReportController::class, 'trialBalance'])->middleware('permission:view-financial-reports');

        // Sales Reports
        Route::get('sales/summary', [ReportController::class, 'salesSummary'])->middleware('permission:view-sales-reports');
        Route::get('sales/by-product', [ReportController::class, 'salesByProduct'])->middleware('permission:view-sales-reports');
        Route::get('sales/by-customer', [ReportController::class, 'salesByCustomer'])->middleware('permission:view-sales-reports');
        Route::get('sales/by-user', [ReportController::class, 'salesByUser'])->middleware('permission:view-sales-reports');
        Route::get('sales/trend', [ReportController::class, 'salesTrend'])->middleware('permission:view-sales-reports');

        // Inventory Reports
        Route::get('inventory/valuation', [ReportController::class, 'inventoryValuation'])->middleware('permission:view-inventory-reports');
        Route::get('inventory/movements', [ReportController::class, 'inventoryMovements'])->middleware('permission:view-inventory-reports');
        Route::get('inventory/low-stock', [ReportController::class, 'lowStock'])->middleware('permission:view-inventory-reports');
        Route::get('inventory/out-of-stock', [ReportController::class, 'outOfStock'])->middleware('permission:view-inventory-reports');
        Route::get('inventory/turnover', [ReportController::class, 'inventoryTurnover'])->middleware('permission:view-inventory-reports');

        // Large Report Generation
        Route::post('generate-large', [ReportController::class, 'generateLargeReport'])->middleware('permission:view-financial-reports');

        // Cache Management
        Route::delete('cache', [ReportController::class, 'clearCache'])->middleware('permission:manage-reports');
    });
});