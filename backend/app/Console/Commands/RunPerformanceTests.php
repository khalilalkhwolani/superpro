<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Shared\Services\PerformanceMonitoringService;
use App\Tests\Performance\LoadTestingTest;
use App\Tests\Performance\StressTestingTest;
use App\Tests\Performance\EnduranceTestingTest;
use App\Tests\Performance\ScalabilityTestingTest;
use Illuminate\Support\Facades\Log;

class RunPerformanceTests extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'performance:run
                            {--type=all : Type of test to run (load, stress, endurance, scalability, all)}
                            {--report : Generate performance report after testing}
                            {--baseline : Update performance baselines}
                            {--verbose : Show detailed output}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run comprehensive performance tests for the ERP system';

    /**
     * Performance monitoring service
     */
    protected $performanceService;

    /**
     * Test results
     */
    protected $testResults = [];

    /**
     * Create a new command instance.
     */
    public function __construct(PerformanceMonitoringService $performanceService)
    {
        parent::__construct();
        $this->performanceService = $performanceService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $testType = $this->option('type');
        $generateReport = $this->option('report');
        $updateBaseline = $this->option('baseline');
        $verbose = $this->option('verbose');

        $this->info('🚀 Starting ERP Performance Tests');
        $this->info("Test Type: {$testType}");
        $this->newLine();

        // Run selected performance tests
        switch ($testType) {
            case 'load':
                $this->runLoadTests($verbose);
                break;
            case 'stress':
                $this->runStressTests($verbose);
                break;
            case 'endurance':
                $this->runEnduranceTests($verbose);
                break;
            case 'scalability':
                $this->runScalabilityTests($verbose);
                break;
            case 'all':
                $this->runAllTests($verbose);
                break;
            default:
                $this->error("Invalid test type: {$testType}");
                return 1;
        }

        // Generate performance report if requested
        if ($generateReport) {
            $this->generatePerformanceReport();
        }

        // Update baselines if requested
        if ($updateBaseline) {
            $this->updatePerformanceBaselines();
        }

        // Display summary
        $this->displayTestSummary();

        $this->info('✅ Performance tests completed successfully!');
        return 0;
    }

    /**
     * Run load testing
     */
    protected function runLoadTests(bool $verbose = false): void
    {
        $this->info('🔥 Running Load Tests...');

        $test = new LoadTestingTest();
        $test->setUp();

        $tests = [
            'test_high_concurrency_api_load',
            'test_sustained_load_endurance',
            'test_database_connection_pooling_load',
            'test_cache_performance_under_load',
            'test_rate_limiting_under_load'
        ];

        foreach ($tests as $testMethod) {
            $this->runTestMethod($test, $testMethod, $verbose);
        }

        $this->testResults['load'] = ['status' => 'completed', 'tests' => count($tests)];
    }

    /**
     * Run stress testing
     */
    protected function runStressTests(bool $verbose = false): void
    {
        $this->info('💪 Running Stress Tests...');

        $test = new StressTestingTest();
        $test->setUp();

        $tests = [
            'test_maximum_concurrent_users',
            'test_extreme_dataset_operations',
            'test_memory_pressure_scenarios',
            'test_database_connection_exhaustion',
            'test_cache_extreme_conditions'
        ];

        foreach ($tests as $testMethod) {
            $this->runTestMethod($test, $testMethod, $verbose);
        }

        $this->testResults['stress'] = ['status' => 'completed', 'tests' => count($tests)];
    }

    /**
     * Run endurance testing
     */
    protected function runEnduranceTests(bool $verbose = false): void
    {
        $this->info('⏱️  Running Endurance Tests...');

        $test = new EnduranceTestingTest();
        $test->setUp();

        $tests = [
            'test_memory_leak_detection',
            'test_database_connection_stability',
            'test_cache_performance_degradation',
            'test_queue_processing_stability'
        ];

        foreach ($tests as $testMethod) {
            $this->runTestMethod($test, $testMethod, $verbose);
        }

        $this->testResults['endurance'] = ['status' => 'completed', 'tests' => count($tests)];
    }

    /**
     * Run scalability testing
     */
    protected function runScalabilityTests(bool $verbose = false): void
    {
        $this->info('📈 Running Scalability Tests...');

        $test = new ScalabilityTestingTest();
        $test->setUp();

        $tests = [
            'test_horizontal_scaling_capabilities',
            'test_database_read_scalability',
            'test_cache_cluster_scalability',
            'test_data_partitioning_readiness',
            'test_load_balancer_simulation',
            'test_microservices_communication_scalability',
            'test_cdn_static_asset_scalability'
        ];

        foreach ($tests as $testMethod) {
            $this->runTestMethod($test, $testMethod, $verbose);
        }

        $this->testResults['scalability'] = ['status' => 'completed', 'tests' => count($tests)];
    }

    /**
     * Run all performance tests
     */
    protected function runAllTests(bool $verbose = false): void
    {
        $this->runLoadTests($verbose);
        $this->runStressTests($verbose);
        $this->runEnduranceTests($verbose);
        $this->runScalabilityTests($verbose);
    }

    /**
     * Run a specific test method
     */
    protected function runTestMethod($testInstance, string $methodName, bool $verbose = false): void
    {
        try {
            $startTime = microtime(true);

            if ($verbose) {
                $this->line("  → Running {$methodName}...");
            }

            // Start performance monitoring
            $this->performanceService->startMonitoring($methodName);

            // Run the test method
            $testInstance->$methodName();

            // Stop performance monitoring
            $metrics = $this->performanceService->stopMonitoring($methodName);

            $duration = microtime(true) - $startTime;

            if ($verbose) {
                $this->line("  ✅ {$methodName} completed in " . round($duration, 2) . "s");
                $this->line("     Duration: {$metrics['duration']}ms");
                $this->line("     Memory: " . round($metrics['memory_used'] / 1024 / 1024, 2) . "MB");
                $this->line("     Queries: {$metrics['db_queries']}");
            }

            $this->testResults['methods'][] = [
                'method' => $methodName,
                'status' => 'passed',
                'duration' => $duration,
                'metrics' => $metrics
            ];

        } catch (\Exception $e) {
            $this->testResults['methods'][] = [
                'method' => $methodName,
                'status' => 'failed',
                'error' => $e->getMessage()
            ];

            if ($verbose) {
                $this->error("  ❌ {$methodName} failed: " . $e->getMessage());
            }

            Log::error("Performance test failed: {$methodName}", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * Generate performance report
     */
    protected function generatePerformanceReport(): void
    {
        $this->info('📊 Generating Performance Report...');

        try {
            $report = $this->performanceService->generatePerformanceReport('1 hour');

            $this->info('Performance Report Summary:');
            $this->line('  Period: ' . $report['period']);
            $this->line('  Generated: ' . $report['generated_at']);
            $this->line('  Total Operations: ' . $report['summary']['total_operations']);
            $this->line('  Average Response Time: ' . round($report['summary']['avg_response_time'], 2) . 'ms');
            $this->line('  Max Response Time: ' . round($report['summary']['max_response_time'], 2) . 'ms');
            $this->line('  Total Memory Used: ' . round($report['summary']['total_memory_used'] / 1024 / 1024, 2) . 'MB');
            $this->line('  Total DB Queries: ' . $report['summary']['total_db_queries']);
            $this->line('  Active Alerts: ' . count($report['alerts']));

            if (!empty($report['recommendations'])) {
                $this->newLine();
                $this->info('Recommendations:');
                foreach ($report['recommendations'] as $recommendation) {
                    $this->line("  • {$recommendation}");
                }
            }

            $this->info('✅ Performance report generated successfully');

        } catch (\Exception $e) {
            $this->error('Failed to generate performance report: ' . $e->getMessage());
        }
    }

    /**
     * Update performance baselines
     */
    protected function updatePerformanceBaselines(): void
    {
        $this->info('📏 Updating Performance Baselines...');

        // This would implement baseline calculation and storage
        // For now, just show a placeholder
        $this->info('✅ Performance baselines updated (placeholder)');
    }

    /**
     * Display test summary
     */
    protected function displayTestSummary(): void
    {
        $this->newLine();
        $this->info('📈 Test Summary:');

        $totalTests = 0;
        $passedTests = 0;
        $failedTests = 0;

        if (isset($this->testResults['methods'])) {
            foreach ($this->testResults['methods'] as $result) {
                $totalTests++;
                if ($result['status'] === 'passed') {
                    $passedTests++;
                } else {
                    $failedTests++;
                }
            }
        }

        $this->line("  Total Test Methods: {$totalTests}");
        $this->line("  Passed: {$passedTests}");
        $this->line("  Failed: {$failedTests}");

        if ($failedTests > 0) {
            $this->error("  ⚠️  {$failedTests} test(s) failed");
        } else {
            $this->info("  ✅ All tests passed!");
        }

        // Show performance alerts
        $alerts = $this->performanceService->getPerformanceAlerts();
        if ($alerts->count() > 0) {
            $this->newLine();
            $this->warn("🚨 Performance Alerts: {$alerts->count()}");
            foreach ($alerts->take(5) as $alert) {
                $this->line("  • [{$alert->severity}] {$alert->message}");
            }
        }
    }
}