<?php

namespace App\Shared\Services;

use App\Models\ErrorLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Cache;
use App\Notifications\CriticalErrorAlert;
use App\Notifications\ErrorThresholdExceededAlert;

class ErrorMonitoringService
{
    protected LoggerService $logger;

    public function __construct(LoggerService $logger)
    {
        $this->logger = $logger;
    }

    /**
     * Log an error to the database and handle notifications
     */
    public function logError(
        \Throwable $exception,
        ?Request $request = null,
        array $additionalContext = [],
        string $channel = 'errors'
    ): ErrorLog {
        // Create error signature for grouping similar errors
        $errorSignature = $this->createErrorSignature($exception);

        // Check if similar error exists and update occurrence count
        $existingError = $this->findSimilarError($errorSignature);

        if ($existingError) {
            $existingError->incrementOccurrence();
            $this->checkErrorThreshold($existingError);
            return $existingError;
        }

        // Create new error log
        $errorLog = ErrorLog::create([
            'error_type' => $this->determineErrorType($exception),
            'error_code' => $exception->getCode(),
            'message' => $exception->getMessage(),
            'stack_trace' => app()->environment('production') ? null : $exception->getTraceAsString(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'class' => get_class($exception),
            'context' => $this->prepareContext($exception, $request, $additionalContext),
            'request_id' => $request ? ($request->header('X-Request-ID') ?: uniqid()) : null,
            'url' => $request ? $request->fullUrl() : null,
            'http_method' => $request ? $request->method() : null,
            'ip_address' => $request ? $request->ip() : null,
            'user_agent' => $request ? $request->userAgent() : null,
            'user_id' => $request && $request->user() ? $request->user()->id : null,
            'environment' => app()->environment(),
            'channel' => $channel,
            'first_occurred_at' => now(),
            'last_occurred_at' => now(),
        ]);

        // Log to file as well
        $this->logger->logException($exception, $request, $additionalContext);

        // Check if this is a critical error that needs immediate notification
        $this->checkCriticalError($errorLog);

        return $errorLog;
    }

    /**
     * Create a signature for grouping similar errors
     */
    protected function createErrorSignature(\Throwable $exception): string
    {
        return md5(
            get_class($exception) .
            $exception->getFile() .
            $exception->getLine() .
            substr($exception->getMessage(), 0, 100)
        );
    }

    /**
     * Find similar error by signature
     */
    protected function findSimilarError(string $signature): ?ErrorLog
    {
        // Check cache first for performance
        return Cache::remember("error_signature_{$signature}", 3600, function () use ($signature) {
            return ErrorLog::where('error_type', '!=', 'resolved')
                ->whereRaw("MD5(CONCAT(class, file, line, LEFT(message, 100))) = ?", [$signature])
                ->where('last_occurred_at', '>', now()->subHours(24))
                ->first();
        });
    }

    /**
     * Determine error type based on exception
     */
    protected function determineErrorType(\Throwable $exception): string
    {
        if ($exception instanceof \Illuminate\Auth\AuthenticationException ||
            $exception instanceof \Illuminate\Auth\Access\AuthorizationException) {
            return 'security';
        }

        if ($exception instanceof \Illuminate\Database\QueryException) {
            return 'database';
        }

        if ($exception instanceof \Illuminate\Validation\ValidationException) {
            return 'validation';
        }

        if ($exception instanceof \App\Exceptions\InsufficientStockException ||
            $exception instanceof \App\Domains\Inventory\Exceptions\InventoryException) {
            return 'business';
        }

        // Check for critical errors
        $criticalClasses = [
            \Error::class,
            \ParseError::class,
            \TypeError::class,
            \Illuminate\Foundation\Exceptions\Handler::class,
        ];

        foreach ($criticalClasses as $criticalClass) {
            if ($exception instanceof $criticalClass) {
                return 'critical';
            }
        }

        return 'error';
    }

    /**
     * Prepare context data for storage
     */
    protected function prepareContext(\Throwable $exception, ?Request $request, array $additionalContext): array
    {
        $context = $additionalContext;

        // Add request data if available (sanitized)
        if ($request && !app()->environment('production')) {
            $context['request_data'] = $this->sanitizeRequestData($request->all());
        }

        // Add server/environment info
        $context['server'] = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'environment' => app()->environment(),
        ];

        return $context;
    }

    /**
     * Sanitize sensitive request data
     */
    protected function sanitizeRequestData(array $data): array
    {
        $sensitiveKeys = ['password', 'password_confirmation', 'token', 'api_key', 'secret', 'authorization'];

        array_walk_recursive($data, function (&$value, $key) use ($sensitiveKeys) {
            if (in_array(strtolower($key), $sensitiveKeys)) {
                $value = '[REDACTED]';
            }
        });

        return $data;
    }

    /**
     * Check if error exceeds threshold and send alert
     */
    protected function checkErrorThreshold(ErrorLog $error): void
    {
        $threshold = config('app.error_threshold', 10); // errors per hour
        $timeWindow = 3600; // 1 hour in seconds

        if ($error->occurrence_count >= $threshold) {
            // Check if we already sent an alert for this error recently
            $cacheKey = "error_threshold_alert_{$error->id}";
            if (!Cache::has($cacheKey)) {
                Notification::route('mail', config('app.admin_email'))
                    ->notify(new ErrorThresholdExceededAlert($error));

                // Cache for 1 hour to prevent spam
                Cache::put($cacheKey, true, 3600);
            }
        }
    }

    /**
     * Check if this is a critical error that needs immediate attention
     */
    protected function checkCriticalError(ErrorLog $error): void
    {
        if ($error->error_type === 'critical' || $error->error_type === 'security') {
            // Send immediate alert for critical errors
            $cacheKey = "critical_error_alert_{$error->id}";
            if (!Cache::has($cacheKey)) {
                Notification::route('mail', config('app.admin_email'))
                    ->notify(new CriticalErrorAlert($error));

                // Cache for 30 minutes to prevent spam
                Cache::put($cacheKey, true, 1800);
            }
        }
    }

    /**
     * Get error statistics
     */
    public function getErrorStats(int $hours = 24): array
    {
        $startTime = now()->subHours($hours);

        return [
            'total_errors' => ErrorLog::where('created_at', '>=', $startTime)->count(),
            'unresolved_errors' => ErrorLog::unresolved()->where('created_at', '>=', $startTime)->count(),
            'critical_errors' => ErrorLog::critical()->where('created_at', '>=', $startTime)->count(),
            'by_type' => ErrorLog::where('created_at', '>=', $startTime)
                ->selectRaw('error_type, COUNT(*) as count')
                ->groupBy('error_type')
                ->pluck('count', 'error_type')
                ->toArray(),
            'top_errors' => ErrorLog::where('created_at', '>=', $startTime)
                ->orderBy('occurrence_count', 'desc')
                ->limit(10)
                ->get(['id', 'message', 'occurrence_count', 'error_type']),
        ];
    }

    /**
     * Clean up old resolved errors
     */
    public function cleanupOldErrors(int $days = 30): int
    {
        return ErrorLog::where('is_resolved', true)
            ->where('resolved_at', '<', now()->subDays($days))
            ->delete();
    }
}