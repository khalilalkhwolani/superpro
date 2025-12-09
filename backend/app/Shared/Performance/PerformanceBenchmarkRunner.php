<?php

namespace App\Shared\Performance;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;
use Illuminate\Support\Benchmark;

/**
 * Performance benchmark runner for executing and measuring performance tests
 */
class PerformanceBenchmarkRunner
{
    protected array $results = [];
    protected float $startTime;
    protected array $baselineMetrics = [];
    protected array $currentMetrics = [];

    public function __construct()
    {
        $this->startTime = microtime(true);
    }

    /**
     * Run a single benchmark test
     */
    public function runBenchmark(string $name, callable $test, array $options = []): array
    {
        $iterations = $options['iterations'] ?? 1;
        $warmupIterations = $options['warmup'] ?? 0;

        Log::info("Starting benchmark: {$name}", [
            'iterations' => $iterations,
            'warmup_iterations' => $warmupIterations,
        ]);

        // Warm-up phase
        if ($warmupIterations > 0) {
            $this->runWarmup($test, $warmupIterations);
        }

        // Execute benchmark
        $result = $this->executeBenchmark($name, $test, $iterations, $options);

        $this->results[$name] = $result;

        Log::info("Completed benchmark: {$name}", [
            'avg_time_ms' => $result['statistics']['avg_time_ms'] ?? 0,
            'total_time_ms' => $result['statistics']['total_time_ms'] ?? 0,
        ]);

        return $result;
    }

    /**
     * Run warm-up iterations
     */
    protected function runWarmup(callable $test, int $iterations): void
    {
        for ($i = 0; $i < $iterations; $i++) {
            $test();
        }

        // Small delay to ensure system stabilizes
        usleep(100000); // 100ms
    }

    /**
     * Execute the actual benchmark
     */
    protected function executeBenchmark(string $name, callable $test, int $iterations, array $options): array
    {
        $times = [];
        $memoryPeaks = [];
        $queryCounts = [];

        // Capture baseline metrics
        $this->captureBaselineMetrics();

        for ($i = 0; $i < $iterations; $i++) {
            // Reset monitoring for each iteration
            $this->resetIterationMetrics();

            $startTime = microtime(true);
            $startMemory = memory_get_peak_usage(true);

            // Enable query logging for this iteration
            DB::enableQueryLog();

            try {
                $result = $test();
                $executionTime = (microtime(true) - $startTime) * 1000; // Convert to milliseconds
                $peakMemory = memory_get_peak_usage(true) - $startMemory;
                $queries = DB::getQueryLog();

                $times[] = $executionTime;
                $memoryPeaks[] = $peakMemory;
                $queryCounts[] = count($queries);

                // Store iteration result for detailed analysis
                $iterationResult = [
                    'iteration' => $i + 1,
                    'execution_time_ms' => round($executionTime, 2),
                    'memory_usage_mb' => round($peakMemory / 1024 / 1024, 2),
                    'query_count' => count($queries),
                    'queries' => $options['capture_queries'] ?? false ? $queries : [],
                    'result' => $options['capture_results'] ?? false ? $result : null,
                ];

            } catch (\Exception $e) {
                Log::error("Benchmark iteration failed: {$name}", [
                    'iteration' => $i + 1,
                    'error' => $e->getMessage(),
                ]);

                $iterationResult = [
                    'iteration' => $i + 1,
                    'error' => $e->getMessage(),
                    'execution_time_ms' => (microtime(true) - $startTime) * 1000,
                ];
            }

            if (!isset($detailedResults)) {
                $detailedResults = [];
            }
            $detailedResults[] = $iterationResult;

            // Clean up between iterations
            $this->cleanupIteration();
        }

        // Calculate statistics
        $stats = $this->calculateStatistics($times, $memoryPeaks, $queryCounts);

        return [
            'name' => $name,
            'iterations' => $iterations,
            'timestamp' => now(),
            'statistics' => $stats,
            'detailed_results' => $detailedResults ?? [],
            'system_info' => $this->getSystemInfo(),
            'options' => $options,
        ];
    }

    /**
     * Capture baseline system metrics
     */
    protected function captureBaselineMetrics(): void
    {
        $this->baselineMetrics = [
            'memory' => memory_get_usage(true),
            'queries' => DB::getQueryLog(),
            'cache_hits' => 0, // Would need cache monitoring
            'timestamp' => microtime(true),
        ];
    }

    /**
     * Reset metrics for each iteration
     */
    protected function resetIterationMetrics(): void
    {
        DB::flushQueryLog();
        // Reset any other per-iteration metrics
    }

    /**
     * Clean up after each iteration
     */
    protected function cleanupIteration(): void
    {
        // Clear any cached data that might affect subsequent iterations
        Cache::flush();
        // Force garbage collection if available
        if (function_exists('gc_collect_cycles')) {
            gc_collect_cycles();
        }
    }

    /**
     * Calculate statistical measures from benchmark results
     */
    protected function calculateStatistics(array $times, array $memoryPeaks, array $queryCounts): array
    {
        sort($times);
        $count = count($times);
        
        // Prevent division by zero
        if ($count === 0) {
            return [
                'avg_time_ms' => 0,
                'min_time_ms' => 0,
                'max_time_ms' => 0,
                'median_time_ms' => 0,
                'p95_time_ms' => 0,
                'p99_time_ms' => 0,
                'std_dev_time_ms' => 0,
                'avg_memory_mb' => 0,
                'avg_queries' => 0,
                'total_time_ms' => 0,
                'total_memory_mb' => 0,
            ];
        }

        return [
            'avg_time_ms' => round(array_sum($times) / $count, 2),
            'min_time_ms' => round(min($times), 2),
            'max_time_ms' => round(max($times), 2),
            'median_time_ms' => round($this->calculateMedian($times), 2),
            'p95_time_ms' => round($this->calculatePercentile($times, 95), 2),
            'p99_time_ms' => round($this->calculatePercentile($times, 99), 2),
            'std_dev_time_ms' => round($this->calculateStandardDeviation($times), 2),
            'avg_memory_mb' => round(array_sum($memoryPeaks) / $count / 1024 / 1024, 2),
            'avg_queries' => round(array_sum($queryCounts) / $count, 2),
            'total_time_ms' => round(array_sum($times), 2),
            'total_memory_mb' => round(array_sum($memoryPeaks) / 1024 / 1024, 2),
        ];
    }

    /**
     * Calculate median value
     */
    protected function calculateMedian(array $values): float
    {
        $count = count($values);
        $middle = floor($count / 2);

        if ($count % 2 === 0) {
            return ($values[$middle - 1] + $values[$middle]) / 2;
        }

        return $values[$middle];
    }

    /**
     * Calculate percentile value
     */
    protected function calculatePercentile(array $values, float $percentile): float
    {
        sort($values);
        $index = ($percentile / 100) * (count($values) - 1);

        if ($index === floor($index)) {
            return $values[$index];
        }

        $lower = floor($index);
        $upper = ceil($index);
        $weight = $index - $lower;

        return $values[$lower] * (1 - $weight) + $values[$upper] * $weight;
    }

    /**
     * Calculate standard deviation
     */
    protected function calculateStandardDeviation(array $values): float
    {
        $count = count($values);
        $mean = array_sum($values) / $count;

        $sumSquaredDiffs = 0;
        foreach ($values as $value) {
            $sumSquaredDiffs += pow($value - $mean, 2);
        }

        return sqrt($sumSquaredDiffs / $count);
    }

    /**
     * Get system information for benchmark context
     */
    protected function getSystemInfo(): array
    {
        return [
            'php_version' => PHP_VERSION,
            'memory_limit' => ini_get('memory_limit'),
            'max_execution_time' => ini_get('max_execution_time'),
            'opcache_enabled' => function_exists('opcache_get_status') && opcache_get_status(),
            'server_load' => $this->getServerLoad(),
            'database_connections' => $this->getDatabaseConnectionCount(),
        ];
    }

    /**
     * Get server load average
     */
    protected function getServerLoad(): ?float
    {
        if (PHP_OS_FAMILY === 'Windows') {
            return null; // Not available on Windows
        }

        $load = sys_getloadavg();
        return $load ? $load[0] : null;
    }

    /**
     * Get database connection count
     */
    protected function getDatabaseConnectionCount(): int
    {
        try {
            $result = DB::select('SHOW PROCESSLIST');
            return count($result);
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Get all benchmark results
     */
    public function getResults(): array
    {
        return $this->results;
    }

    /**
     * Get benchmark result by name
     */
    public function getResult(string $name): ?array
    {
        return $this->results[$name] ?? null;
    }

    /**
     * Run a benchmark suite
     */
    public function runSuite(PerformanceBenchmarkSuite $suite): array
    {
        $suiteResult = $suite->runSuite();
        $results = $suiteResult['results'];
        
        // Transform results to include performance metrics expected by tests
        $transformedResults = [];
        foreach ($results as $index => $result) {
            if (isset($result['error'])) {
                $transformedResults[] = $result;
                continue;
            }
            
            // Re-run the benchmark with performance monitoring if it doesn't have performance metrics
            if (!isset($result['memory_used']) && !isset($result['execution_time']) && 
                !isset($result['queries_executed']) && !isset($result['queue_processing_time']) &&
                !isset($result['memory_growth'])) {
                
                // Get the original benchmark function
                $benchmarks = $suite->getBenchmarks();
                if (isset($benchmarks[$index])) {
                    $benchmark = $benchmarks[$index];
                    
                    // Run with performance monitoring
                    $startTime = microtime(true);
                    $startMemory = memory_get_usage();
                    
                    // Enable query logging
                    DB::enableQueryLog();
                    DB::flushQueryLog();
                    
                    try {
                        $rawResult = call_user_func($benchmark['test']);
                        
                        $endTime = microtime(true);
                        $endMemory = memory_get_usage();
                        
                        // Calculate performance metrics
                        $executionTime = $endTime - $startTime;
                        $memoryUsed = $endMemory - $startMemory;
                        $queriesExecuted = count(DB::getQueryLog());
                        
                        // Merge raw result with performance metrics
                        $transformedResult = array_merge($rawResult, [
                            'execution_time' => $executionTime,
                            'memory_used' => $memoryUsed,
                            'queries_executed' => $queriesExecuted,
                            'queue_processing_time' => $executionTime, // Same as execution time for sync tests
                            'memory_growth' => $memoryUsed,
                            'name' => $benchmark['name'],
                        ]);
                        
                    } catch (\Exception $e) {
                        $transformedResult = [
                            'error' => $e->getMessage(),
                            'name' => $benchmark['name'],
                        ];
                    } finally {
                        DB::disableQueryLog();
                    }
                } else {
                    $transformedResult = $result;
                }
            } else {
                // Already has performance metrics, just add name if missing
                $transformedResult = array_merge($result, [
                    'name' => $result['name'] ?? "Benchmark {$index}",
                ]);
            }
            
            $transformedResults[] = $transformedResult;
        }
        
        return $transformedResults;
    }

    /**
     * Export results to JSON
     */
    public function exportResults(): string
    {
        return json_encode([
            'benchmark_run' => [
                'timestamp' => now(),
                'total_execution_time_ms' => round((microtime(true) - $this->startTime) * 1000, 2),
                'results' => $this->results,
            ]
        ], JSON_PRETTY_PRINT);
    }
}