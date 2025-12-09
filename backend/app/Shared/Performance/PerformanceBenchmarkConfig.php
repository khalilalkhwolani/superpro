<?php

namespace App\Shared\Performance;

use Illuminate\Support\Facades\Config;

/**
 * Performance benchmark configuration and targets
 */
class PerformanceBenchmarkConfig
{
    protected array $config;

    public function __construct()
    {
        $this->config = $this->loadDefaultConfig();
    }

    /**
     * Load default configuration
     */
    protected function loadDefaultConfig(): array
    {
        return [
            'targets' => [
                'response_time' => [
                    'api_endpoints' => [
                        'p50_ms' => 200,   // 50th percentile
                        'p95_ms' => 500,   // 95th percentile
                        'p99_ms' => 1000,  // 99th percentile
                        'max_ms' => 2000,  // Maximum acceptable
                    ],
                    'database_queries' => [
                        'simple_select_ms' => 50,
                        'complex_join_ms' => 200,
                        'aggregate_query_ms' => 300,
                    ],
                    'cache_operations' => [
                        'get_ms' => 5,
                        'set_ms' => 10,
                        'delete_ms' => 5,
                    ],
                    'business_logic' => [
                        'invoice_calculation_ms' => 100,
                        'inventory_update_ms' => 150,
                        'report_generation_ms' => 5000, // 5 seconds for complex reports
                    ],
                ],
                'memory_usage' => [
                    'api_endpoints_mb' => 32,
                    'database_operations_mb' => 16,
                    'cache_operations_mb' => 8,
                    'business_logic_mb' => 64,
                    'report_generation_mb' => 256,
                ],
                'query_count' => [
                    'api_list_endpoints' => 5,    // Max queries per list endpoint
                    'api_detail_endpoints' => 3,  // Max queries per detail endpoint
                    'dashboard_endpoints' => 10,  // Max queries per dashboard
                    'report_endpoints' => 20,     // Max queries per report
                ],
                'throughput' => [
                    'api_endpoints_rps' => 100,   // Requests per second
                    'database_connections' => 50,  // Concurrent DB connections
                    'cache_operations_rps' => 1000,
                    'queue_processing_rps' => 50,
                ],
                'error_rates' => [
                    'api_endpoints_percent' => 0.1,   // 0.1% error rate
                    'database_operations_percent' => 1.0,
                    'queue_operations_percent' => 5.0,
                ],
            ],
            'thresholds' => [
                'warning' => [
                    'response_time_multiplier' => 1.5,  // 150% of target
                    'memory_multiplier' => 1.3,         // 130% of target
                    'query_count_multiplier' => 2.0,    // 200% of target
                    'error_rate_multiplier' => 2.0,     // 200% of target
                ],
                'critical' => [
                    'response_time_multiplier' => 2.0,  // 200% of target
                    'memory_multiplier' => 2.0,         // 200% of target
                    'query_count_multiplier' => 3.0,    // 300% of target
                    'error_rate_multiplier' => 5.0,     // 500% of target
                ],
                'degradation_alerts' => [
                    'response_time_percent' => 20,     // Alert if 20% slower than baseline
                    'memory_increase_percent' => 25,   // Alert if 25% more memory usage
                    'success_rate_drop_percent' => 5,  // Alert if success rate drops by 5%
                ],
            ],
            'benchmark_suites' => [
                'smoke_test' => [
                    'description' => 'Quick smoke test for basic functionality',
                    'iterations' => 3,
                    'warmup_iterations' => 1,
                    'benchmarks' => ['database_connection_test', 'cache_set_performance'],
                ],
                'full_suite' => [
                    'description' => 'Complete performance benchmark suite',
                    'iterations' => 10,
                    'warmup_iterations' => 3,
                    'categories' => ['database', 'cache', 'api', 'business_logic'],
                ],
                'api_performance' => [
                    'description' => 'API endpoint performance testing',
                    'iterations' => 20,
                    'warmup_iterations' => 5,
                    'categories' => ['api'],
                ],
                'database_stress' => [
                    'description' => 'Database performance under load',
                    'iterations' => 50,
                    'warmup_iterations' => 10,
                    'categories' => ['database'],
                ],
                'memory_analysis' => [
                    'description' => 'Memory usage analysis',
                    'iterations' => 15,
                    'warmup_iterations' => 3,
                    'benchmarks' => ['complex_join_query', 'sales_invoice_creation'],
                ],
            ],
            'environments' => [
                'development' => [
                    'targets_multiplier' => 2.0,  // More lenient in development
                    'iterations_multiplier' => 0.5, // Fewer iterations in development
                ],
                'staging' => [
                    'targets_multiplier' => 1.2,  // Slightly more lenient than production
                    'iterations_multiplier' => 0.8,
                ],
                'production' => [
                    'targets_multiplier' => 1.0,  // Strict production targets
                    'iterations_multiplier' => 1.0,
                ],
            ],
            'schedules' => [
                'hourly' => [
                    'suite' => 'smoke_test',
                    'enabled' => true,
                    'cron' => '0 * * * *', // Every hour
                ],
                'daily' => [
                    'suite' => 'full_suite',
                    'enabled' => true,
                    'cron' => '0 2 * * *', // Daily at 2 AM
                ],
                'weekly' => [
                    'suite' => 'database_stress',
                    'enabled' => true,
                    'cron' => '0 3 * * 1', // Weekly on Monday at 3 AM
                ],
            ],
            'alerting' => [
                'channels' => ['log', 'email', 'slack'],
                'recipients' => [
                    'critical' => ['admin@example.com', 'devops@example.com'],
                    'warning' => ['developers@example.com'],
                ],
                'cooldown_minutes' => [
                    'critical' => 30,
                    'warning' => 60,
                    'info' => 120,
                ],
            ],
            'reporting' => [
                'formats' => ['json', 'html', 'markdown', 'pdf'],
                'retention_days' => 90,
                'comparison_periods' => [1, 7, 30], // Days to compare against
                'dashboard_metrics' => [
                    'response_time_trend',
                    'memory_usage_trend',
                    'error_rate_trend',
                    'throughput_trend',
                ],
            ],
        ];
    }

    /**
     * Get target value for specific metric and category
     */
    public function getTarget(string $metric, string $category, ?string $subcategory = null): mixed
    {
        $env = app()->environment();
        $envMultiplier = $this->config['environments'][$env]['targets_multiplier'] ?? 1.0;

        $target = $this->config['targets'][$metric][$category] ?? null;

        if ($subcategory && is_array($target)) {
            $target = $target[$subcategory] ?? null;
        }

        return $target ? $target * $envMultiplier : null;
    }

    /**
     * Get threshold configuration
     */
    public function getThreshold(string $level, string $type): mixed
    {
        return $this->config['thresholds'][$level][$type] ?? null;
    }

    /**
     * Get benchmark suite configuration
     */
    public function getSuiteConfig(string $suiteName): ?array
    {
        $suite = $this->config['benchmark_suites'][$suiteName] ?? null;
        if (!$suite) return null;

        $env = app()->environment();
        $iterationsMultiplier = $this->config['environments'][$env]['iterations_multiplier'] ?? 1.0;

        return [
            'name' => $suiteName,
            'description' => $suite['description'],
            'iterations' => (int)($suite['iterations'] * $iterationsMultiplier),
            'warmup_iterations' => (int)($suite['warmup_iterations'] * $iterationsMultiplier),
            'benchmarks' => $suite['benchmarks'] ?? [],
            'categories' => $suite['categories'] ?? [],
        ];
    }

    /**
     * Check if a value meets performance targets
     */
    public function checkTarget(string $metric, string $category, float $value, ?string $subcategory = null): array
    {
        $target = $this->getTarget($metric, $category, $subcategory);

        if ($target === null) {
            return [
                'status' => 'unknown',
                'target' => null,
                'value' => $value,
                'message' => "No target defined for {$metric}.{$category}" . ($subcategory ? ".{$subcategory}" : ''),
            ];
        }

        $warningThreshold = $target * $this->getThreshold('warning', $metric . '_multiplier');
        $criticalThreshold = $target * $this->getThreshold('critical', $metric . '_multiplier');

        $status = 'good';
        $message = "Within target ({$value} <= {$target})";

        if ($value > $criticalThreshold) {
            $status = 'critical';
            $message = "Exceeds critical threshold ({$value} > {$criticalThreshold})";
        } elseif ($value > $warningThreshold) {
            $status = 'warning';
            $message = "Exceeds warning threshold ({$value} > {$warningThreshold})";
        }

        return [
            'status' => $status,
            'target' => $target,
            'warning_threshold' => $warningThreshold,
            'critical_threshold' => $criticalThreshold,
            'value' => $value,
            'message' => $message,
        ];
    }

    /**
     * Check performance degradation against baseline
     */
    public function checkDegradation(string $metric, float $currentValue, float $baselineValue): array
    {
        $degradationThreshold = $this->getThreshold('degradation_alerts', $metric . '_percent');

        if ($degradationThreshold === null) {
            return [
                'status' => 'unknown',
                'message' => "No degradation threshold defined for {$metric}",
            ];
        }

        $changePercent = $baselineValue > 0 ? (($currentValue - $baselineValue) / $baselineValue) * 100 : 0;

        $status = 'good';
        $message = "Performance stable";

        if (abs($changePercent) > $degradationThreshold) {
            $status = $changePercent > 0 ? 'degraded' : 'improved';
            $direction = $changePercent > 0 ? 'increased' : 'decreased';
            $message = "Performance {$status}: {$metric} {$direction} by " . abs(round($changePercent, 2)) . '%';
        }

        return [
            'status' => $status,
            'change_percent' => round($changePercent, 2),
            'threshold_percent' => $degradationThreshold,
            'current_value' => $currentValue,
            'baseline_value' => $baselineValue,
            'message' => $message,
        ];
    }

    /**
     * Get schedule configuration
     */
    public function getSchedule(string $scheduleName): ?array
    {
        return $this->config['schedules'][$scheduleName] ?? null;
    }

    /**
     * Get alerting configuration
     */
    public function getAlertingConfig(): array
    {
        return $this->config['alerting'];
    }

    /**
     * Get reporting configuration
     */
    public function getReportingConfig(): array
    {
        return $this->config['reporting'];
    }

    /**
     * Validate benchmark result against targets
     */
    public function validateBenchmarkResult(string $benchmarkName, array $result): array
    {
        $validation = [
            'benchmark' => $benchmarkName,
            'overall_status' => 'good',
            'checks' => [],
            'recommendations' => [],
        ];

        if (!isset($result['statistics'])) {
            $validation['overall_status'] = 'error';
            $validation['checks'][] = [
                'type' => 'missing_statistics',
                'status' => 'error',
                'message' => 'Benchmark result missing statistics',
            ];
            return $validation;
        }

        $stats = $result['statistics'];

        // Check response time
        if (isset($stats['avg_time_ms'])) {
            $category = $result['category'] ?? 'general';
            $check = $this->checkTarget('response_time', $category, $stats['avg_time_ms']);
            $validation['checks'][] = array_merge($check, ['metric' => 'response_time']);

            if (in_array($check['status'], ['warning', 'critical'])) {
                $validation['overall_status'] = $check['status'];
                $validation['recommendations'][] = $this->getRecommendationForMetric('response_time', $check['status'], $category);
            }
        }

        // Check memory usage
        if (isset($stats['avg_memory_mb'])) {
            $category = $result['category'] ?? 'general';
            $check = $this->checkTarget('memory_usage', $category, $stats['avg_memory_mb']);
            $validation['checks'][] = array_merge($check, ['metric' => 'memory_usage']);

            if (in_array($check['status'], ['warning', 'critical'])) {
                $validation['overall_status'] = $check['status'];
                $validation['recommendations'][] = $this->getRecommendationForMetric('memory_usage', $check['status'], $category);
            }
        }

        // Check query count
        if (isset($stats['avg_queries'])) {
            $category = $result['category'] ?? 'api_endpoints';
            $check = $this->checkTarget('query_count', $category, $stats['avg_queries']);
            $validation['checks'][] = array_merge($check, ['metric' => 'query_count']);

            if (in_array($check['status'], ['warning', 'critical'])) {
                $validation['overall_status'] = $check['status'];
                $validation['recommendations'][] = $this->getRecommendationForMetric('query_count', $check['status'], $category);
            }
        }

        return $validation;
    }

    /**
     * Get recommendation for metric violation
     */
    protected function getRecommendationForMetric(string $metric, string $severity, string $category): string
    {
        $recommendations = [
            'response_time' => [
                'warning' => "Consider optimizing {$category} operations to improve response time",
                'critical' => "URGENT: {$category} response time is critically slow - immediate optimization required",
            ],
            'memory_usage' => [
                'warning' => "Review memory usage in {$category} operations",
                'critical' => "CRITICAL: {$category} memory usage is too high - risk of out-of-memory errors",
            ],
            'query_count' => [
                'warning' => "Optimize database queries for {$category} endpoints",
                'critical' => "CRITICAL: Too many database queries in {$category} - potential N+1 query issue",
            ],
        ];

        return $recommendations[$metric][$severity] ?? "Review {$metric} performance in {$category}";
    }

    /**
     * Load custom configuration from file
     */
    public function loadFromFile(string $path): void
    {
        if (file_exists($path)) {
            $customConfig = include $path;
            $this->config = array_merge_recursive($this->config, $customConfig);
        }
    }

    /**
     * Export current configuration
     */
    public function exportConfig(): array
    {
        return $this->config;
    }

    /**
     * Get all available benchmark suites
     */
    public function getAvailableSuites(): array
    {
        return array_keys($this->config['benchmark_suites']);
    }

    /**
     * Get all available schedules
     */
    public function getAvailableSchedules(): array
    {
        return array_keys($this->config['schedules']);
    }

    /**
     * Create performance scorecard
     */
    public function createScorecard(array $results): array
    {
        $scorecard = [
            'timestamp' => now(),
            'environment' => app()->environment(),
            'overall_score' => 100,
            'categories' => [],
            'grades' => [],
        ];

        $totalBenchmarks = count($results);
        $passingBenchmarks = 0;

        foreach ($results as $name => $result) {
            $validation = $this->validateBenchmarkResult($name, $result);

            $category = $result['category'] ?? 'general';
            if (!isset($scorecard['categories'][$category])) {
                $scorecard['categories'][$category] = [
                    'total' => 0,
                    'passing' => 0,
                    'score' => 100,
                ];
            }

            $scorecard['categories'][$category]['total']++;

            if ($validation['overall_status'] === 'good') {
                $scorecard['categories'][$category]['passing']++;
                $passingBenchmarks++;
            } else {
                // Deduct points based on severity
                $deduction = $validation['overall_status'] === 'critical' ? 10 : 5;
                $scorecard['categories'][$category]['score'] -= $deduction;
            }
        }

        // Calculate overall score
        if ($totalBenchmarks > 0) {
            $scorecard['overall_score'] = round(($passingBenchmarks / $totalBenchmarks) * 100, 1);
        }

        // Assign grades
        $scorecard['grades'] = $this->calculateGrades($scorecard['overall_score']);

        return $scorecard;
    }

    /**
     * Calculate performance grades
     */
    protected function calculateGrades(float $score): array
    {
        $grades = [
            'overall' => $this->scoreToGrade($score),
        ];

        // Add category grades
        // Implementation would depend on category scores

        return $grades;
    }

    /**
     * Convert score to letter grade
     */
    protected function scoreToGrade(float $score): string
    {
        if ($score >= 95) return 'A+';
        if ($score >= 90) return 'A';
        if ($score >= 85) return 'A-';
        if ($score >= 80) return 'B+';
        if ($score >= 75) return 'B';
        if ($score >= 70) return 'B-';
        if ($score >= 65) return 'C+';
        if ($score >= 60) return 'C';
        if ($score >= 55) return 'C-';
        if ($score >= 50) return 'D';
        return 'F';
    }
}