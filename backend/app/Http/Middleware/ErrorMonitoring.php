<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Shared\Services\LoggerService;

class ErrorMonitoring
{
    protected LoggerService $logger;

    public function __construct(LoggerService $logger)
    {
        $this->logger = $logger;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $startTime = microtime(true);

        // Add request ID if not present
        if (!$request->hasHeader('X-Request-ID')) {
            $request->headers->set('X-Request-ID', uniqid());
        }

        $response = $next($request);

        $endTime = microtime(true);
        $duration = ($endTime - $startTime) * 1000; // Convert to milliseconds

        // Log performance metrics for slow requests
        $this->logPerformanceMetrics($request, $response, $duration);

        // Log errors for failed requests
        if ($response->getStatusCode() >= 400) {
            $this->logRequestError($request, $response, $duration);
        }

        return $response;
    }

    /**
     * Log performance metrics for requests
     */
    protected function logPerformanceMetrics(Request $request, Response $response, float $duration): void
    {
        $slowRequestThreshold = config('app.slow_request_threshold', 1000); // 1 second

        if ($duration > $slowRequestThreshold) {
            $this->logger->logPerformance('Slow request detected', [
                'duration_ms' => round($duration, 2),
                'threshold_ms' => $slowRequestThreshold,
                'status_code' => $response->getStatusCode(),
                'memory_usage' => memory_get_peak_usage(true),
                'route' => $request->route() ? $request->route()->getName() : null,
                'controller' => $request->route() ? $request->route()->getActionName() : null,
            ], $request);
        }

        // Log general performance metrics (sample 1% of requests)
        if (rand(1, 100) === 1) {
            $this->logger->logPerformance('Request performance sample', [
                'duration_ms' => round($duration, 2),
                'status_code' => $response->getStatusCode(),
                'memory_usage' => memory_get_peak_usage(true),
                'response_size' => strlen($response->getContent()),
            ], $request);
        }
    }

    /**
     * Log errors for failed requests
     */
    protected function logRequestError(Request $request, Response $response, float $duration): void
    {
        $statusCode = $response->getStatusCode();
        $errorLevel = $this->getErrorLevel($statusCode);

        $context = [
            'status_code' => $statusCode,
            'duration_ms' => round($duration, 2),
            'response_size' => strlen($response->getContent()),
            'route' => $request->route() ? $request->route()->getName() : null,
            'controller' => $request->route() ? $request->route()->getActionName() : null,
        ];

        // Add response content for 5xx errors (truncated)
        if ($statusCode >= 500 && !app()->environment('production')) {
            $content = $response->getContent();
            $context['response_content'] = strlen($content) > 1000
                ? substr($content, 0, 1000) . '...'
                : $content;
        }

        $this->logger->logStructured($errorLevel, "HTTP {$statusCode} Error", $context, $request);
    }

    /**
     * Get appropriate log level based on HTTP status code
     */
    protected function getErrorLevel(int $statusCode): string
    {
        if ($statusCode >= 500) {
            return 'error';
        } elseif ($statusCode >= 400) {
            return 'warning';
        }

        return 'info';
    }
}
