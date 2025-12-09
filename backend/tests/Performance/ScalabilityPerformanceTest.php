<?php

namespace Tests\Performance;

use Tests\PerformanceTestCase;
use App\Shared\Performance\PerformanceBenchmarkRunner;
use App\Shared\Performance\PerformanceMonitor;
use App\Shared\Performance\ERPBenchmarkScenarios;
use App\Domains\Sales\Application\SalesInvoiceApplicationService;
use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Domains\Sales\Models\SalesInvoice;
use App\Domains\Sales\Models\Customer;
use App\Domains\Inventory\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Tests\Traits\CreatesChartOfAccounts;

/**
 * Comprehensive scalability performance tests using Laravel's performance tools
 */
class ScalabilityPerformanceTest extends PerformanceTestCase
{
    use createsChartOfAccounts;
    
    protected PerformanceBenchmarkRunner $benchmarkRunner;
    protected PerformanceMonitor $performanceMonitor;
    protected SalesInvoiceApplicationService $salesAppService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->benchmarkRunner = new PerformanceBenchmarkRunner();
        $this->performanceMonitor = new PerformanceMonitor();
        $this->salesAppService = app(SalesInvoiceApplicationService::class);
        
        // Create required branch first
        \App\Models\Branch::factory()->create(['id' => 1]);
        
        // Create required currency
        \App\Models\Currency::factory()->create(['id' => 1]);
        
        // Create required test user
        \App\Models\User::factory()->create(['id' => 1, 'branch_id' => 1]);
        
        // Create chart of accounts
        
        $this->createChartOfAccounts();
    }

    /**
     * Test database profiling for scalability validation
     * Uses PerformanceMonitor to track query performance and N+1 prevention
     */
    public function test_database_profiling_scalability_validation()
    {
        // Setup larger test dataset
        $this->setupLargeTestDataset();

        $this->performanceMonitor->startQueryMonitoring();

        $benchmarkResult = $this->benchmarkRunner->runBenchmark(
            'database_scalability_profiling',
            function() {
                // Test complex sales analytics query (potential N+1 scenario)
                $salesAnalytics = DB::table('sales_invoices')
                    ->join('sales_invoice_items', 'sales_invoices.id', '=', 'sales_invoice_items.sales_invoice_id')
                    ->join('products', 'sales_invoice_items.product_id', '=', 'products.id')
                    ->join('customers', 'sales_invoices.customer_id', '=', 'customers.id')
                    ->where('sales_invoices.created_at', '>=', now()->subDays(30))
                    ->select(
                        'sales_invoices.invoice_number',
                        'customers.name as customer_name',
                        'products.name as product_name',
                        'sales_invoice_items.quantity',
                        'sales_invoice_items.unit_price',
                        DB::raw('SUM(sales_invoice_items.quantity * sales_invoice_items.unit_price) as total_value')
                    )
                    ->groupBy('sales_invoices.id', 'sales_invoices.invoice_number', 'customers.name', 'products.name', 'sales_invoice_items.quantity', 'sales_invoice_items.unit_price')
                    ->orderBy('total_value', 'desc')
                    ->limit(100)
                    ->get();

                // Test eager loading vs N+1 queries
                $invoicesWithEagerLoading = SalesInvoice::with(['customer', 'salesInvoiceItems.product'])
                    ->where('status', 'confirmed')
                    ->limit(50)
                    ->get();

                $totalValue = 0;
                foreach ($invoicesWithEagerLoading as $invoice) {
                    foreach ($invoice->salesInvoiceItems as $item) {
                        $totalValue += $item->quantity * $item->unit_price;
                    }
                }

                return [
                    'analytics_results' => $salesAnalytics->count(),
                    'invoices_processed' => $invoicesWithEagerLoading->count(),
                    'total_calculated_value' => $totalValue
                ];
            },
            [
                'iterations' => 5,
                'warmup' => 2,
                'capture_queries' => true
            ]
        );

        $queryMetrics = $this->performanceMonitor->getQueryMetrics();
        $performanceReport = $this->performanceMonitor->getPerformanceReport();

        // Assert scalability requirements
        $this->assertLessThanOrEqual(1000, $benchmarkResult['statistics']['avg_time_ms'],
            "Database operations should complete within 1 second on average");

        $this->assertLessThanOrEqual(20, $queryMetrics['total_queries'],
            "Should execute less than 20 queries for complex analytics");

        $this->assertLessThanOrEqual(10, $queryMetrics['slow_queries_count'],
            "Should have minimal slow queries (>100ms)");

        // Assert memory usage
        $this->assertLessThanOrEqual(50 * 1024 * 1024, $performanceReport['memory_usage_mb'] * 1024 * 1024,
            "Memory usage should be under 50MB");

        $this->logDatabaseProfilingResults($benchmarkResult, $queryMetrics, $performanceReport);
    }

    /**
     * Test response time measurements for concurrent sales invoice creation
     */
    public function test_response_time_measurements_concurrent_invoice_creation()
    {
        $concurrentOperations = 25;

        $benchmarkResult = $this->benchmarkRunner->runBenchmark(
            'concurrent_invoice_creation_response_times',
            function() use ($concurrentOperations) {
                $results = [];

                for ($i = 0; $i < $concurrentOperations; $i++) {
                    $startTime = microtime(true);

                    // Create invoice data
                    $invoiceData = $this->createBenchmarkInvoiceData($i);

                    // Create invoice through application service
                    $invoice = $this->salesAppService->createSalesInvoice($invoiceData->toArray());

                    $endTime = microtime(true);
                    $responseTime = ($endTime - $startTime) * 1000; // Convert to milliseconds

                    $results[] = [
                        'sales_invoice_id' => $invoice->id,
                        'response_time_ms' => $responseTime,
                        'success' => true
                    ];
                }

                return $results;
            },
            [
                'iterations' => 3,
                'warmup' => 1,
                'capture_results' => true
            ]
        );

        // Analyze response time percentiles
        $responseTimes = collect($benchmarkResult['detailed_results'])
            ->pluck('result')
            ->flatten()
            ->pluck('response_time_ms')
            ->sort()
            ->values();

        $p50 = $this->calculatePercentile($responseTimes, 50);
        $p95 = $this->calculatePercentile($responseTimes, 95);
        $p99 = $this->calculatePercentile($responseTimes, 99);

        // Assert response time requirements
        $this->assertLessThanOrEqual(500, $p95,
            "95th percentile response time should be under 500ms");

        $this->assertLessThanOrEqual(1000, $p99,
            "99th percentile response time should be under 1000ms");

        $this->assertGreaterThanOrEqual(10, $concurrentOperations / ($benchmarkResult['statistics']['total_time_ms'] / 1000),
            "Should handle at least 10 concurrent invoice creations per second");

        $this->logResponseTimeResults($benchmarkResult, $p50, $p95, $p99);
    }

    /**
     * Test queue processing performance with performance monitoring
     */
    public function test_queue_processing_performance_with_monitoring()
    {
        $queueSize = 100;

        // Setup queue monitoring
        $this->performanceMonitor->startQueryMonitoring();

        $benchmarkResult = $this->benchmarkRunner->runBenchmark(
            'queue_processing_performance',
            function() use ($queueSize) {
                $eventsQueued = 0;

                // Simulate queuing multiple events
                for ($i = 0; $i < $queueSize; $i++) {
                    $invoiceData = $this->createBenchmarkInvoiceData($i);

                    // Dispatch event (would be queued in real scenario)
                    event(new \App\Domains\Sales\Events\SalesInvoiceCreated($invoiceData));
                    $eventsQueued++;
                }

                return ['events_queued' => $eventsQueued];
            },
            [
                'iterations' => 5,
                'warmup' => 2
            ]
        );

        $performanceReport = $this->performanceMonitor->getPerformanceReport();

        // Assert queue performance
        $this->assertLessThanOrEqual(2000, $benchmarkResult['statistics']['avg_time_ms'],
            "Queue operations should complete within 2 seconds on average");

        $eventsPerSecond = $queueSize / ($benchmarkResult['statistics']['avg_time_ms'] / 1000);
        $this->assertGreaterThanOrEqual(40, $eventsPerSecond,
            "Should queue at least 40 events per second");

        // Assert resource usage
        $this->assertLessThanOrEqual(30 * 1024 * 1024, $performanceReport['memory_usage_mb'] * 1024 * 1024,
            "Queue processing should use under 30MB memory");

        $this->logQueuePerformanceResults($benchmarkResult, $performanceReport, $eventsPerSecond);
    }

    /**
     * Test memory usage monitoring during bulk operations
     */
    public function test_memory_usage_monitoring_bulk_operations()
    {
        $batchSizes = [10, 25, 50, 100];

        $memoryUsageResults = [];

        foreach ($batchSizes as $batchSize) {
            $this->performanceMonitor->reset();

            $benchmarkResult = $this->benchmarkRunner->runBenchmark(
                "bulk_operation_batch_{$batchSize}",
                function() use ($batchSize) {
                    $operations = [];

                    for ($i = 0; $i < $batchSize; $i++) {
                        $invoiceData = $this->createBenchmarkInvoiceData($i);

                        // Perform bulk operation
                        $invoice = SalesInvoice::create(array_merge($invoiceData->toArray(), [
                            'invoice_number' => "BULK-{$batchSize}-{$i}",
                            'status' => 'draft'
                        ]));

                        $operations[] = $invoice->id;
                    }

                    return ['operations_completed' => count($operations)];
                },
                ['iterations' => 1]
            );

            $performanceReport = $this->performanceMonitor->getPerformanceReport();

            $memoryUsageResults[$batchSize] = [
                'memory_mb' => $performanceReport['memory_usage_mb'],
                'execution_time_ms' => $benchmarkResult['statistics']['total_time_ms'],
                'queries' => $performanceReport['query_metrics']['total_queries']
            ];
        }

        // Assert memory scaling
        foreach ($batchSizes as $i => $batchSize) {
            if ($i > 0) {
                $prevBatchSize = $batchSizes[$i - 1];
                $scalingFactor = $batchSize / $prevBatchSize;
                $memoryScaling = $memoryUsageResults[$batchSize]['memory_mb'] / $memoryUsageResults[$prevBatchSize]['memory_mb'];

                // Memory should scale reasonably (not exponentially)
                $this->assertLessThanOrEqual($scalingFactor * 1.5, $memoryScaling,
                    "Memory usage should scale reasonably with batch size");
            }
        }

        $this->logMemoryUsageResults($memoryUsageResults);
    }

    /**
     * Test comprehensive ERP benchmark scenarios
     */
    public function test_comprehensive_erp_benchmark_scenarios()
    {
        $scenarios = [
            'database_sales_queries',
            'business_sales_invoice_calculation',
            'api_product_search'
        ];

        $scenarioResults = [];

        foreach ($scenarios as $scenarioName) {
            $scenario = ERPBenchmarkScenarios::getScenario($scenarioName);

            if ($scenario) {
                $result = $this->benchmarkRunner->runBenchmark(
                    $scenarioName,
                    $scenario['test'],
                    [
                        'iterations' => $scenario['iterations'] ?? 10,
                        'warmup' => $scenario['warmup_iterations'] ?? 2
                    ]
                );

                $scenarioResults[$scenarioName] = $result;
            }
        }

        // Assert overall performance
        foreach ($scenarioResults as $name => $result) {
            $this->assertLessThanOrEqual(2000, $result['statistics']['avg_time_ms'],
                "Scenario '{$name}' should complete within 2 seconds on average");

            $this->assertLessThanOrEqual(50 * 1024 * 1024, $result['statistics']['avg_memory_mb'] * 1024 * 1024,
                "Scenario '{$name}' should use under 50MB memory on average");
        }

        $this->logComprehensiveBenchmarkResults($scenarioResults);
    }

    /**
     * Setup large test dataset for scalability testing
     */
    private function setupLargeTestDataset(): void
    {
        // Create customers
        \App\Domains\Sales\Models\Customer::factory()->count(200)->create();

        // Create products
        Product::factory()->count(100)->create();

        // Create sales invoices with items
        $customers = \App\Domains\Sales\Models\Customer::all();
        $products = Product::all();

        if ($customers->isEmpty() || $products->isEmpty()) {
            return; // Skip if no data
        }

        foreach ($customers->take(100) as $customer) {
            for ($i = 0; $i < 3; $i++) {
                $invoice = SalesInvoice::factory()->create([
                    'customer_id' => $customer->id,
                    'status' => 'confirmed'
                ]);

                // Add random items
                $itemCount = rand(2, 5);
                $selectedProducts = $products->random(min($itemCount, $products->count()));

                foreach ($selectedProducts as $product) {
                    \App\Domains\Sales\Models\SalesInvoiceItem::factory()->create([
                        'sales_invoice_id' => $invoice->id,
                        'product_id' => $product->id,
                        'quantity' => rand(1, 5),
                        'unit_price' => rand(25, 250)
                    ]);
                }
            }
        }
    }

    /**
     * Create benchmark invoice data
     */
    private function createBenchmarkInvoiceData(int $index): SalesInvoiceData
    {
        $customers = \App\Domains\Sales\Models\Customer::all();
        $products = Product::all();

        if ($customers->isEmpty()) {
            $customer = \App\Domains\Sales\Models\Customer::factory()->create();
        } else {
            $customer = $customers->random();
        }
        
        if ($products->isEmpty()) {
            $selectedProducts = Product::factory()->count(2)->create();
        } else {
            $selectedProducts = $products->random(min(2, $products->count()));
        }

        $items = [];
        $subtotal = 0;

        foreach ($selectedProducts as $product) {
            $quantity = rand(1, 3);
            $unitPrice = rand(50, 150);
            $total = $quantity * $unitPrice;

            $items[] = [
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_price' => $total,
            ];

            $subtotal += $total;
        }

        // Ensure warehouse exists
        $warehouse = \App\Models\Warehouse::first();
        if (!$warehouse) {
            $warehouse = \App\Models\Warehouse::factory()->create();
        }

        return new SalesInvoiceData([
            'invoice_number' => "BENCH-{$index}-" . uniqid(),
            'branch_id' => 1,
            'warehouse_id' => $warehouse->id,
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
        ]);
    }

    /**
     * Calculate percentile from sorted array
     */
    private function calculatePercentile($sortedValues, $percentile): float
    {
        $index = ($percentile / 100) * (count($sortedValues) - 1);
        $lower = floor($index);
        $upper = ceil($index);
        $weight = $index - $lower;

        if ($upper >= count($sortedValues)) {
            return $sortedValues[$lower];
        }

        return $sortedValues[$lower] * (1 - $weight) + $sortedValues[$upper] * $weight;
    }

    /**
     * Log database profiling results
     */
    private function logDatabaseProfilingResults($benchmark, $queryMetrics, $performance): void
    {
        echo "\n=== Database Profiling Results ===\n";
        echo "Average Execution Time: {$benchmark['statistics']['avg_time_ms']}ms\n";
        echo "Total Queries: {$queryMetrics['total_queries']}\n";
        echo "Slow Queries: {$queryMetrics['slow_queries_count']}\n";
        echo "Memory Usage: {$performance['memory_usage_mb']}MB\n";
        echo "Cache Hit Rate: {$performance['cache_metrics']['cache_hit_rate_percent']}%\n";
        echo "==================================\n\n";
    }

    /**
     * Log response time results
     */
    private function logResponseTimeResults($benchmark, $p50, $p95, $p99): void
    {
        echo "\n=== Response Time Measurements ===\n";
        echo "P50 Response Time: {$p50}ms\n";
        echo "P95 Response Time: {$p95}ms\n";
        echo "P99 Response Time: {$p99}ms\n";
        echo "Average Response Time: {$benchmark['statistics']['avg_time_ms']}ms\n";
        echo "=================================\n\n";
    }

    /**
     * Log queue performance results
     */
    private function logQueuePerformanceResults($benchmark, $performance, $eventsPerSecond): void
    {
        echo "\n=== Queue Processing Performance ===\n";
        echo "Events/Second: " . round($eventsPerSecond, 2) . "\n";
        echo "Average Processing Time: {$benchmark['statistics']['avg_time_ms']}ms\n";
        echo "Memory Usage: {$performance['memory_usage_mb']}MB\n";
        echo "Queries Executed: {$performance['query_metrics']['total_queries']}\n";
        echo "=====================================\n\n";
    }

    /**
     * Log memory usage results
     */
    private function logMemoryUsageResults($results): void
    {
        echo "\n=== Memory Usage Monitoring ===\n";
        foreach ($results as $batchSize => $data) {
            echo "Batch Size {$batchSize}: {$data['memory_mb']}MB, {$data['execution_time_ms']}ms, {$data['queries']} queries\n";
        }
        echo "================================\n\n";
    }

    /**
     * Log comprehensive benchmark results
     */
    private function logComprehensiveBenchmarkResults($results): void
    {
        echo "\n=== Comprehensive ERP Benchmarks ===\n";
        foreach ($results as $name => $result) {
            echo "{$name}: {$result['statistics']['avg_time_ms']}ms avg, {$result['statistics']['avg_memory_mb']}MB memory\n";
        }
        echo "=====================================\n\n";
    }
}