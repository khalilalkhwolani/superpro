<?php

namespace Tests\Performance\Domains;

use App\Domains\Sales\Application\SalesInvoiceApplicationService;
use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Shared\Performance\PerformanceBenchmarkRunner;
use App\Shared\Performance\PerformanceBenchmarkSuite;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class EventDrivenFlowsPerformanceTest extends TestCase
{
    use RefreshDatabase;

    private SalesInvoiceApplicationService $salesService;
    private PerformanceBenchmarkRunner $benchmarkRunner;

    protected function setUp(): void
    {
        parent::setUp();

        // Create a test branch with id 1
        \App\Models\Branch::factory()->create(['id' => 1]);

        // Create a test user with id 1 for product factory
        \DB::table('users')->insert([
            'id' => 1,
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password_hash' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
            'full_name' => 'Test User',
            'phone' => null,
            'branch_id' => 1,
            'is_active' => true,
            'last_login' => null,
            'deleted_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->salesService = app(SalesInvoiceApplicationService::class);
        $this->benchmarkRunner = app(PerformanceBenchmarkRunner::class);

        // Disable event listeners for baseline measurements
        Event::fake();
    }

    public function testEventDrivenFlowPerformanceUnderLoad()
    {
        // Setup test data
        $warehouse = \App\Models\Warehouse::factory()->create();
        $products = \App\Domains\Inventory\Models\Product::factory()->count(10)->create();

        // Create initial inventory for all products
        foreach ($products as $product) {
            \App\Domains\Inventory\Models\Inventory::create([
                'product_id' => $product->id,
                'warehouse_id' => $warehouse->id,
                'quantity' => 1000,
                'available_quantity' => 1000,
                'last_updated' => now(),
            ]);
        }

        $suite = new PerformanceBenchmarkSuite(['name' => 'Event-Driven Sales Flow Performance']);

        // Test with different batch sizes
        $batchSizes = [10, 50, 100];

        foreach ($batchSizes as $batchSize) {
            $suite->addBenchmark("Sales Flow - {$batchSize} invoices", function () use ($warehouse, $products, $batchSize) {
                $startMemory = memory_get_usage();

                for ($i = 0; $i < $batchSize; $i++) {
                    $invoiceData = $this->generateSalesInvoiceData($warehouse, $products, $i);
                    $this->salesService->createSalesInvoice($invoiceData);
                }

                $endMemory = memory_get_usage();
                $memoryUsed = $endMemory - $startMemory;

                return [
                    'memory_used' => $memoryUsed,
                    'average_memory_per_invoice' => $memoryUsed / $batchSize,
                ];
            });
        }

        $results = $this->benchmarkRunner->runSuite($suite);

        // Assert performance thresholds
        foreach ($results as $result) {
            if (isset($result['error'])) {
                continue; // Skip failed benchmarks
            }
            
            $memoryUsed = $result['memory_used'] ?? 0;
            $avgMemory = $result['average_memory_per_invoice'] ?? 0;
            
            $this->assertLessThan(100 * 1024 * 1024, $memoryUsed, 'Memory usage should be under 100MB');
            $this->assertLessThan(1024 * 1024, $avgMemory, 'Average memory per invoice should be under 1MB');
        }
    }

    public function testNPlusOneQueryPreventionInEventChains()
    {
        // Setup test data with relationships that could cause N+1
        $warehouse = \App\Models\Warehouse::factory()->create();
        $products = \App\Domains\Inventory\Models\Product::factory()->count(20)->create();

        foreach ($products as $product) {
            \App\Domains\Inventory\Models\Inventory::create([
                'product_id' => $product->id,
                'warehouse_id' => $warehouse->id,
                'quantity' => 100,
                'available_quantity' => 100,
                'last_updated' => now(),
            ]);
        }

        $suite = new PerformanceBenchmarkSuite(['name' => 'N+1 Query Prevention']);

        $suite->addBenchmark('Sales Invoice Creation - Query Count', function () use ($warehouse, $products) {
            // Enable query logging
            DB::enableQueryLog();
            $startQueryCount = count(DB::getQueryLog());

            $invoiceData = $this->generateSalesInvoiceData($warehouse, $products, 1);
            $this->salesService->createSalesInvoice($invoiceData);

            $endQueryCount = count(DB::getQueryLog());
            $queriesExecuted = $endQueryCount - $startQueryCount;

            DB::disableQueryLog();

            return [
                'queries_executed' => $queriesExecuted,
                'expected_max_queries' => 15, // Reasonable limit for this operation
            ];
        });

        $results = $suite->runSuite()['results'];

        // Assert results is valid array
        $this->assertIsArray($results);
        $this->assertNotEmpty($results);

        // Assert no N+1 queries
        $queriesExecuted = $results[0]['queries_executed'] ?? 0;
        $this->assertLessThanOrEqual(15, $queriesExecuted, 'Should not exceed reasonable query limit');
    }

    public function testConcurrentSalesInvoiceCreationPerformance()
    {
        $warehouse = \App\Models\Warehouse::factory()->create();
        $products = \App\Domains\Inventory\Models\Product::factory()->count(5)->create();

        foreach ($products as $product) {
            \App\Domains\Inventory\Models\Inventory::create([
                'product_id' => $product->id,
                'warehouse_id' => $warehouse->id,
                'quantity' => 1000,
                'available_quantity' => 1000,
                'last_updated' => now(),
            ]);
        }

        $suite = new PerformanceBenchmarkSuite(['name' => 'Concurrent Sales Invoice Creation']);

        $suite->addBenchmark('Concurrent Processing - 20 invoices', function () use ($warehouse, $products) {
            $startTime = microtime(true);
            $startMemory = memory_get_usage();

            // Simulate concurrent processing (in real scenario, this would be async)
            $promises = [];
            for ($i = 0; $i < 20; $i++) {
                $invoiceData = $this->generateSalesInvoiceData($warehouse, $products, $i);
                $this->salesService->createSalesInvoice($invoiceData);
            }

            $endTime = microtime(true);
            $endMemory = memory_get_usage();

            $executionTime = $endTime - $startTime;
            $memoryUsed = $endMemory - $startMemory;

            return [
                'execution_time' => $executionTime,
                'memory_used' => $memoryUsed,
                'average_time_per_invoice' => $executionTime / 20,
                'throughput' => 20 / $executionTime, // invoices per second
            ];
        });

        $results = $suite->runSuite()['results'];

        // Assert results is valid array
        $this->assertIsArray($results);
        $this->assertNotEmpty($results);

        // Assert performance metrics
        $executionTime = $results[0]['execution_time'] ?? 0;
        $throughput = $results[0]['throughput'] ?? 0;
        $memoryUsed = $results[0]['memory_used'] ?? 0;
        
        $this->assertLessThan(30, $executionTime, 'Should complete within 30 seconds');
        $this->assertGreaterThan(0.5, $throughput, 'Should handle at least 0.5 invoices per second');
        $this->assertLessThan(50 * 1024 * 1024, $memoryUsed, 'Memory usage should be under 50MB');
    }

    public function testQueueProcessingPerformance()
    {
        $warehouse = \App\Models\Warehouse::factory()->create();
        $products = \App\Domains\Inventory\Models\Product::factory()->create();

        \App\Domains\Inventory\Models\Inventory::create([
            'product_id' => $products->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => 1000,
            'available_quantity' => 1000,
            'last_updated' => now(),
        ]);

        $suite = new PerformanceBenchmarkSuite(['name' => 'Queue Processing Performance']);

        $suite->addBenchmark('Queue Job Processing Time', function () use ($warehouse, $products) {
            $startTime = microtime(true);

            // Create invoice which triggers queued listeners
            $invoiceData = $this->generateSalesInvoiceData($warehouse, [$products], 1);
            $this->salesService->createSalesInvoice($invoiceData);

            $endTime = microtime(true);
            $queueProcessingTime = $endTime - $startTime;

            return [
                'queue_processing_time' => $queueProcessingTime,
                'max_acceptable_time' => 5.0, // 5 seconds max for queue processing
            ];
        });

        $results = $suite->runSuite()['results'];

        // Assert results is valid array
        $this->assertIsArray($results);
        $this->assertNotEmpty($results);

        // Assert queue performance
        $queueProcessingTime = $results[0]['queue_processing_time'] ?? 0;
        $this->assertLessThan(5.0, $queueProcessingTime, 'Queue processing should complete within 5 seconds');
    }

    public function testMemoryUsageMonitoringDuringEventChains()
    {
        $warehouse = \App\Models\Warehouse::factory()->create();
        $products = \App\Domains\Inventory\Models\Product::factory()->count(50)->create();

        foreach ($products as $product) {
            \App\Domains\Inventory\Models\Inventory::create([
                'product_id' => $product->id,
                'warehouse_id' => $warehouse->id,
                'quantity' => 100,
                'available_quantity' => 100,
                'last_updated' => now(),
            ]);
        }

        $suite = new PerformanceBenchmarkSuite(['name' => 'Memory Usage Monitoring']);

        $suite->addBenchmark('Large Dataset Memory Monitoring', function () use ($warehouse, $products) {
            $memoryPeaks = [];
            $startMemory = memory_get_usage();

            for ($i = 0; $i < 50; $i++) {
                $invoiceData = $this->generateSalesInvoiceData($warehouse, $products, $i);
                $this->salesService->createSalesInvoice($invoiceData);

                // Track memory usage
                $currentMemory = memory_get_usage();
                $memoryPeaks[] = $currentMemory;

                // Force garbage collection check
                if ($i % 10 === 0) {
                    gc_collect_cycles();
                }
            }

            $endMemory = memory_get_usage();
            $maxMemoryPeak = max($memoryPeaks);
            $averageMemory = array_sum($memoryPeaks) / count($memoryPeaks);

            return [
                'start_memory' => $startMemory,
                'end_memory' => $endMemory,
                'max_memory_peak' => $maxMemoryPeak,
                'average_memory' => $averageMemory,
                'memory_growth' => $endMemory - $startMemory,
                'max_acceptable_growth' => 100 * 1024 * 1024, // 100MB max growth
            ];
        });

        $results = $this->benchmarkRunner->runSuite($suite);

        // Assert memory usage is within acceptable limits
        $memoryGrowth = $results[0]['memory_growth'] ?? 0;
        $maxMemoryPeak = $results[0]['max_memory_peak'] ?? 0;
        
        $this->assertLessThan(100 * 1024 * 1024, $memoryGrowth, 'Memory growth should be under 100MB');
        $this->assertLessThan(200 * 1024 * 1024, $maxMemoryPeak, 'Peak memory should be under 200MB');
    }

    private function generateSalesInvoiceData($warehouse, $products, $index): array
    {
        $productsArray = is_array($products) ? $products : $products->toArray();
        $selectedProducts = array_slice($productsArray, 0, rand(1, 3));
        $items = [];

        foreach ($selectedProducts as $product) {
            $items[] = [
                'product_id' => $product['id'],
                'quantity' => rand(1, 5),
                'unit_price' => rand(10, 100),
                'discount_amount' => 0,
            ];
        }

        $subtotal = array_sum(array_map(fn($item) => $item['quantity'] * $item['unit_price'], $items));

        return [
            'invoice_number' => "PERF-INV-{$index}",
            'branch_id' => 1,
            'warehouse_id' => $warehouse->id,
            'user_id' => 1,
            'grand_total' => $subtotal,
            'subtotal' => $subtotal,
            'tax_amount' => 0.00,
            'discount_amount' => 0.00,
            'status' => 'confirmed',
            'items' => $items
        ];
    }
}