<?php

namespace App\Shared\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;
use Symfony\Component\Stopwatch\Stopwatch;

class PerformanceMonitoringService
{
    protected $stopwatch;
    protected $metrics = [];
    protected $thresholds = [
        'response_time_p95' => 1000,    // ms
        'response_time_p99' => 2000,    // ms
        'memory_usage' => 100 * 1024 * 1024, // 100MB
        'cpu_usage' => 80,              // %
        'error_rate' => 1,              // %
        'db_query_time' => 500,         // ms
        'cache_hit_rate' => 85,         // %
    ];

    public function __construct()
    {
        $this->stopwatch = new Stopwatch();
    }

    /**
     * Start monitoring a specific operation
     */
    public function startMonitoring(string $operationName): void
    {
        $this->stopwatch->start($operationName);

        $this->metrics[$operationName] = [
            'start_time' => microtime(true),
            'start_memory' => memory_get_usage(),
            'db_queries_start' => $this->getQueryCount(),
            'cache_stats_start' => $this->getCacheStats()
        ];

        Log::info("Started monitoring operation: {$operationName}");
    }

    /**
     * Stop monitoring and collect metrics
     */
    public function stopMonitoring(string $operationName): array
    {
        if (!$this->stopwatch->isStarted($operationName)) {
            Log::warning("Attempted to stop monitoring non-started operation: {$operationName}");
            return [];
        }

        $event = $this->stopwatch->stop($operationName);
        $endTime = microtime(true);
        $endMemory = memory_get_usage();

        $startMetrics = $this->metrics[$operationName] ?? [];

        $metrics = [
            'operation' => $operationName,
            'duration' => $event->getDuration(),
            'memory_used' => $endMemory - ($startMetrics['start_memory'] ?? 0),
            'memory_peak' => memory_get_peak_usage(),
            'db_queries' => $this->getQueryCount() - ($startMetrics['db_queries_start'] ?? 0),
            'cache_stats' => $this->getCacheStatsDiff($startMetrics['cache_stats_start'] ?? []),
            'timestamp' => now(),
            'php_version' => PHP_VERSION,
            'server_load' => $this->getServerLoad(),
        ];

        // Store metrics for reporting
        $this->storeMetrics($metrics);

        // Check thresholds and alert if necessary
        $this->checkThresholds($metrics);

        Log::info("Completed monitoring operation: {$operationName}", [
            'duration' => $metrics['duration'] . 'ms',
            'memory' => round($metrics['memory_used'] / 1024 / 1024, 2) . 'MB',
            'queries' => $metrics['db_queries']
        ]);

        return $metrics;
    }

    /**
     * Monitor database performance
     */
    public function monitorDatabasePerformance(): array
    {
        $this->startMonitoring('database_performance');

        $results = [];

        // Test basic queries
        $results['simple_select'] = $this->measureQuery("SELECT COUNT(*) as count FROM users");
        $results['complex_join'] = $this->measureQuery("
            SELECT si.id, si.total_amount, c.name as customer_name
            FROM sales_invoices si
            JOIN customers c ON si.customer_id = c.id
            LIMIT 100
        ");
        $results['aggregation'] = $this->measureQuery("
            SELECT DATE(created_at) as date, COUNT(*) as count, SUM(total_amount) as total
            FROM sales_invoices
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY DATE(created_at)
        ");

        // Check connection pool
        $results['connection_pool'] = $this->checkConnectionPool();

        // Check slow queries
        $results['slow_queries'] = $this->getSlowQueries();

        $metrics = $this->stopMonitoring('database_performance');
        $metrics['database_results'] = $results;

        return $metrics;
    }

    /**
     * Monitor cache performance
     */
    public function monitorCachePerformance(): array
    {
        $this->startMonitoring('cache_performance');

        $results = [];

        // Test cache operations
        $testKey = 'perf_test_' . microtime(true);

        // SET operation
        $setStart = microtime(true);
        Cache::put($testKey, str_repeat('test_data_', 100), 300); // 1KB of data
        $results['set_time'] = (microtime(true) - $setStart) * 1000;

        // GET operation
        $getStart = microtime(true);
        $data = Cache::get($testKey);
        $results['get_time'] = (microtime(true) - $getStart) * 1000;

        // HAS operation
        $hasStart = microtime(true);
        $exists = Cache::has($testKey);
        $results['has_time'] = (microtime(true) - $hasStart) * 1000;

        // DELETE operation
        $deleteStart = microtime(true);
        Cache::forget($testKey);
        $results['delete_time'] = (microtime(true) - $deleteStart) * 1000;

        // Test cache hit/miss ratio with multiple operations
        $results['hit_miss_test'] = $this->testCacheHitMissRatio();

        $metrics = $this->stopMonitoring('cache_performance');
        $metrics['cache_results'] = $results;

        return $metrics;
    }

    /**
     * Monitor API endpoints performance
     */
    public function monitorApiEndpoints(): array
    {
        $this->startMonitoring('api_endpoints');

        $endpoints = [
            '/api/dashboard/metrics',
            '/api/sales/invoices?per_page=10',
            '/api/inventory/items?per_page=10',
            '/api/customers?per_page=10',
        ];

        $results = [];
        $user = \App\Models\User::first() ?? \App\Models\User::factory()->create();

        foreach ($endpoints as $endpoint) {
            $startTime = microtime(true);

            try {
                $response = $this->actingAs($user)->getJson($endpoint);
                $duration = (microtime(true) - $startTime) * 1000;

                $results[$endpoint] = [
                    'duration' => $duration,
                    'status_code' => $response->getStatusCode(),
                    'success' => true,
                    'response_size' => strlen($response->getContent())
                ];
            } catch (\Exception $e) {
                $results[$endpoint] = [
                    'duration' => (microtime(true) - $startTime) * 1000,
                    'success' => false,
                    'error' => $e->getMessage()
                ];
            }
        }

        $metrics = $this->stopMonitoring('api_endpoints');
        $metrics['api_results'] = $results;

        return $metrics;
    }

    /**
     * Generate comprehensive performance report
     */
    public function generatePerformanceReport(string $period = '1 hour'): array
    {
        $startTime = now()->subHours($this->parsePeriod($period));

        $metrics = DB::table('performance_metrics')
            ->where('created_at', '>=', $startTime)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('operation');

        $report = [
            'period' => $period,
            'generated_at' => now(),
            'summary' => $this->generateSummary($metrics),
            'detailed_metrics' => $metrics,
            'recommendations' => $this->generateRecommendations($metrics),
            'alerts' => $this->getActiveAlerts()
        ];

        // Store report
        $this->storeReport($report);

        return $report;
    }

    /**
     * Get performance alerts
     */
    public function getPerformanceAlerts(): Collection
    {
        return DB::table('performance_alerts')
            ->where('resolved_at', null)
            ->where('created_at', '>=', now()->subHours(24))
            ->orderBy('severity', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Measure a specific database query
     */
    private function measureQuery(string $query, array $bindings = []): array
    {
        $startTime = microtime(true);
        $startQueries = $this->getQueryCount();

        try {
            $result = DB::select($query, $bindings);
            $duration = (microtime(true) - $startTime) * 1000;
            $queriesExecuted = $this->getQueryCount() - $startQueries;

            return [
                'success' => true,
                'duration' => $duration,
                'queries' => $queriesExecuted,
                'result_count' => count($result)
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'duration' => (microtime(true) - $startTime) * 1000
            ];
        }
    }

    /**
     * Test cache hit/miss ratio
     */
    private function testCacheHitMissRatio(): array
    {
        $operations = 100;
        $hits = 0;
        $misses = 0;

        for ($i = 0; $i < $operations; $i++) {
            $key = "test_key_{$i}";

            // Pre-populate every other key
            if ($i % 2 === 0) {
                Cache::put($key, "value_{$i}", 300);
            }

            if (Cache::has($key)) {
                $hits++;
                Cache::get($key); // Access to count as hit
            } else {
                $misses++;
            }
        }

        return [
            'total_operations' => $operations,
            'hits' => $hits,
            'misses' => $misses,
            'hit_rate' => $operations > 0 ? ($hits / $operations) * 100 : 0
        ];
    }

    /**
     * Check database connection pool status
     */
    private function checkConnectionPool(): array
    {
        try {
            $result = DB::select('SHOW PROCESSLIST');
            $activeConnections = collect($result)->where('Command', '!=', 'Sleep')->count();
            $idleConnections = collect($result)->where('Command', 'Sleep')->count();

            return [
                'total_connections' => count($result),
                'active_connections' => $activeConnections,
                'idle_connections' => $idleConnections,
                'pool_utilization' => count($result) > 0 ? ($activeConnections / count($result)) * 100 : 0
            ];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Get slow queries from database
     */
    private function getSlowQueries(float $minTime = 1.0): array
    {
        // This would typically query the slow query log
        // For demonstration, we'll return a mock structure
        return [
            'query_count' => 0,
            'slowest_query' => null,
            'average_query_time' => 0
        ];
    }

    /**
     * Get current query count
     */
    private function getQueryCount(): int
    {
        // This is a simplified implementation
        // In a real scenario, you'd track this via DB::listen
        return 0;
    }

    /**
     * Get cache statistics
     */
    private function getCacheStats(): array
    {
        // This would depend on your cache driver
        // For Redis, you could get hits/misses from INFO command
        return [
            'hits' => 0,
            'misses' => 0,
            'keys' => 0
        ];
    }

    /**
     * Get cache stats difference
     */
    private function getCacheStatsDiff(array $startStats): array
    {
        $currentStats = $this->getCacheStats();

        return [
            'hits' => $currentStats['hits'] - ($startStats['hits'] ?? 0),
            'misses' => $currentStats['misses'] - ($startStats['misses'] ?? 0),
            'hit_rate' => $this->calculateHitRate($currentStats, $startStats)
        ];
    }

    /**
     * Calculate cache hit rate
     */
    private function calculateHitRate(array $current, array $start): float
    {
        $totalHits = $current['hits'] - ($start['hits'] ?? 0);
        $totalMisses = $current['misses'] - ($start['misses'] ?? 0);
        $total = $totalHits + $totalMisses;

        return $total > 0 ? ($totalHits / $total) * 100 : 0;
    }

    /**
     * Get server load average
     */
    private function getServerLoad(): array
    {
        if (function_exists('sys_getloadavg')) {
            $load = sys_getloadavg();
            return [
                '1_min' => $load[0] ?? 0,
                '5_min' => $load[1] ?? 0,
                '15_min' => $load[2] ?? 0
            ];
        }

        return ['1_min' => 0, '5_min' => 0, '15_min' => 0];
    }

    /**
     * Store performance metrics
     */
    private function storeMetrics(array $metrics): void
    {
        DB::table('performance_metrics')->insert([
            'operation' => $metrics['operation'],
            'duration' => $metrics['duration'],
            'memory_used' => $metrics['memory_used'],
            'memory_peak' => $metrics['memory_peak'],
            'db_queries' => $metrics['db_queries'],
            'cache_stats' => json_encode($metrics['cache_stats']),
            'server_load' => json_encode($metrics['server_load']),
            'metadata' => json_encode(array_diff_key($metrics, array_flip([
                'operation', 'duration', 'memory_used', 'memory_peak',
                'db_queries', 'cache_stats', 'server_load'
            ]))),
            'created_at' => $metrics['timestamp'],
            'updated_at' => $metrics['timestamp']
        ]);
    }

    /**
     * Check performance thresholds and create alerts
     */
    private function checkThresholds(array $metrics): void
    {
        $alerts = [];

        // Check response time
        if (isset($metrics['duration']) && $metrics['duration'] > $this->thresholds['response_time_p95']) {
            $alerts[] = [
                'type' => 'response_time',
                'severity' => 'warning',
                'message' => "High response time: {$metrics['duration']}ms",
                'threshold' => $this->thresholds['response_time_p95']
            ];
        }

        // Check memory usage
        if (isset($metrics['memory_used']) && $metrics['memory_used'] > $this->thresholds['memory_usage']) {
            $alerts[] = [
                'type' => 'memory_usage',
                'severity' => 'critical',
                'message' => "High memory usage: " . round($metrics['memory_used'] / 1024 / 1024, 2) . "MB",
                'threshold' => round($this->thresholds['memory_usage'] / 1024 / 1024, 2) . "MB"
            ];
        }

        // Check database queries
        if (isset($metrics['db_queries']) && $metrics['db_queries'] > 50) {
            $alerts[] = [
                'type' => 'db_queries',
                'severity' => 'warning',
                'message' => "High database query count: {$metrics['db_queries']}",
                'threshold' => 50
            ];
        }

        // Store alerts
        foreach ($alerts as $alert) {
            DB::table('performance_alerts')->insert(array_merge($alert, [
                'operation' => $metrics['operation'],
                'metrics' => json_encode($metrics),
                'created_at' => now(),
                'updated_at' => now()
            ]));

            Log::warning("Performance alert: {$alert['message']}", $alert);
        }
    }

    /**
     * Generate performance summary
     */
    private function generateSummary(Collection $metrics): array
    {
        $summary = [
            'total_operations' => 0,
            'avg_response_time' => 0,
            'max_response_time' => 0,
            'total_memory_used' => 0,
            'total_db_queries' => 0,
            'operations_by_type' => []
        ];

        foreach ($metrics as $operation => $operationMetrics) {
            $summary['total_operations'] += $operationMetrics->count();
            $summary['avg_response_time'] = $operationMetrics->avg('duration');
            $summary['max_response_time'] = $operationMetrics->max('duration');
            $summary['total_memory_used'] += $operationMetrics->sum('memory_used');
            $summary['total_db_queries'] += $operationMetrics->sum('db_queries');

            $summary['operations_by_type'][$operation] = $operationMetrics->count();
        }

        return $summary;
    }

    /**
     * Generate performance recommendations
     */
    private function generateRecommendations(Collection $metrics): array
    {
        $recommendations = [];

        // Analyze response times
        $avgResponseTime = $metrics->flatten(1)->avg('duration') ?? 0;
        if ($avgResponseTime > 1000) {
            $recommendations[] = "Consider implementing caching for frequently accessed data";
            $recommendations[] = "Review database queries for optimization opportunities";
        }

        // Analyze memory usage
        $avgMemoryUsage = $metrics->flatten(1)->avg('memory_used') ?? 0;
        if ($avgMemoryUsage > 50 * 1024 * 1024) {
            $recommendations[] = "Implement memory-efficient data processing";
            $recommendations[] = "Consider using generators for large datasets";
        }

        // Analyze database queries
        $totalQueries = $metrics->flatten(1)->sum('db_queries') ?? 0;
        if ($totalQueries > 1000) {
            $recommendations[] = "Review N+1 query problems";
            $recommendations[] = "Implement database query caching";
        }

        return $recommendations;
    }

    /**
     * Get active alerts
     */
    private function getActiveAlerts(): Collection
    {
        return $this->getPerformanceAlerts();
    }

    /**
     * Store performance report
     */
    private function storeReport(array $report): void
    {
        DB::table('performance_reports')->insert([
            'period' => $report['period'],
            'summary' => json_encode($report['summary']),
            'recommendations' => json_encode($report['recommendations']),
            'alerts_count' => count($report['alerts']),
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    /**
     * Parse period string to hours
     */
    private function parsePeriod(string $period): int
    {
        $periodMap = [
            '1 hour' => 1,
            '6 hours' => 6,
            '24 hours' => 24,
            '7 days' => 168,
            '30 days' => 720
        ];

        return $periodMap[$period] ?? 1;
    }

    /**
     * Get actingAs method for API calls (helper)
     */
    private function actingAs($user)
    {
        // This is a helper method - in real usage, you'd call the test's actingAs method
        return app('router')->actingAs($user);
    }
}