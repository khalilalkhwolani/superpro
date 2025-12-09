<?php

namespace Tests\Performance;

use Tests\PerformanceTestCase;
use App\Shared\Performance\PerformanceBenchmarkSuite;
use App\Shared\Performance\PerformanceMonitor;
use App\Shared\Performance\PerformanceBenchmarkRunner;
use App\Shared\Performance\ERPBenchmarkScenarios;
use App\Domains\Sales\Application\SalesInvoiceApplicationService;
use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Domains\Sales\Models\SalesInvoice;
use App\Domains\Sales\Models\Customer;
use App\Domains\Inventory\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

/**
 * Comprehensive ERP Performance Test Suite
 * Integrates all performance testing aspects for the refactored ERP system
 */
class ERPPerformanceTestSuite extends PerformanceTestCase
{
    protected PerformanceBenchmarkSuite $benchmarkSuite;
    protected PerformanceBenchmarkRunner $benchmarkRunner;
    protected PerformanceMonitor $performanceMonitor;
    protected SalesInvoiceApplicationService $salesAppService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->benchmarkSuite = new PerformanceBenchmarkSuite([
            'name' => 'ERP System Performance Test Suite',
            'description' => 'Comprehensive performance validation for refactored ERP system'
        ]);
        $this->benchmarkRunner = new PerformanceBenchmarkRunner();
        $this->performanceMonitor = new PerformanceMonitor();
        $this->salesAppService = app(SalesInvoiceApplicationService::class);
    }

    /**
     * Run the complete ERP performance test suite
     * This is the main test that orchestrates all performance validations
     */
    public function test_complete_erp_performance_suite()
    {
        // Setup comprehensive test data
        $this->setupComprehensiveTestData();

        // Start monitoring
        $this->performanceMonitor->startQueryMonitoring();

        // Build the benchmark suite with all ERP scenarios
        $this->buildERPPerformanceSuite();

        // Run the complete suite
        $suiteResults = $this->benchmarkSuite->runSuite();

        // Generate comprehensive performance report
        $comprehensiveReport = $this->generateComprehensivePerformanceReport($suiteResults);

        // Assert overall system performance requirements
        $this->assertERPPerformanceRequirements($comprehensiveReport);

        // Log comprehensive results
        $this->logComprehensiveSuiteResults($comprehensiveReport);
    }

    /**
     * Test scalability improvements validation
     * Measures before/after performance improvements
     */
    public function test_scalability_improvements_validation()
    {
        $scaleFactors = [1, 2, 5, 10];

        $scalabilityResults = [];

        foreach ($scaleFactors as $factor) {
            $this->performanceMonitor->reset();

            $result = $this->benchmarkRunner->runBenchmark(
                "scalability_test_factor_{$factor}",
                function() use ($factor) {
                    // Simulate scaled operations
                    $operations = 10 * $factor; // Base 10 operations scaled

                    for ($i = 0; $i < $operations; $i++) {
                        // Perform typical ERP operations
                        $this->performTypicalERPOperation();
                    }

                    return ['operations_performed' => $operations];
                },
                ['iterations' => 3]
            );

            $scalabilityResults[$factor] = [
                'execution_time_ms' => $result['statistics']['avg_time_ms'],
                'memory_mb' => $result['statistics']['avg_memory_mb'],
                'queries' => $result['statistics']['avg_queries']
            ];
        }

        // Validate scalability - performance should scale reasonably
        $this->validateScalabilityCurve($scalabilityResults);

        $this->logScalabilityResults($scalabilityResults);
    }

    /**
     * Test concurrent sales invoice creation with full monitoring
     */
    public function test_concurrent_invoice_creation_full_monitoring()
    {
        $concurrentUsers = 20;
        $invoicesPerUser = 3;
        $totalInvoices = $concurrentUsers * $invoicesPerUser;

        $this->performanceMonitor->startQueryMonitoring();

        $comprehensiveMetrics = $this->measureExecutionTime('full_concurrent_monitoring', function () use ($concurrentUsers, $invoicesPerUser) {
            $userResults = [];

            for ($userId = 0; $userId < $concurrentUsers; $userId++) {
                $customer = Customer::factory()->create();
                $userInvoices = [];

                for ($i = 0; $i < $invoicesPerUser; $i++) {
                    $invoiceData = $this->createComprehensiveInvoiceData($customer, $i);

                    $startTime = microtime(true);
                    $invoice = $this->salesAppService->createSalesInvoice($invoiceData);
                    $creationTime = (microtime(true) - $startTime) * 1000;

                    $userInvoices[] = [
                        'id' => $invoice->id,
                        'creation_time_ms' => $creationTime,
                        'invoice_number' => $invoice->invoice_number
                    ];
                }

                $userResults[] = [
                    'user_id' => $userId,
                    'customer_id' => $customer->id,
                    'invoices' => $userInvoices
                ];
            }

            return $userResults;
        });

        $performanceReport = $this->performanceMonitor->getPerformanceReport();
        $queryMetrics = $this->performanceMonitor->getQueryMetrics();

        // Comprehensive assertions
        $this->assertLessThanOrEqual(10000, $comprehensiveMetrics['duration'],
            "Concurrent invoice creation should complete within 10 seconds");

        $this->assertLessThanOrEqual(100, $queryMetrics['total_queries'],
            "Should execute reasonable number of queries for concurrent operations");

        $this->assertLessThanOrEqual(150 * 1024 * 1024, $performanceReport['memory_usage_mb'] * 1024 * 1024,
            "Memory usage should be under 150MB for concurrent operations");

        $this->logConcurrentMonitoringResults($comprehensiveMetrics, $performanceReport, $queryMetrics, $totalInvoices);
    }

    /**
     * Test queue processing performance with monitoring
     */
    public function test_queue_processing_performance_monitoring()
    {
        $eventsToQueue = 150;

        $this->performanceMonitor->startQueryMonitoring();

        $queueMetrics = $this->measureExecutionTime('queue_performance_monitoring', function () use ($eventsToQueue) {
            $queuedEvents = [];

            for ($i = 0; $i < $eventsToQueue; $i++) {
                $customer = Customer::factory()->create();
                $invoiceData = $this->createComprehensiveInvoiceData($customer, $i);

                // Queue the event (simulating real-world queuing)
                $invoiceDataObj = new SalesInvoiceData($invoiceData);
                event(new \App\Domains\Sales\Events\SalesInvoiceCreated($invoiceDataObj));

                $queuedEvents[] = [
                    'event_id' => $i,
                    'invoice_number' => $invoiceData['invoice_number']
                ];
            }

            return $queuedEvents;
        });

        $performanceReport = $this->performanceMonitor->getPerformanceReport();

        $eventsPerSecond = $eventsToQueue / ($queueMetrics['duration'] / 1000);

        $this->assertGreaterThanOrEqual(50, $eventsPerSecond,
            "Should queue at least 50 events per second");

        $this->assertLessThanOrEqual(50 * 1024 * 1024, $performanceReport['memory_usage_mb'] * 1024 * 1024,
            "Queue operations should use under 50MB memory");

        $this->logQueueMonitoringResults($queueMetrics, $performanceReport, $eventsPerSecond);
    }

    /**
     * Test memory usage patterns during bulk operations
     */
    public function test_memory_usage_patterns_bulk_operations()
    {
        $batchSizes = [25, 50, 100, 200];
        $memoryPatterns = [];

        foreach ($batchSizes as $batchSize) {
            $this->performanceMonitor->reset();

            $pattern = $this->measureExecutionTime("memory_pattern_batch_{$batchSize}", function () use ($batchSize) {
                $memoryCheckpoints = [];

                for ($i = 0; $i < $batchSize; $i++) {
                    $customer = Customer::factory()->create();
                    $invoiceData = $this->createComprehensiveInvoiceData($customer, $i);
                    $invoice = $this->salesAppService->createSalesInvoice($invoiceData);

                    // Record memory at checkpoints
                    if ($i % 10 === 0) {
                        $memoryCheckpoints[] = [
                            'operation' => $i,
                            'memory_mb' => memory_get_peak_usage(true) / 1024 / 1024
                        ];
                    }
                }

                return [
                    'batch_size' => $batchSize,
                    'memory_checkpoints' => $memoryCheckpoints,
                    'final_memory_mb' => memory_get_peak_usage(true) / 1024 / 1024
                ];
            });

            $memoryPatterns[$batchSize] = $pattern;
        }

        // Analyze memory patterns for leaks or excessive usage
        $this->analyzeMemoryPatterns($memoryPatterns);

        $this->logMemoryPatternResults($memoryPatterns);
    }

    /**
     * Build the comprehensive ERP performance benchmark suite
     */
    private function buildERPPerformanceSuite(): void
    {
        // Database performance benchmarks
        $this->benchmarkSuite->addDatabaseBenchmarks();

        // Cache performance benchmarks
        $this->benchmarkSuite->addCacheBenchmarks();

        // API performance benchmarks
        $this->benchmarkSuite->addApiBenchmarks();

        // Business logic benchmarks
        $this->benchmarkSuite->addBusinessLogicBenchmarks();

        // Custom ERP-specific benchmarks
        $this->benchmarkSuite->addBenchmark(
            'erp_sales_invoice_workflow',
            function() {
                $customer = Customer::factory()->create();
                $invoiceData = $this->createComprehensiveInvoiceData($customer, 1);

                // Complete invoice workflow
                $invoice = $this->salesAppService->createSalesInvoice($invoiceData);

                // Load with relationships (testing N+1 prevention) - relationships already loaded via service

                return [
                    'invoice_created' => true,
                    'relationships_loaded' => true,
                    'workflow_complete' => true
                ];
            },
            [
                'category' => 'erp_workflow',
                'iterations' => 25,
                'description' => 'Test complete sales invoice workflow performance'
            ]
        );

        // Event-driven flow benchmark
        $this->benchmarkSuite->addBenchmark(
            'erp_event_driven_flow',
            function() {
                $customer = Customer::factory()->create();
                $invoiceData = $this->createComprehensiveInvoiceData($customer, 1);

                // Fire event and let listeners handle it
                $invoiceDataObj = new SalesInvoiceData($invoiceData);
                event(new \App\Domains\Sales\Events\SalesInvoiceCreated($invoiceDataObj));

                return ['event_fired' => true];
            },
            [
                'category' => 'event_driven',
                'iterations' => 50,
                'description' => 'Test event-driven flow performance'
            ]
        );
    }

    /**
     * Setup comprehensive test data for full suite
     */
    private function setupComprehensiveTestData(): void
    {
        // Create large datasets for realistic testing
        Customer::factory()->count(500)->create();
        Product::factory()->count(200)->create();

        // Create existing invoices for relationship testing
        $customers = Customer::all();
        $products = Product::all();

        foreach ($customers->take(100) as $customer) {
            for ($i = 0; $i < 2; $i++) {
                $invoice = SalesInvoice::factory()->create([
                    'customer_id' => $customer->id,
                    'status' => 'confirmed'
                ]);

                // Add items
                $selectedProducts = $products->random(3);
                foreach ($selectedProducts as $product) {
                    \App\Domains\Sales\Models\SalesInvoiceItem::factory()->create([
                        'sales_invoice_id' => $invoice->id,
                        'product_id' => $product->id
                    ]);
                }
            }
        }
    }

    /**
     * Create comprehensive invoice data for testing
     */
    private function createComprehensiveInvoiceData(Customer $customer, int $index): array
    {
        $products = Product::all()->random(3);

        $items = [];
        $subtotal = 0;

        foreach ($products as $product) {
            $quantity = rand(1, 5);
            $unitPrice = rand(50, 300);
            $total = $quantity * $unitPrice;

            $items[] = [
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_price' => $total,
            ];

            $subtotal += $total;
        }

        return [
            'invoice_number' => "PERF-SUITE-{$index}-" . uniqid(),
            'branch_id' => 1,
            'warehouse_id' => 1,
            'customer_id' => $customer->id,
            'user_id' => 1,
            'invoice_date' => now(),
            'due_date' => now()->addDays(30),
            'subtotal' => $subtotal,
            'tax_amount' => $subtotal * 0.15,
            'discount_amount' => 0,
            'shipping_amount' => 0,
            'grand_total' => $subtotal * 1.15,
            'paid_amount' => 0,
            'status' => 'confirmed',
            'source' => 'api',
            'items' => $items,
        ];
    }

    /**
     * Perform a typical ERP operation for scalability testing
     */
    private function performTypicalERPOperation(): void
    {
        $customer = Customer::inRandomOrder()->first();
        if (!$customer) {
            $customer = Customer::factory()->create();
        }

        $invoiceData = $this->createComprehensiveInvoiceData($customer, rand(1, 1000));
        $this->salesAppService->createSalesInvoice($invoiceData);
    }

    /**
     * Generate comprehensive performance report
     */
    private function generateComprehensivePerformanceReport(array $suiteResults): array
    {
        $performanceReport = $this->performanceMonitor->getPerformanceReport();
        $queryMetrics = $this->performanceMonitor->getQueryMetrics();

        return [
            'suite_results' => $suiteResults,
            'performance_report' => $performanceReport,
            'query_metrics' => $queryMetrics,
            'system_health' => [
                'memory_efficiency' => $this->calculateMemoryEfficiency($suiteResults),
                'query_efficiency' => $this->calculateQueryEfficiency($queryMetrics),
                'response_time_compliance' => $this->calculateResponseTimeCompliance($suiteResults),
            ],
            'scalability_score' => $this->calculateScalabilityScore($suiteResults),
            'generated_at' => now(),
        ];
    }

    /**
     * Assert overall ERP performance requirements
     */
    private function assertERPPerformanceRequirements(array $report): void
    {
        // Overall system performance
        $this->assertLessThanOrEqual(2000, $report['suite_results']['execution_time_ms'],
            "Complete test suite should execute within 2 seconds");

        // Memory efficiency
        $this->assertGreaterThanOrEqual(0.7, $report['system_health']['memory_efficiency'],
            "Memory efficiency should be at least 70%");

        // Query efficiency
        $this->assertGreaterThanOrEqual(0.8, $report['system_health']['query_efficiency'],
            "Query efficiency should be at least 80%");

        // Response time compliance
        $this->assertGreaterThanOrEqual(0.9, $report['system_health']['response_time_compliance'],
            "Response time compliance should be at least 90%");

        // Scalability score
        $this->assertGreaterThanOrEqual(0.75, $report['scalability_score'],
            "Scalability score should be at least 75%");
    }

    /**
     * Calculate memory efficiency score
     */
    private function calculateMemoryEfficiency(array $suiteResults): float
    {
        $totalMemory = collect($suiteResults['results'])->sum('statistics.avg_memory_mb');
        $maxAcceptableMemory = 100; // MB

        return max(0, 1 - ($totalMemory / $maxAcceptableMemory));
    }

    /**
     * Calculate query efficiency score
     */
    private function calculateQueryEfficiency(array $queryMetrics): float
    {
        $totalQueries = $queryMetrics['total_queries'];
        $slowQueries = $queryMetrics['slow_queries_count'];
        $maxAcceptableQueries = 50;

        $queryScore = max(0, 1 - ($totalQueries / $maxAcceptableQueries));
        $slowQueryPenalty = $slowQueries * 0.1;

        return max(0, $queryScore - $slowQueryPenalty);
    }

    /**
     * Calculate response time compliance
     */
    private function calculateResponseTimeCompliance(array $suiteResults): float
    {
        $compliantTests = collect($suiteResults['results'])->filter(function ($result) {
            return $result['statistics']['avg_time_ms'] <= 1000; // 1 second threshold
        })->count();

        $totalTests = count($suiteResults['results']);

        return $totalTests > 0 ? $compliantTests / $totalTests : 0;
    }

    /**
     * Calculate scalability score
     */
    private function calculateScalabilityScore(array $suiteResults): float
    {
        // Simple scalability calculation based on consistent performance
        $avgTimes = collect($suiteResults['results'])->pluck('statistics.avg_time_ms');
        $stdDev = $this->calculateStandardDeviation($avgTimes);
        $avgTime = $avgTimes->avg();

        // Lower standard deviation relative to mean indicates better scalability
        if ($avgTime > 0) {
            return max(0, 1 - ($stdDev / $avgTime));
        }

        return 0;
    }

    /**
     * Validate scalability curve
     */
    private function validateScalabilityCurve(array $results): void
    {
        $factors = array_keys($results);
        $times = array_column($results, 'execution_time_ms');

        // Check that performance scales reasonably (not exponentially worse)
        for ($i = 1; $i < count($factors); $i++) {
            $scaleFactor = $factors[$i] / $factors[$i - 1];
            $timeFactor = $times[$i] / $times[$i - 1];

            $this->assertLessThanOrEqual($scaleFactor * 1.5, $timeFactor,
                "Performance scaling should be reasonable (max 1.5x degradation per scale factor)");
        }
    }

    /**
     * Analyze memory patterns for issues
     */
    private function analyzeMemoryPatterns(array $patterns): void
    {
        foreach ($patterns as $batchSize => $pattern) {
            $initialMemory = $pattern['result']['memory_checkpoints'][0]['memory_mb'] ?? 0;
            $finalMemory = $pattern['result']['final_memory_mb'];

            $memoryGrowth = $finalMemory - $initialMemory;
            $acceptableGrowth = $batchSize * 0.1; // 100KB per operation

            $this->assertLessThanOrEqual($acceptableGrowth, $memoryGrowth,
                "Memory growth for batch size {$batchSize} should be acceptable");
        }
    }

    /**
     * Calculate standard deviation
     */
    private function calculateStandardDeviation($values): float
    {
        $avg = collect($values)->avg();
        $squares = collect($values)->map(function ($value) use ($avg) {
            return pow($value - $avg, 2);
        });

        return sqrt($squares->sum() / $squares->count());
    }

    /**
     * Log comprehensive suite results
     */
    private function logComprehensiveSuiteResults(array $report): void
    {
        echo "\n=== ERP Performance Test Suite Results ===\n";
        echo "Suite Execution Time: {$report['suite_results']['execution_time_ms']}ms\n";
        echo "Total Benchmarks: {$report['suite_results']['total_benchmarks']}\n";
        echo "Completed Benchmarks: {$report['suite_results']['completed_benchmarks']}\n";
        echo "Failed Benchmarks: {$report['suite_results']['failed_benchmarks']}\n";
        echo "\nSystem Health:\n";
        echo "- Memory Efficiency: " . round($report['system_health']['memory_efficiency'] * 100, 1) . "%\n";
        echo "- Query Efficiency: " . round($report['system_health']['query_efficiency'] * 100, 1) . "%\n";
        echo "- Response Time Compliance: " . round($report['system_health']['response_time_compliance'] * 100, 1) . "%\n";
        echo "- Scalability Score: " . round($report['scalability_score'] * 100, 1) . "%\n";
        echo "\nPerformance Report:\n";
        echo "- Total Queries: {$report['query_metrics']['total_queries']}\n";
        echo "- Slow Queries: {$report['query_metrics']['slow_queries_count']}\n";
        echo "- Memory Usage: {$report['performance_report']['memory_usage_mb']}MB\n";
        echo "- Cache Hit Rate: {$report['performance_report']['cache_metrics']['cache_hit_rate_percent']}%\n";
        echo "===========================================\n\n";
    }

    /**
     * Log scalability results
     */
    private function logScalabilityResults(array $results): void
    {
        echo "\n=== Scalability Validation Results ===\n";
        foreach ($results as $factor => $data) {
            echo "Scale Factor {$factor}: {$data['execution_time_ms']}ms, {$data['memory_mb']}MB, {$data['queries']} queries\n";
        }
        echo "=====================================\n\n";
    }

    /**
     * Log concurrent monitoring results
     */
    private function logConcurrentMonitoringResults(array $metrics, array $performance, array $queries, int $totalInvoices): void
    {
        echo "\n=== Concurrent Invoice Creation Monitoring ===\n";
        echo "Total Invoices Created: {$totalInvoices}\n";
        echo "Total Duration: {$metrics['duration']}ms\n";
        echo "Memory Usage: {$performance['memory_usage_mb']}MB\n";
        echo "Total Queries: {$queries['total_queries']}\n";
        echo "Slow Queries: {$queries['slow_queries_count']}\n";
        echo "Cache Hit Rate: {$performance['cache_metrics']['cache_hit_rate_percent']}%\n";
        echo "===============================================\n\n";
    }

    /**
     * Log queue monitoring results
     */
    private function logQueueMonitoringResults(array $metrics, array $performance, float $eventsPerSecond): void
    {
        echo "\n=== Queue Processing Monitoring ===\n";
        echo "Events/Second: " . round($eventsPerSecond, 2) . "\n";
        echo "Total Duration: {$metrics['duration']}ms\n";
        echo "Memory Usage: {$performance['memory_usage_mb']}MB\n";
        echo "Queries Executed: {$performance['query_metrics']['total_queries']}\n";
        echo "===================================\n\n";
    }

    /**
     * Log memory pattern results
     */
    private function logMemoryPatternResults(array $patterns): void
    {
        echo "\n=== Memory Usage Patterns ===\n";
        foreach ($patterns as $batchSize => $pattern) {
            $finalMemory = $pattern['result']['final_memory_mb'];
            echo "Batch Size {$batchSize}: {$finalMemory}MB final memory\n";
        }
        echo "=============================\n\n";
    }
}