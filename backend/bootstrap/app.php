<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withSchedule(function ($schedule) {
        // Daily system backup at 2 AM
        $schedule->command('backup:system --encrypt --verify --remote')
            ->dailyAt('02:00')
            ->withoutOverlapping()
            ->runInBackground();

        // Database backup every 6 hours
        $schedule->command('backup:database --encrypt --verify')
            ->everySixHours()
            ->withoutOverlapping()
            ->runInBackground();

        // Files backup daily at 3 AM
        $schedule->command('backup:files --encrypt --compress --verify --include-storage --include-config')
            ->dailyAt('03:00')
            ->withoutOverlapping()
            ->runInBackground();

        // Cleanup old backups weekly on Sunday at 4 AM
        $schedule->command('backup:cleanup --days=30')
            ->weeklyOn(0, '04:00')
            ->withoutOverlapping()
            ->runInBackground();

        // Backup verification daily at 6 AM
        $schedule->command('backup:verify')
            ->dailyAt('06:00')
            ->withoutOverlapping()
            ->runInBackground();
    })
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'api.rate.limit' => \App\Http\Middleware\ApiRateLimit::class,
            'throttle.login' => \App\Http\Middleware\LoginThrottle::class,
            'backup.security' => \App\Http\Middleware\BackupSecurityMiddleware::class,
        ]);

        // Add performance monitoring, rate limiting, audit logging, and security headers to API routes
        $middleware->api(prepend: [
            \App\Http\Middleware\ErrorMonitoring::class,
            \App\Http\Middleware\PerformanceMonitoring::class,
            \App\Http\Middleware\ApiRateLimit::class,
            \App\Http\Middleware\AuditLogging::class,
            \App\Http\Middleware\InputSanitization::class,
            \App\Http\Middleware\SecurityHeaders::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Handle authentication exceptions
        $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Unauthenticated.',
                    'error' => 'Authentication required'
                ], 401);
            }
        });

        // Handle authorization exceptions
        $exceptions->render(function (\Illuminate\Auth\Access\AuthorizationException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'This action is unauthorized.',
                    'error' => 'Insufficient permissions'
                ], 403);
            }
        });

        // Handle validation exceptions with custom formatting
        $exceptions->render(function (\Illuminate\Validation\ValidationException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'The given data was invalid.',
                    'errors' => $e->errors(),
                    'error' => 'Validation failed'
                ], 422);
            }
        });
    
        // Handle model not found exceptions
        $exceptions->render(function (\Illuminate\Database\Eloquent\ModelNotFoundException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'The requested resource was not found.',
                    'error' => 'Resource not found'
                ], 404);
            }
        });

        // Handle database query exceptions
        $exceptions->render(function (\Illuminate\Database\QueryException $e, $request) {
            // Log the database error
            \Illuminate\Support\Facades\Log::error('Database Query Error', [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'user_id' => $request->user() ? $request->user()->id : null,
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'ip' => $request->ip(),
            ]);

            if ($request->is('api/*')) {
                // Don't expose database details in production
                if (app()->environment('production')) {
                    return response()->json([
                        'message' => 'A database error occurred.',
                        'error' => 'Internal server error'
                    ], 500);
                }

                return response()->json([
                    'message' => 'Database error occurred.',
                    'error' => $e->getMessage()
                ], 500);
            }
        });

        // Handle custom InsufficientStockException
        $exceptions->render(function (\App\Exceptions\InsufficientStockException $e, $request) {
            // Log the exception with context
            $e->log($request);

            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                    'error' => $e->toArray(),
                    'request_id' => $request->header('X-Request-ID', uniqid())
                ], 400);
            }
        });

        // Handle custom InventoryException
        $exceptions->render(function (\App\Domains\Inventory\Exceptions\InventoryException $e, $request) {
            // Log the exception with context
            $e->log($request);

            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                    'error' => $e->toArray(),
                    'request_id' => $request->header('X-Request-ID', uniqid())
                ], 400);
            }
        });

        // Handle general exceptions
        $exceptions->render(function (\Throwable $e, $request) {
            // Use the error monitoring service to log and track the error
            $errorMonitoring = app(\App\Shared\Services\ErrorMonitoringService::class);
            $errorLog = $errorMonitoring->logError($e, $request);

            if ($request->is('api/*')) {
                // In production, don't expose error details
                if (app()->environment('production')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'An internal server error occurred.',
                        'error' => 'Internal server error',
                        'request_id' => $errorLog->request_id
                    ], 500);
                }

                return response()->json([
                    'success' => false,
                    'message' => 'An error occurred.',
                    'error' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'request_id' => $errorLog->request_id
                ], 500);
            }
        });

        // Report exceptions based on environment
        $exceptions->report(function (\Throwable $e) {
            // Don't report certain exceptions
            if ($e instanceof \Illuminate\Auth\AuthenticationException) {
                return false;
            }

            if ($e instanceof \Illuminate\Auth\Access\AuthorizationException) {
                return false;
            }

            if ($e instanceof \Illuminate\Validation\ValidationException) {
                return false;
            }

            if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                return false;
            }

            // Log all other exceptions
            \Illuminate\Support\Facades\Log::error('Exception Reported', [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return true;
        });

    })->create();
