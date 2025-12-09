<?php

namespace App\Shared\Performance;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Performance monitoring service for tracking database queries and cache performance
 */
class PerformanceMonitor
{
    protected array $queryLog = [];
    protected float $startTime;
    protected array $cacheStats = [
        'hits' => 0,
        'misses' => 0,
        'sets' => 0,
    ];

    public function __construct()
    {
        $this->startTime = microtime(true);
    }

    /**
     * Start monitoring database queries
     */
    public function startQueryMonitoring(): void
    {
        DB::listen(function ($query) {
            $this->queryLog[] = [
                'sql' => $query->sql,
                'bindings' => $query->bindings,
                'time' => $query->time,
                'timestamp' => now(),
            ];
        });
    }

    /**
     * Get query performance metrics
     */
    public function getQueryMetrics(): array
    {
        $totalQueries = count($this->queryLog);
        $totalTime = array_sum(array_column($this->queryLog, 'time'));
        $slowQueries = array_filter($this->queryLog, fn($q) => $q['time'] > 100); // Queries > 100ms

        return [
            'total_queries' => $totalQueries,
            'total_time_ms' => round($totalTime, 2),
            'average_time_ms' => $totalQueries > 0 ? round($totalTime / $totalQueries, 2) : 0,
            'slow_queries_count' => count($slowQueries),
            'slow_queries' => array_slice($slowQueries, 0, 10), // Top 10 slow queries
        ];
    }

    /**
     * Get cache performance metrics
     */
    public function getCacheMetrics(): array
    {
        $total = $this->cacheStats['hits'] + $this->cacheStats['misses'];
        $hitRate = $total > 0 ? round(($this->cacheStats['hits'] / $total) * 100, 2) : 0;

        return [
            'cache_hits' => $this->cacheStats['hits'],
            'cache_misses' => $this->cacheStats['misses'],
            'cache_sets' => $this->cacheStats['sets'],
            'cache_hit_rate_percent' => $hitRate,
        ];
    }

    /**
     * Record cache hit
     */
    public function recordCacheHit(): void
    {
        $this->cacheStats['hits']++;
    }

    /**
     * Record cache miss
     */
    public function recordCacheMiss(): void
    {
        $this->cacheStats['misses']++;
    }

    /**
     * Record cache set
     */
    public function recordCacheSet(): void
    {
        $this->cacheStats['sets']++;
    }

    /**
     * Get overall performance report
     */
    public function getPerformanceReport(): array
    {
        $executionTime = round((microtime(true) - $this->startTime) * 1000, 2); // in milliseconds

        return [
            'execution_time_ms' => $executionTime,
            'memory_usage_mb' => round(memory_get_peak_usage(true) / 1024 / 1024, 2),
            'query_metrics' => $this->getQueryMetrics(),
            'cache_metrics' => $this->getCacheMetrics(),
            'timestamp' => now(),
        ];
    }

    /**
     * Log performance report if thresholds are exceeded
     */
    public function logPerformanceIssues(): void
    {
        $report = $this->getPerformanceReport();

        // Log slow requests (>500ms)
        if ($report['execution_time_ms'] > 500) {
            Log::warning('Slow request detected', [
                'execution_time_ms' => $report['execution_time_ms'],
                'query_count' => $report['query_metrics']['total_queries'],
                'slow_queries' => $report['query_metrics']['slow_queries_count'],
            ]);
        }

        // Log high query count (>20 queries per request)
        if ($report['query_metrics']['total_queries'] > 20) {
            Log::warning('High query count detected', [
                'query_count' => $report['query_metrics']['total_queries'],
                'execution_time_ms' => $report['execution_time_ms'],
            ]);
        }

        // Log low cache hit rate (<70%)
        if ($report['cache_metrics']['cache_hit_rate_percent'] < 70 && $report['cache_metrics']['cache_hits'] + $report['cache_metrics']['cache_misses'] > 10) {
            Log::info('Low cache hit rate detected', [
                'hit_rate_percent' => $report['cache_metrics']['cache_hit_rate_percent'],
                'hits' => $report['cache_metrics']['cache_hits'],
                'misses' => $report['cache_metrics']['cache_misses'],
            ]);
        }
    }

    /**
     * Reset monitoring data
     */
    public function reset(): void
    {
        $this->queryLog = [];
        $this->startTime = microtime(true);
        $this->cacheStats = [
            'hits' => 0,
            'misses' => 0,
            'sets' => 0,
        ];
    }
}