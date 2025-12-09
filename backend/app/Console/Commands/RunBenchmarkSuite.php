<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Shared\Performance\PerformanceBenchmarkSuite;
use App\Shared\Performance\PerformanceBenchmarkReport;
use App\Shared\Performance\PerformanceBenchmarkConfig;
use App\Models\PerformanceBenchmarkRun;
use App\Models\PerformanceBenchmarkResult;
use App\Models\PerformanceBenchmarkComparison;
use App\Models\PerformanceBenchmarkAlert;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class RunBenchmarkSuite extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'benchmark:run
                          {suite? : Suite name to run (full, database, cache, api, business_logic, smoke_test)}
                          {--iterations= : Override default iterations}
                          {--warmup= : Override warmup iterations}
                          {--categories= : Comma-separated list of categories to run}
                          {--benchmarks= : Comma-separated list of specific benchmarks to run}
                          {--tags= : Comma-separated list of tags to filter by}
                          {--report : Generate and save report}
                          {--format=json : Report format (json, html, markdown)}
                          {--compare : Compare with previous run}
                          {--baseline= : Specific baseline run ID to compare against}
                          {--save : Save results to database}
                          {--verbose : Show detailed output}
                          {--progress : Show progress bar}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run performance benchmark suites with comprehensive reporting and analysis';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $suiteName = $this->argument('suite') ?? 'full';
        $saveResults = $this->option('save');
        $generateReport = $this->option('report');
        $compareResults = $this->option('compare');
        $verbose = $this->option('verbose');
        $showProgress = $this->option('progress');

        $this->info("🚀 Starting Performance Benchmark Suite: {$suiteName}");

        try {
            // Initialize components
            $config = new PerformanceBenchmarkConfig();
            $suite = $this->buildBenchmarkSuite($suiteName, $config);

            if (!$suite) {
                $this->error("Unknown benchmark suite: {$suiteName}");
                $this->info("Available suites: " . implode(', ', $config->getAvailableSuites()));
                return 1;
            }

            // Apply filters
            $this->applySuiteFilters($suite);

            // Display suite information
            $this->displaySuiteInfo($suite);

            // Create benchmark run record if saving
            $runRecord = null;
            if ($saveResults) {
                $runRecord = $this->createBenchmarkRunRecord($suite);
            }

            // Execute benchmarks
            $this->info("⚡ Executing benchmarks...");
            $startTime = now();

            if ($showProgress) {
                $progressBar = $this->output->createProgressBar($suite->getBenchmarks()->count());
                $progressBar->start();
            }

            $results = $suite->runSuite();

            if ($showProgress) {
                $progressBar->finish();
                $this->newLine();
            }

            $executionTime = $startTime->diffInMilliseconds(now());

            // Update run record
            if ($runRecord) {
                $this->updateBenchmarkRunRecord($runRecord, $results, $executionTime);
                $this->saveBenchmarkResults($runRecord, $results);
            }

            // Generate comparative analysis
            if ($compareResults) {
                $baselineRunId = $this->option('baseline');
                $comparisonResults = $this->generateComparativeAnalysis($results, $baselineRunId);

                if ($saveResults && $comparisonResults) {
                    $this->saveComparisonResults($runRecord, $comparisonResults);
                }
            }

            // Generate and save report
            if ($generateReport) {
                $this->generateAndSaveReport($results, $runRecord);
            }

            // Display results summary
            $this->displayResultsSummary($results, $executionTime);

            // Check for alerts
            $this->checkAndDisplayAlerts($results, $config);

            $this->info("✅ Benchmark suite completed successfully!");
            return 0;

        } catch (\Exception $e) {
            $this->error("❌ Benchmark execution failed: " . $e->getMessage());

            if ($verbose) {
                $this->error("Stack trace:");
                $this->line($e->getTraceAsString());
            }

            Log::error('Benchmark suite execution failed', [
                'suite' => $suiteName,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return 1;
        }
    }

    /**
     * Build benchmark suite based on name
     */
    protected function buildBenchmarkSuite(string $suiteName, PerformanceBenchmarkConfig $config): ?PerformanceBenchmarkSuite
    {
        $suiteConfig = $config->getSuiteConfig($suiteName);

        if (!$suiteConfig) {
            return null;
        }

        $suite = new PerformanceBenchmarkSuite([
            'name' => $suiteName,
            'description' => $suiteConfig['description'],
        ]);

        // Override iterations if specified
        if ($this->option('iterations')) {
            $suiteConfig['iterations'] = (int) $this->option('iterations');
        }

        if ($this->option('warmup')) {
            $suiteConfig['warmup_iterations'] = (int) $this->option('warmup');
        }

        // Add benchmarks based on suite configuration
        $this->addBenchmarksToSuite($suite, $suiteConfig);

        return $suite;
    }

    /**
     * Add benchmarks to suite based on configuration
     */
    protected function addBenchmarksToSuite(PerformanceBenchmarkSuite $suite, array $config): void
    {
        // Add specific benchmarks if configured
        if (!empty($config['benchmarks'])) {
            foreach ($config['benchmarks'] as $benchmarkName) {
                $benchmark = $this->getBenchmarkDefinition($benchmarkName);
                if ($benchmark) {
                    $suite->addBenchmark(
                        $benchmark['name'],
                        $benchmark['test'],
                        $benchmark['options'] ?? []
                    );
                }
            }
        }

        // Add categories if configured
        if (!empty($config['categories'])) {
            foreach ($config['categories'] as $category) {
                $this->addCategoryBenchmarks($suite, $category, $config);
            }
        }
    }

    /**
     * Add category-specific benchmarks
     */
    protected function addCategoryBenchmarks(PerformanceBenchmarkSuite $suite, string $category, array $config): void
    {
        $iterations = $config['iterations'] ?? 10;
        $warmup = $config['warmup_iterations'] ?? 3;

        switch ($category) {
            case 'database':
                $suite->addDatabaseBenchmarks();
                break;
            case 'cache':
                $suite->addCacheBenchmarks();
                break;
            case 'api':
                $suite->addApiBenchmarks();
                break;
            case 'business_logic':
                $suite->addBusinessLogicBenchmarks();
                break;
        }

        // Update iterations for all benchmarks in the category
        $benchmarks = $suite->getBenchmarks();
        foreach ($benchmarks as $key => $benchmark) {
            if (($benchmark['options']['category'] ?? '') === $category) {
                $benchmark['options']['iterations'] = $iterations;
                $benchmark['options']['warmup'] = $warmup;
                $benchmarks[$key] = $benchmark;
            }
        }
    }

    /**
     * Get benchmark definition by name
     */
    protected function getBenchmarkDefinition(string $name): ?array
    {
        $definitions = [
            'database_connection_test' => [
                'name' => 'database_connection_test',
                'test' => function() {
                    return \DB::select('SELECT 1 as test');
                },
                'options' => [
                    'category' => 'database',
                    'description' => 'Test database connection performance',
                ]
            ],
            'cache_set_performance' => [
                'name' => 'cache_set_performance',
                'test' => function() {
                    $key = 'benchmark_test_' . uniqid();
                    \Cache::put($key, 'test_data_' . str_repeat('x', 1000), 60);
                    return $key;
                },
                'options' => [
                    'category' => 'cache',
                    'description' => 'Test cache SET operation performance',
                ]
            ],
        ];

        return $definitions[$name] ?? null;
    }

    /**
     * Apply suite filters
     */
    protected function applySuiteFilters(PerformanceBenchmarkSuite $suite): void
    {
        // Filter by categories
        if ($this->option('categories')) {
            $categories = explode(',', $this->option('categories'));
            $suite->filterByCategory($categories[0]); // For now, filter by first category
        }

        // Filter by tags
        if ($this->option('tags')) {
            $tags = explode(',', $this->option('tags'));
            $suite->filterByTags($tags);
        }

        // Override iterations for specific benchmarks
        if ($this->option('iterations')) {
            $iterations = (int) $this->option('iterations');
            $benchmarks = $suite->getBenchmarks();
            foreach ($benchmarks as $key => $benchmark) {
                $benchmark['options']['iterations'] = $iterations;
                $benchmarks[$key] = $benchmark;
            }
        }
    }

    /**
     * Display suite information
     */
    protected function displaySuiteInfo(PerformanceBenchmarkSuite $suite): void
    {
        $benchmarks = $suite->getBenchmarks();

        $this->info("📊 Suite Information:");
        $this->line("  Benchmarks: {$benchmarks->count()}");
        $this->line("  Categories: " . $benchmarks->pluck('options.category')->unique()->implode(', '));
        $this->line("  Estimated duration: " . $this->estimateDuration($benchmarks) . " seconds");
        $this->newLine();
    }

    /**
     * Estimate suite duration
     */
    protected function estimateDuration($benchmarks): int
    {
        $totalIterations = $benchmarks->sum(function ($benchmark) {
            return ($benchmark['options']['iterations'] ?? 10) + ($benchmark['options']['warmup'] ?? 3);
        });

        // Rough estimate: 100ms per iteration
        return (int) ($totalIterations * 0.1);
    }

    /**
     * Create benchmark run record
     */
    protected function createBenchmarkRunRecord(PerformanceBenchmarkSuite $suite): PerformanceBenchmarkRun
    {
        return PerformanceBenchmarkRun::create([
            'suite_name' => $suite->getConfig()['name'],
            'suite_version' => $suite->getConfig()['version'] ?? '1.0.0',
            'environment' => app()->environment(),
            'suite_config' => $suite->getConfig(),
            'total_benchmarks' => $suite->getBenchmarks()->count(),
            'started_at' => now(),
        ]);
    }

    /**
     * Update benchmark run record
     */
    protected function updateBenchmarkRunRecord(PerformanceBenchmarkRun $run, array $results, int $executionTime): void
    {
        $successful = collect($results['results'])->filter(fn($r) => !isset($r['error']))->count();
        $failed = collect($results['results'])->filter(fn($r) => isset($r['error']))->count();

        $run->update([
            'successful_benchmarks' => $successful,
            'failed_benchmarks' => $failed,
            'execution_time_ms' => $executionTime,
            'completed_at' => now(),
        ]);
    }

    /**
     * Save benchmark results to database
     */
    protected function saveBenchmarkResults(PerformanceBenchmarkRun $run, array $results): void
    {
        foreach ($results['results'] as $benchmarkName => $result) {
            PerformanceBenchmarkResult::create([
                'benchmark_run_id' => $run->id,
                'benchmark_name' => $benchmarkName,
                'category' => $result['category'] ?? 'general',
                'status' => isset($result['error']) ? 'failed' : 'completed',
                'iterations' => $result['iterations'] ?? 1,
                'warmup_iterations' => $result['warmup_iterations'] ?? 0,
                'options' => $result['options'] ?? [],
                'avg_time_ms' => $result['statistics']['avg_time_ms'] ?? null,
                'min_time_ms' => $result['statistics']['min_time_ms'] ?? null,
                'max_time_ms' => $result['statistics']['max_time_ms'] ?? null,
                'median_time_ms' => $result['statistics']['median_time_ms'] ?? null,
                'p95_time_ms' => $result['statistics']['p95_time_ms'] ?? null,
                'p99_time_ms' => $result['statistics']['p99_time_ms'] ?? null,
                'std_dev_time_ms' => $result['statistics']['std_dev_time_ms'] ?? null,
                'avg_memory_mb' => $result['statistics']['avg_memory_mb'] ?? null,
                'peak_memory_mb' => $result['statistics']['peak_memory_mb'] ?? null,
                'avg_queries' => $result['statistics']['avg_queries'] ?? null,
                'total_queries' => $result['statistics']['total_queries'] ?? null,
                'error_message' => $result['error'] ?? null,
                'detailed_results' => $result['detailed_results'] ?? [],
                'statistics' => $result['statistics'] ?? [],
                'executed_at' => $result['timestamp'] ?? now(),
            ]);
        }
    }

    /**
     * Generate comparative analysis
     */
    protected function generateComparativeAnalysis(array $currentResults, ?int $baselineRunId = null): ?array
    {
        if (!$baselineRunId) {
            // Find most recent successful run of the same suite
            $baselineRun = PerformanceBenchmarkRun::where('suite_name', $currentResults['suite_info']['name'])
                ->where('environment', app()->environment())
                ->whereNotNull('completed_at')
                ->where('successful_benchmarks', '>', 0)
                ->orderBy('completed_at', 'desc')
                ->first();

            if (!$baselineRun) {
                return null;
            }

            $baselineRunId = $baselineRun->id;
        }

        $baselineResults = $this->getBenchmarkRunResults($baselineRunId);

        $report = new PerformanceBenchmarkReport();
        return $report->generateReport($currentResults, $baselineResults);
    }

    /**
     * Get benchmark run results
     */
    protected function getBenchmarkRunResults(int $runId): array
    {
        $run = PerformanceBenchmarkRun::findOrFail($runId);
        $results = PerformanceBenchmarkResult::where('benchmark_run_id', $runId)->get();

        $formattedResults = [];
        foreach ($results as $result) {
            $formattedResults[$result->benchmark_name] = [
                'name' => $result->benchmark_name,
                'category' => $result->category,
                'statistics' => $result->statistics ?? [],
                'timestamp' => $result->executed_at,
            ];
        }

        return [
            'suite_info' => [
                'name' => $run->suite_name,
                'version' => $run->suite_version,
            ],
            'results' => $formattedResults,
            'timestamp' => $run->completed_at,
        ];
    }

    /**
     * Save comparison results
     */
    protected function saveComparisonResults(PerformanceBenchmarkRun $run, array $comparisonData): void
    {
        // Implementation for saving comparison data
        // This would create PerformanceBenchmarkComparison records
    }

    /**
     * Generate and save report
     */
    protected function generateAndSaveReport(array $results, ?PerformanceBenchmarkRun $run = null): void
    {
        $report = new PerformanceBenchmarkReport();
        $fullReport = $report->generateReport($results);

        $format = $this->option('format');
        $reportContent = $report->exportReport($fullReport, $format);

        $filename = 'benchmark_report_' . now()->format('Y-m-d_H-i-s') . '.' . $format;
        Storage::put('benchmark_reports/' . $filename, $reportContent);

        $this->info("📄 Report saved: storage/app/benchmark_reports/{$filename}");

        if ($run) {
            // Could save report metadata to database here
        }
    }

    /**
     * Display results summary
     */
    protected function displayResultsSummary(array $results, int $executionTime): void
    {
        $this->newLine();
        $this->info("📈 Results Summary:");
        $this->line("  Execution Time: " . round($executionTime / 1000, 2) . " seconds");
        $this->line("  Total Benchmarks: {$results['total_benchmarks']}");
        $this->line("  Successful: {$results['completed_benchmarks']}");
        $this->line("  Failed: {$results['failed_benchmarks']}");

        if (isset($results['summary'])) {
            $summary = $results['summary'];
            $this->line("  Average Response Time: {$summary['average_response_time_ms']}ms");
            $this->line("  P95 Response Time: {$summary['p95_response_time_ms']}ms");
        }
    }

    /**
     * Check and display alerts
     */
    protected function checkAndDisplayAlerts(array $results, PerformanceBenchmarkConfig $config): void
    {
        $alerts = [];

        foreach ($results['results'] as $benchmarkName => $result) {
            $validation = $config->validateBenchmarkResult($benchmarkName, $result);

            if (!empty($validation['checks'])) {
                foreach ($validation['checks'] as $check) {
                    if (in_array($check['status'], ['warning', 'critical'])) {
                        $alerts[] = [
                            'benchmark' => $benchmarkName,
                            'type' => 'target_violation',
                            'severity' => $check['status'],
                            'message' => $check['message'],
                        ];
                    }
                }
            }
        }

        if (!empty($alerts)) {
            $this->newLine();
            $this->warn("🚨 Performance Alerts:");

            foreach ($alerts as $alert) {
                $severityIcon = $alert['severity'] === 'critical' ? '🔴' : '🟡';
                $this->line("  {$severityIcon} [{$alert['benchmark']}] {$alert['message']}");
            }
        }
    }
}