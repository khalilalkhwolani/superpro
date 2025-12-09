<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response as LaravelResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Shared\Performance\PerformanceMonitor;

class PerformanceMonitoring
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip monitoring for non-API routes or health checks
        if (!$request->is('api/*') || $request->is('api/health')) {
            return $next($request);
        }

        $monitor = new PerformanceMonitor();
        $monitor->startQueryMonitoring();

        $response = $next($request);

        // Log performance metrics
        $monitor->logPerformanceIssues();

        // Add performance headers to response for debugging
        if ($response instanceof LaravelResponse && config('app.debug')) {
            $report = $monitor->getPerformanceReport();
            $response->headers->set('X-Query-Count', $report['query_metrics']['total_queries']);
            $response->headers->set('X-Execution-Time', $report['execution_time_ms'] . 'ms');
            $response->headers->set('X-Cache-Hit-Rate', $report['cache_metrics']['cache_hit_rate_percent'] . '%');
        }

        return $response;
    }
}
