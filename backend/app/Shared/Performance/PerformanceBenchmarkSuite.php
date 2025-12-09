<?php

namespace App\Shared\Performance;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

/**
 * Performance benchmark suite for organizing and running multiple benchmark tests
 */
class PerformanceBenchmarkSuite
{
    protected PerformanceBenchmarkRunner $runner;
    protected Collection $benchmarks;
    protected array $suiteConfig;
    protected array $results = [];

    public function __construct(array $config = [])
    {
        $this->runner = new PerformanceBenchmarkRunner();
        $this->benchmarks = collect();
        $this->suiteConfig = array_merge([
            'name' => 'ERP Performance Benchmark Suite',
            'description' => 'Comprehensive performance benchmarks for ERP system',
            'version' => '1.0.0',
            'environment' => app()->environment(),
            'parallel_execution' => false,
            'stop_on_failure' => false,
            'baseline_comparison' => true,
        ], $config);
    }

    /**
     * Add a benchmark test to the suite
     */
    public function addBenchmark(string $name, callable $test, array $options = []): self
    {
        $benchmark = [
            'name' => $name,
            'test' => $test,
            'options' => array_merge([
                'iterations' => 10,
                'warmup' => 3,
                'category' => 'general',
                'description' => '',
                'tags' => [],
                'enabled' => true,
                'priority' => 1,
            ], $options),
            'added_at' => now(),
        ];

        $this->benchmarks->push($benchmark);

        Log::info("Added benchmark to suite: {$name}", [
            'category' => $benchmark['options']['category'],
            'iterations' => $benchmark['options']['iterations'],
        ]);

        return $this;
    }

    /**
     * Add multiple benchmarks at once
     */
    public function addBenchmarks(array $benchmarks): self
    {
        foreach ($benchmarks as $benchmark) {
            $this->addBenchmark(
                $benchmark['name'],
                $benchmark['test'],
                $benchmark['options'] ?? []
            );
        }

        return $this;
    }

    /**
     * Add database-related benchmarks
     */
    public function addDatabaseBenchmarks(): self
    {
        return $this->addBenchmarks([
            [
                'name' => 'database_connection_test',
                'test' => function() {
                    return \DB::select('SELECT 1 as test');
                },
                'options' => [
                    'category' => 'database',
                    'description' => 'Test database connection performance',
                    'iterations' => 50,
                    'tags' => ['database', 'connection'],
                ]
            ],
            [
                'name' => 'simple_query_performance',
                'test' => function() {
                    return \DB::table('users')->limit(10)->get();
                },
                'options' => [
                    'category' => 'database',
                    'description' => 'Test simple SELECT query performance',
                    'iterations' => 100,
                    'tags' => ['database', 'query', 'select'],
                ]
            ],
            [
                'name' => 'complex_join_query',
                'test' => function() {
                    return \DB::table('sales_invoices')
                        ->join('customers', 'sales_invoices.customer_id', '=', 'customers.id')
                        ->join('sales_invoice_items', 'sales_invoices.id', '=', 'sales_invoice_items.sales_invoice_id')
                        ->select('sales_invoices.*', 'customers.name', \DB::raw('COUNT(sales_invoice_items.id) as item_count'))
                        ->groupBy('sales_invoices.id', 'customers.name')
                        ->limit(50)
                        ->get();
                },
                'options' => [
                    'category' => 'database',
                    'description' => 'Test complex JOIN query performance',
                    'iterations' => 20,
                    'tags' => ['database', 'query', 'join', 'complex'],
                ]
            ],
        ]);
    }

    /**
     * Add cache-related benchmarks
     */
    public function addCacheBenchmarks(): self
    {
        return $this->addBenchmarks([
            [
                'name' => 'cache_set_performance',
                'test' => function() {
                    $key = 'benchmark_test_' . uniqid();
                    \Cache::put($key, 'test_data_' . str_repeat('x', 1000), 60);
                    return $key;
                },
                'options' => [
                    'category' => 'cache',
                    'description' => 'Test cache SET operation performance',
                    'iterations' => 100,
                    'tags' => ['cache', 'set'],
                ]
            ],
            [
                'name' => 'cache_get_performance',
                'test' => function() {
                    $key = 'benchmark_test_' . rand(1, 1000);
                    \Cache::put($key, 'test_data', 60);
                    return \Cache::get($key);
                },
                'options' => [
                    'category' => 'cache',
                    'description' => 'Test cache GET operation performance',
                    'iterations' => 200,
                    'tags' => ['cache', 'get'],
                ]
            ],
        ]);
    }

    /**
     * Add API-related benchmarks
     */
    public function addApiBenchmarks(): self
    {
        return $this->addBenchmarks([
            [
                'name' => 'api_response_serialization',
                'test' => function() {
                    $data = [
                        'id' => 1,
                        'name' => 'Test User',
                        'email' => 'test@example.com',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    return json_encode($data);
                },
                'options' => [
                    'category' => 'api',
                    'description' => 'Test API response serialization performance',
                    'iterations' => 1000,
                    'tags' => ['api', 'json', 'serialization'],
                ]
            ],
        ]);
    }

    /**
     * Add business logic benchmarks
     */
    public function addBusinessLogicBenchmarks(): self
    {
        return $this->addBenchmarks([
            [
                'name' => 'sales_invoice_creation',
                'test' => function() {
                    // Simulate sales invoice creation without database writes
                    $invoiceData = [
                        'customer_id' => 1,
                        'invoice_number' => 'BENCH-' . uniqid(),
                        'invoice_date' => now(),
                        'due_date' => now()->addDays(30),
                        'items' => [
                            [
                                'product_id' => 1,
                                'quantity' => 2,
                                'unit_price' => 100.00,
                                'cost_price' => 50.00,
                            ],
                            [
                                'product_id' => 2,
                                'quantity' => 1,
                                'unit_price' => 250.00,
                                'cost_price' => 150.00,
                            ],
                        ],
                        'tax_rate' => 15.0,
                        'discount_rate' => 0.0,
                    ];

                    // Calculate totals (business logic simulation)
                    $subtotal = 0;
                    foreach ($invoiceData['items'] as $item) {
                        $subtotal += $item['quantity'] * $item['unit_price'];
                    }

                    $taxAmount = $subtotal * ($invoiceData['tax_rate'] / 100);
                    $total = $subtotal + $taxAmount;

                    return [
                        'subtotal' => $subtotal,
                        'tax_amount' => $taxAmount,
                        'total' => $total,
                    ];
                },
                'options' => [
                    'category' => 'business_logic',
                    'description' => 'Test sales invoice calculation performance',
                    'iterations' => 500,
                    'tags' => ['business_logic', 'sales', 'invoice', 'calculation'],
                ]
            ],
        ]);
    }

    /**
     * Run all benchmarks in the suite
     */
    public function runSuite(): array
    {
        $startTime = microtime(true);

        Log::info('Starting benchmark suite execution', [
            'suite_name' => $this->suiteConfig['name'],
            'benchmark_count' => $this->benchmarks->count(),
            'parallel_execution' => $this->suiteConfig['parallel_execution'],
        ]);

        $enabledBenchmarks = $this->benchmarks->where('options.enabled', true)
            ->sortBy('options.priority');

        $results = [];
        foreach ($enabledBenchmarks as $benchmark) {
            try {
                Log::info("Running benchmark: {$benchmark['name']}");

                $result = call_user_func($benchmark['test']);

                $results[] = $result;

            } catch (\Exception $e) {
                Log::error("Benchmark failed: {$benchmark['name']}", [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);

                $results[] = [
                    'error' => $e->getMessage(),
                    'timestamp' => now(),
                ];

                if ($this->suiteConfig['stop_on_failure']) {
                    break;
                }
            }
        }

        $suiteResult = [
            'suite_info' => $this->suiteConfig,
            'execution_time_ms' => round((microtime(true) - $startTime) * 1000, 2),
            'total_benchmarks' => $enabledBenchmarks->count(),
            'completed_benchmarks' => count($results),
            'failed_benchmarks' => collect($results)->filter(fn($r) => isset($r['error']))->count(),
            'results' => $results,
            'summary' => $this->generateSuiteSummary(),
            'timestamp' => now(),
        ];

        Log::info('Benchmark suite execution completed', [
            'total_time_ms' => $suiteResult['execution_time_ms'],
            'completed' => $suiteResult['completed_benchmarks'],
            'failed' => $suiteResult['failed_benchmarks'],
        ]);

        return $suiteResult;
    }

    /**
     * Check if a benchmark result indicates failure
     */
    protected function hasBenchmarkFailed(array $result): bool
    {
        return isset($result['error']) ||
               (isset($result['statistics']['avg_time_ms']) &&
                $result['statistics']['avg_time_ms'] > 5000); // 5 second threshold
    }

    /**
     * Get failed benchmarks
     */
    public function getFailedBenchmarks(): Collection
    {
        return collect($this->results)->filter(function ($result) {
            return isset($result['error']) || $this->hasBenchmarkFailed($result);
        });
    }

    /**
     * Generate suite summary statistics
     */
    protected function generateSuiteSummary(): array
    {
        $successfulResults = collect($this->results)->filter(function ($result) {
            return !isset($result['error']);
        });

        if ($successfulResults->isEmpty()) {
            return ['message' => 'No successful benchmarks to summarize'];
        }

        $categories = $successfulResults->groupBy('category');

        $summary = [
            'total_execution_time_ms' => $successfulResults->sum('statistics.total_time_ms'),
            'average_response_time_ms' => $successfulResults->avg('statistics.avg_time_ms'),
            'categories' => [],
        ];

        foreach ($categories as $category => $benchmarks) {
            $summary['categories'][$category] = [
                'count' => $benchmarks->count(),
                'avg_time_ms' => $benchmarks->avg('statistics.avg_time_ms'),
                'total_time_ms' => $benchmarks->sum('statistics.total_time_ms'),
                'p95_time_ms' => $benchmarks->avg('statistics.p95_time_ms'),
            ];
        }

        return $summary;
    }

    /**
     * Filter benchmarks by category
     */
    public function filterByCategory(string $category): self
    {
        $this->benchmarks = $this->benchmarks->filter(function ($benchmark) use ($category) {
            return $benchmark['options']['category'] === $category;
        });

        return $this;
    }

    /**
     * Filter benchmarks by tags
     */
    public function filterByTags(array $tags): self
    {
        $this->benchmarks = $this->benchmarks->filter(function ($benchmark) use ($tags) {
            return !empty(array_intersect($benchmark['options']['tags'], $tags));
        });

        return $this;
    }

    /**
     * Get all benchmarks
     */
    public function getBenchmarks(): Collection
    {
        return $this->benchmarks;
    }

    /**
     * Get benchmark results
     */
    public function getResults(): array
    {
        return $this->results;
    }

    /**
     * Export suite results to JSON
     */
    public function exportResults(): string
    {
        return json_encode([
            'suite_execution' => [
                'config' => $this->suiteConfig,
                'benchmarks' => $this->benchmarks->toArray(),
                'results' => $this->results,
                'exported_at' => now(),
            ]
        ], JSON_PRETTY_PRINT);
    }

    /**
     * Load predefined benchmark suites
     */
    public static function loadSuite(string $suiteName): self
    {
        $suite = new self(['name' => $suiteName]);

        switch ($suiteName) {
            case 'full':
                $suite->addDatabaseBenchmarks()
                      ->addCacheBenchmarks()
                      ->addApiBenchmarks()
                      ->addBusinessLogicBenchmarks();
                break;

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

            default:
                throw new \InvalidArgumentException("Unknown suite: {$suiteName}");
        }

        return $suite;
    }
}