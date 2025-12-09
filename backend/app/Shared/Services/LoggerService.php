<?php

namespace App\Shared\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class LoggerService
{
    /**
     * Log an error with structured data
     */
    public function logError(string $message, array $context = [], ?Request $request = null): void
    {
        $this->logToChannel('errors', 'error', $message, $context, $request);
    }

    /**
     * Log a security event
     */
    public function logSecurity(string $message, array $context = [], ?Request $request = null): void
    {
        $this->logToChannel('security', 'warning', $message, $context, $request);
    }

    /**
     * Log a performance metric
     */
    public function logPerformance(string $message, array $context = [], ?Request $request = null): void
    {
        $this->logToChannel('performance', 'info', $message, $context, $request);
    }

    /**
     * Log an audit event
     */
    public function logAudit(string $message, array $context = [], ?Request $request = null): void
    {
        $this->logToChannel('audit', 'info', $message, $context, $request);
    }

    /**
     * Log structured data in JSON format
     */
    public function logStructured(string $level, string $message, array $context = [], ?Request $request = null): void
    {
        $this->logToChannel('json', $level, $message, $context, $request);
    }

    /**
     * Log to a specific channel with enhanced context
     */
    private function logToChannel(string $channel, string $level, string $message, array $context = [], ?Request $request = null): void
    {
        $enhancedContext = array_merge($context, [
            'timestamp' => now()->toISOString(),
            'channel' => $channel,
        ]);

        if ($request) {
            $enhancedContext['request'] = [
                'id' => $request->header('X-Request-ID', uniqid()),
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'user_id' => $request->user() ? $request->user()->id : null,
            ];
        }

        // Sanitize sensitive data
        $enhancedContext = $this->sanitizeContext($enhancedContext);

        Log::channel($channel)->$level($message, $enhancedContext);
    }

    /**
     * Sanitize sensitive data from context
     */
    private function sanitizeContext(array $context): array
    {
        $sensitiveKeys = ['password', 'password_confirmation', 'token', 'api_key', 'secret', 'authorization'];

        array_walk_recursive($context, function (&$value, $key) use ($sensitiveKeys) {
            if (in_array(strtolower($key), $sensitiveKeys)) {
                $value = '[REDACTED]';
            }
        });

        return $context;
    }

    /**
     * Log an exception with full context
     */
    public function logException(\Throwable $exception, ?Request $request = null, array $additionalContext = []): void
    {
        $context = array_merge($additionalContext, [
            'exception' => [
                'class' => get_class($exception),
                'message' => $exception->getMessage(),
                'code' => $exception->getCode(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => app()->environment('production') ? null : $exception->getTraceAsString(),
            ],
        ]);

        $this->logError('Exception occurred: ' . $exception->getMessage(), $context, $request);
    }

    /**
     * Log a business logic error
     */
    public function logBusinessError(string $operation, string $message, array $context = [], ?Request $request = null): void
    {
        $context = array_merge($context, [
            'operation' => $operation,
            'type' => 'business_error',
        ]);

        $this->logError($message, $context, $request);
    }

    /**
     * Log a validation error
     */
    public function logValidationError(string $message, array $errors = [], ?Request $request = null): void
    {
        $context = [
            'validation_errors' => $errors,
            'type' => 'validation_error',
        ];

        $this->logError($message, $context, $request);
    }
}