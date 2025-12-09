<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

// API Version 1 routes
Route::prefix('v1')->group(function () {
    // Load domain routes
    require __DIR__.'/domains/accounting.php';
    require __DIR__.'/domains/finance.php';
    require __DIR__.'/domains/humanresources.php';
    require __DIR__.'/domains/inventory.php';
    require __DIR__.'/domains/purchasing.php';
    require __DIR__.'/domains/sales.php';

    // System monitoring routes
    Route::prefix('system')->group(function () {
        Route::get('queue-monitoring/dashboard', [App\Http\Controllers\Api\QueueMonitoringController::class, 'dashboard']);
        Route::get('queue-monitoring/stats', [App\Http\Controllers\Api\QueueMonitoringController::class, 'stats']);
        Route::get('queue-monitoring/queue/{queue}/stats', [App\Http\Controllers\Api\QueueMonitoringController::class, 'queueStats']);
        Route::get('queue-monitoring/failed-jobs', [App\Http\Controllers\Api\QueueMonitoringController::class, 'failedJobs']);
        Route::get('queue-monitoring/alerts', [App\Http\Controllers\Api\QueueMonitoringController::class, 'alerts']);
        Route::post('queue-monitoring/queue/{queue}/retry-failed', [App\Http\Controllers\Api\QueueMonitoringController::class, 'retryFailedJobs']);
        Route::post('queue-monitoring/cleanup-failed', [App\Http\Controllers\Api\QueueMonitoringController::class, 'cleanupFailedJobs']);

        // Performance benchmarking routes
        Route::prefix('performance')->group(function () {
            Route::get('dashboard/overview', [App\Http\Controllers\Api\PerformanceDashboardController::class, 'overview']);
            Route::get('dashboard/runs', [App\Http\Controllers\Api\PerformanceDashboardController::class, 'runs']);
            Route::get('dashboard/runs/{runId}', [App\Http\Controllers\Api\PerformanceDashboardController::class, 'runDetails']);
            Route::get('dashboard/trends', [App\Http\Controllers\Api\PerformanceDashboardController::class, 'trends']);
            Route::get('dashboard/comparisons', [App\Http\Controllers\Api\PerformanceDashboardController::class, 'comparisons']);
            Route::get('dashboard/alerts', [App\Http\Controllers\Api\PerformanceDashboardController::class, 'alerts']);
            Route::get('dashboard/targets', [App\Http\Controllers\Api\PerformanceDashboardController::class, 'targets']);
            Route::get('dashboard/scorecard', [App\Http\Controllers\Api\PerformanceDashboardController::class, 'scorecard']);
            Route::post('dashboard/alerts/{alertId}/acknowledge', [App\Http\Controllers\Api\PerformanceDashboardController::class, 'acknowledgeAlert']);
        });
    });
});
 