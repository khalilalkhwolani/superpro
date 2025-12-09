<?php

namespace App\Shared\Performance;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

/**
 * Performance benchmark report generator for comparative analysis
 */
class PerformanceBenchmarkReport
{
    protected array $currentResults;
    protected ?array $baselineResults = null;
    protected array $historicalData = [];
    protected array $config;

    public function __construct(array $config = [])
    {
        $this->config = array_merge([
            'comparison_period_days' => 30,
            'performance_thresholds' => [
                'response_time_degradation_percent' => 10,
                'memory_usage_increase_percent' => 15,
                'error_rate_threshold_percent' => 5,
            ],
            'report_format' => 'detailed',
        ], $config);
    }

    /**
     * Generate comprehensive benchmark report
     */
    public function generateReport(array $currentResults, ?array $baselineResults = null): array
    {
        $this->currentResults = $currentResults;
        $this->baselineResults = $baselineResults;

        $report = [
            'metadata' => $this->generateMetadata(),
            'summary' => $this->generateSummary(),
            'performance_analysis' => $this->generatePerformanceAnalysis(),
            'comparative_analysis' => $this->generateComparativeAnalysis(),
            'recommendations' => $this->generateRecommendations(),
            'trends' => $this->generateTrendsAnalysis(),
            'alerts' => $this->generateAlerts(),
            'generated_at' => now(),
        ];

        Log::info('Generated performance benchmark report', [
            'suite_name' => $currentResults['suite_info']['name'] ?? 'Unknown',
            'benchmarks_count' => count($currentResults['results'] ?? []),
            'has_baseline' => !is_null($baselineResults),
        ]);

        return $report;
    }

    /**
     * Generate report metadata
     */
    protected function generateMetadata(): array
    {
        return [
            'report_version' => '1.0.0',
            'generated_at' => now(),
            'environment' => app()->environment(),
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'database_connection' => config('database.default'),
            'cache_driver' => config('cache.default'),
            'queue_driver' => config('queue.default.driver'),
            'suite_info' => $this->currentResults['suite_info'] ?? [],
        ];
    }

    /**
     * Generate summary statistics
     */
    protected function generateSummary(): array
    {
        $results = collect($this->currentResults['results'] ?? []);

        $successful = $results->filter(fn($r) => !isset($r['error']));
        $failed = $results->filter(fn($r) => isset($r['error']));

        return [
            'total_benchmarks' => $results->count(),
            'successful_benchmarks' => $successful->count(),
            'failed_benchmarks' => $failed->count(),
            'success_rate_percent' => $results->count() > 0 ?
                round(($successful->count() / $results->count()) * 100, 2) : 0,
            'total_execution_time_ms' => $this->currentResults['execution_time_ms'] ?? 0,
            'average_response_time_ms' => $successful->avg('statistics.avg_time_ms') ?? 0,
            'p95_response_time_ms' => $successful->avg('statistics.p95_time_ms') ?? 0,
            'categories' => $this->summarizeByCategory($successful),
        ];
    }

    /**
     * Summarize results by category
     */
    protected function summarizeByCategory(Collection $results): array
    {
        return $results->groupBy('category')->map(function ($categoryResults, $category) {
            return [
                'count' => $categoryResults->count(),
                'avg_time_ms' => round($categoryResults->avg('statistics.avg_time_ms'), 2),
                'total_time_ms' => round($categoryResults->sum('statistics.total_time_ms'), 2),
                'p95_time_ms' => round($categoryResults->avg('statistics.p95_time_ms'), 2),
                'success_rate_percent' => 100, // All in this collection are successful
            ];
        })->toArray();
    }

    /**
     * Generate detailed performance analysis
     */
    protected function generatePerformanceAnalysis(): array
    {
        $results = collect($this->currentResults['results'] ?? []);

        return [
            'response_time_analysis' => $this->analyzeResponseTimes($results),
            'memory_usage_analysis' => $this->analyzeMemoryUsage($results),
            'query_performance_analysis' => $this->analyzeQueryPerformance($results),
            'error_analysis' => $this->analyzeErrors($results),
            'bottlenecks' => $this->identifyBottlenecks($results),
        ];
    }

    /**
     * Analyze response times across benchmarks
     */
    protected function analyzeResponseTimes(Collection $results): array
    {
        $successful = $results->filter(fn($r) => isset($r['statistics']));

        if ($successful->isEmpty()) {
            return ['message' => 'No successful benchmarks to analyze'];
        }

        $responseTimes = $successful->pluck('statistics.avg_time_ms')->sort()->values();

        return [
            'fastest_benchmark' => $successful->where('statistics.avg_time_ms', $responseTimes->min())->first()['name'] ?? null,
            'slowest_benchmark' => $successful->where('statistics.avg_time_ms', $responseTimes->max())->first()['name'] ?? null,
            'average_response_time_ms' => round($responseTimes->avg(), 2),
            'median_response_time_ms' => round($this->calculateMedian($responseTimes->toArray()), 2),
            'p95_response_time_ms' => round($this->calculatePercentile($responseTimes->toArray(), 95), 2),
            'distribution' => $this->createTimeDistribution($responseTimes),
        ];
    }

    /**
     * Analyze memory usage patterns
     */
    protected function analyzeMemoryUsage(Collection $results): array
    {
        $withMemory = $results->filter(fn($r) => isset($r['statistics']['avg_memory_mb']));

        if ($withMemory->isEmpty()) {
            return ['message' => 'No memory usage data available'];
        }

        $memoryUsage = $withMemory->pluck('statistics.avg_memory_mb')->sort()->values();

        return [
            'average_memory_mb' => round($memoryUsage->avg(), 2),
            'peak_memory_mb' => round($memoryUsage->max(), 2),
            'total_memory_mb' => round($withMemory->sum('statistics.avg_memory_mb'), 2),
            'memory_efficiency_score' => $this->calculateMemoryEfficiencyScore($withMemory),
        ];
    }

    /**
     * Analyze database query performance
     */
    protected function analyzeQueryPerformance(Collection $results): array
    {
        $withQueries = $results->filter(fn($r) => isset($r['statistics']['avg_queries']));

        if ($withQueries->isEmpty()) {
            return ['message' => 'No query performance data available'];
        }

        return [
            'average_queries_per_benchmark' => round($withQueries->avg('statistics.avg_queries'), 2),
            'total_queries' => $withQueries->sum('statistics.avg_queries'),
            'query_efficiency_score' => $this->calculateQueryEfficiencyScore($withQueries),
            'n_plus_one_candidates' => $this->identifyNPlusOneQueries($withQueries),
        ];
    }

    /**
     * Analyze errors and failures
     */
    protected function analyzeErrors(Collection $results): array
    {
        $errors = $results->filter(fn($r) => isset($r['error']));

        return [
            'total_errors' => $errors->count(),
            'error_rate_percent' => $results->count() > 0 ?
                round(($errors->count() / $results->count()) * 100, 2) : 0,
            'error_types' => $errors->groupBy('error')->map->count()->toArray(),
            'most_common_error' => $errors->groupBy('error')->map->count()->sortDesc()->keys()->first(),
        ];
    }

    /**
     * Generate comparative analysis with baseline
     */
    protected function generateComparativeAnalysis(): array
    {
        if (!$this->baselineResults) {
            return ['message' => 'No baseline results available for comparison'];
        }

        $currentResults = collect($this->currentResults['results'] ?? []);
        $baselineResults = collect($this->baselineResults['results'] ?? []);

        $comparisons = [];

        foreach ($currentResults as $name => $current) {
            $baseline = $baselineResults->firstWhere('name', $name);

            if ($baseline && isset($current['statistics']) && isset($baseline['statistics'])) {
                $comparisons[$name] = $this->compareBenchmarkResults($current, $baseline);
            }
        }

        return [
            'baseline_info' => [
                'timestamp' => $this->baselineResults['timestamp'] ?? null,
                'suite_version' => $this->baselineResults['suite_info']['version'] ?? null,
            ],
            'comparisons' => $comparisons,
            'overall_change' => $this->calculateOverallChange($comparisons),
            'performance_trend' => $this->determinePerformanceTrend($comparisons),
        ];
    }

    /**
     * Compare individual benchmark results
     */
    protected function compareBenchmarkResults(array $current, array $baseline): array
    {
        $currentStats = $current['statistics'];
        $baselineStats = $baseline['statistics'];

        return [
            'response_time_change_percent' => $this->calculatePercentageChange(
                $baselineStats['avg_time_ms'],
                $currentStats['avg_time_ms']
            ),
            'memory_change_percent' => $this->calculatePercentageChange(
                $baselineStats['avg_memory_mb'] ?? 0,
                $currentStats['avg_memory_mb'] ?? 0
            ),
            'query_count_change_percent' => $this->calculatePercentageChange(
                $baselineStats['avg_queries'] ?? 0,
                $currentStats['avg_queries'] ?? 0
            ),
            'performance_improved' => ($currentStats['avg_time_ms'] < $baselineStats['avg_time_ms']),
            'current_stats' => $currentStats,
            'baseline_stats' => $baselineStats,
        ];
    }

    /**
     * Calculate overall performance change
     */
    protected function calculateOverallChange(array $comparisons): array
    {
        if (empty($comparisons)) {
            return ['message' => 'No comparisons available'];
        }

        $responseTimeChanges = array_column($comparisons, 'response_time_change_percent');
        $memoryChanges = array_column($comparisons, 'memory_change_percent');

        return [
            'average_response_time_change_percent' => round(array_sum($responseTimeChanges) / count($responseTimeChanges), 2),
            'average_memory_change_percent' => round(array_sum($memoryChanges) / count($memoryChanges), 2),
            'benchmarks_improved' => count(array_filter($comparisons, fn($c) => $c['performance_improved'])),
            'benchmarks_degraded' => count(array_filter($comparisons, fn($c) => !$c['performance_improved'])),
        ];
    }

    /**
     * Determine overall performance trend
     */
    protected function determinePerformanceTrend(array $comparisons): string
    {
        $improved = count(array_filter($comparisons, fn($c) => $c['performance_improved']));
        $total = count($comparisons);

        $improvementRate = $total > 0 ? ($improved / $total) * 100 : 0;

        if ($improvementRate >= 70) return 'improving';
        if ($improvementRate >= 40) return 'stable';
        return 'degrading';
    }

    /**
     * Generate performance recommendations
     */
    protected function generateRecommendations(): array
    {
        $recommendations = [];

        // Analyze current results for recommendations
        $results = collect($this->currentResults['results'] ?? []);
        $slowBenchmarks = $results->filter(function ($result) {
            return isset($result['statistics']['avg_time_ms']) &&
                   $result['statistics']['avg_time_ms'] > 1000; // 1 second threshold
        });

        if ($slowBenchmarks->isNotEmpty()) {
            $recommendations[] = [
                'type' => 'optimization',
                'priority' => 'high',
                'title' => 'Optimize slow benchmarks',
                'description' => "Found {$slowBenchmarks->count()} benchmarks with response time > 1s",
                'affected_benchmarks' => $slowBenchmarks->pluck('name')->toArray(),
            ];
        }

        // Memory usage recommendations
        $highMemoryBenchmarks = $results->filter(function ($result) {
            return isset($result['statistics']['avg_memory_mb']) &&
                   $result['statistics']['avg_memory_mb'] > 50; // 50MB threshold
        });

        if ($highMemoryBenchmarks->isNotEmpty()) {
            $recommendations[] = [
                'type' => 'memory_optimization',
                'priority' => 'medium',
                'title' => 'Review memory usage',
                'description' => "Found {$highMemoryBenchmarks->count()} benchmarks with high memory usage",
                'affected_benchmarks' => $highMemoryBenchmarks->pluck('name')->toArray(),
            ];
        }

        return $recommendations;
    }

    /**
     * Generate trends analysis
     */
    protected function generateTrendsAnalysis(): array
    {
        // This would typically load historical data from database
        // For now, return placeholder
        return [
            'available_historical_data' => false,
            'message' => 'Historical trend analysis requires database integration',
            'recommended_implementation' => 'Implement PerformanceBenchmarkResult model for data persistence',
        ];
    }

    /**
     * Generate performance alerts
     */
    protected function generateAlerts(): array
    {
        $alerts = [];

        // Check against performance thresholds
        $summary = $this->generateSummary();

        if ($summary['success_rate_percent'] < 95) {
            $alerts[] = [
                'level' => 'critical',
                'type' => 'success_rate',
                'message' => "Low success rate: {$summary['success_rate_percent']}%",
                'threshold' => 95,
                'current_value' => $summary['success_rate_percent'],
            ];
        }

        if ($summary['p95_response_time_ms'] > 2000) {
            $alerts[] = [
                'level' => 'warning',
                'type' => 'response_time',
                'message' => "High P95 response time: {$summary['p95_response_time_ms']}ms",
                'threshold' => 2000,
                'current_value' => $summary['p95_response_time_ms'],
            ];
        }

        return $alerts;
    }

    /**
     * Identify performance bottlenecks
     */
    protected function identifyBottlenecks(Collection $results): array
    {
        $bottlenecks = [];

        // Find slowest benchmarks
        $slowest = $results->filter(fn($r) => isset($r['statistics']))
            ->sortByDesc('statistics.avg_time_ms')
            ->take(3);

        foreach ($slowest as $result) {
            $bottlenecks[] = [
                'type' => 'slow_response',
                'benchmark' => $result['name'],
                'response_time_ms' => $result['statistics']['avg_time_ms'],
                'severity' => $result['statistics']['avg_time_ms'] > 5000 ? 'critical' : 'high',
            ];
        }

        return $bottlenecks;
    }

    /**
     * Calculate percentage change between two values
     */
    protected function calculatePercentageChange(float $old, float $new): float
    {
        if ($old == 0) return $new > 0 ? 100 : 0;
        return round((($new - $old) / $old) * 100, 2);
    }

    /**
     * Calculate median value
     */
    protected function calculateMedian(array $values): float
    {
        sort($values);
        $count = count($values);
        $middle = floor($count / 2);

        if ($count % 2 === 0) {
            return ($values[$middle - 1] + $values[$middle]) / 2;
        }

        return $values[$middle];
    }

    /**
     * Calculate percentile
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
     * Create time distribution buckets
     */
    protected function createTimeDistribution(Collection $responseTimes): array
    {
        $buckets = [
            '0-100ms' => 0,
            '100-500ms' => 0,
            '500-1000ms' => 0,
            '1000-2000ms' => 0,
            '2000ms+' => 0,
        ];

        foreach ($responseTimes as $time) {
            if ($time < 100) $buckets['0-100ms']++;
            elseif ($time < 500) $buckets['100-500ms']++;
            elseif ($time < 1000) $buckets['500-1000ms']++;
            elseif ($time < 2000) $buckets['1000-2000ms']++;
            else $buckets['2000ms+']++;
        }

        return $buckets;
    }

    /**
     * Calculate memory efficiency score
     */
    protected function calculateMemoryEfficiencyScore(Collection $results): float
    {
        // Simple scoring based on memory per response time
        $scores = $results->map(function ($result) {
            $time = $result['statistics']['avg_time_ms'];
            $memory = $result['statistics']['avg_memory_mb'] ?? 1;

            // Lower memory per ms is better
            return max(0, 100 - ($memory / $time) * 1000);
        });

        return round($scores->avg(), 2);
    }

    /**
     * Calculate query efficiency score
     */
    protected function calculateQueryEfficiencyScore(Collection $results): float
    {
        // Score based on queries per response time
        $scores = $results->map(function ($result) {
            $time = $result['statistics']['avg_time_ms'];
            $queries = $result['statistics']['avg_queries'] ?? 0;

            // Lower queries per second is better
            $queriesPerSecond = $queries / ($time / 1000);
            return max(0, 100 - $queriesPerSecond * 10);
        });

        return round($scores->avg(), 2);
    }

    /**
     * Identify potential N+1 query issues
     */
    protected function identifyNPlusOneQueries(Collection $results): array
    {
        return $results->filter(function ($result) {
            $queries = $result['statistics']['avg_queries'] ?? 0;
            return $queries > 10; // Arbitrary threshold
        })->map(function ($result) {
            return [
                'benchmark' => $result['name'],
                'query_count' => $result['statistics']['avg_queries'],
                'response_time_ms' => $result['statistics']['avg_time_ms'],
            ];
        })->values()->toArray();
    }

    /**
     * Export report in various formats
     */
    public function exportReport(array $report, string $format = 'json'): string
    {
        switch ($format) {
            case 'json':
                return json_encode($report, JSON_PRETTY_PRINT);
            case 'html':
                return $this->exportAsHtml($report);
            case 'markdown':
                return $this->exportAsMarkdown($report);
            default:
                throw new \InvalidArgumentException("Unsupported export format: {$format}");
        }
    }

    /**
     * Export as HTML (simplified)
     */
    protected function exportAsHtml(array $report): string
    {
        $html = "<html><head><title>Performance Benchmark Report</title></head><body>";
        $html .= "<h1>Performance Benchmark Report</h1>";
        $html .= "<p>Generated: {$report['generated_at']}</p>";

        if (isset($report['summary'])) {
            $html .= "<h2>Summary</h2>";
            $html .= "<ul>";
            $html .= "<li>Total Benchmarks: {$report['summary']['total_benchmarks']}</li>";
            $html .= "<li>Success Rate: {$report['summary']['success_rate_percent']}%</li>";
            $html .= "<li>Average Response Time: {$report['summary']['average_response_time_ms']}ms</li>";
            $html .= "</ul>";
        }

        $html .= "</body></html>";
        return $html;
    }

    /**
     * Export as Markdown (simplified)
     */
    protected function exportAsMarkdown(array $report): string
    {
        $md = "# Performance Benchmark Report\n\n";
        $md .= "Generated: {$report['generated_at']}\n\n";

        if (isset($report['summary'])) {
            $md .= "## Summary\n\n";
            $md .= "- Total Benchmarks: {$report['summary']['total_benchmarks']}\n";
            $md .= "- Success Rate: {$report['summary']['success_rate_percent']}%\n";
            $md .= "- Average Response Time: {$report['summary']['average_response_time_ms']}ms\n\n";
        }

        return $md;
    }
}