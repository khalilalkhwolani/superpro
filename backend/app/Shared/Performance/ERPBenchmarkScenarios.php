<?php

namespace App\Shared\Performance;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Collection;

/**
 * ERP-specific benchmark scenarios for comprehensive performance testing
 */
class ERPBenchmarkScenarios
{
    /**
     * Get all available benchmark scenarios
     */
    public static function getAllScenarios(): array
    {
        return [
            // Database scenarios
            'database_user_queries' => self::databaseUserQueries(),
            'database_inventory_queries' => self::databaseInventoryQueries(),
            'database_sales_queries' => self::databaseSalesQueries(),
            'database_complex_joins' => self::databaseComplexJoins(),

            // Cache scenarios
            'cache_user_sessions' => self::cacheUserSessions(),
            'cache_product_catalog' => self::cacheProductCatalog(),
            'cache_dashboard_metrics' => self::cacheDashboardMetrics(),

            // Business logic scenarios
            'business_sales_invoice_calculation' => self::businessSalesInvoiceCalculation(),
            'business_inventory_adjustment' => self::businessInventoryAdjustment(),
            'business_financial_reporting' => self::businessFinancialReporting(),

            // API scenarios
            'api_user_authentication' => self::apiUserAuthentication(),
            'api_product_search' => self::apiProductSearch(),
            'api_sales_order_creation' => self::apiSalesOrderCreation(),

            // Integration scenarios
            'integration_order_to_invoice' => self::integrationOrderToInvoice(),
            'integration_inventory_sync' => self::integrationInventorySync(),
        ];
    }

    /**
     * Database user queries scenario
     */
    public static function databaseUserQueries(): array
    {
        return [
            'name' => 'database_user_queries',
            'description' => 'Test user-related database query performance',
            'category' => 'database',
            'test' => function() {
                // Simple user lookup
                $user = DB::table('users')->where('id', rand(1, 1000))->first();

                // User with roles and permissions
                $userWithRelations = DB::table('users')
                    ->join('user_roles', 'users.id', '=', 'user_roles.user_id')
                    ->join('roles', 'user_roles.role_id', '=', 'roles.id')
                    ->join('role_permissions', 'roles.id', '=', 'role_permissions.role_id')
                    ->join('permissions', 'role_permissions.permission_id', '=', 'permissions.id')
                    ->where('users.id', rand(1, 100))
                    ->select('users.*', 'roles.name as role_name', 'permissions.name as permission_name')
                    ->get();

                // User search
                $searchResults = DB::table('users')
                    ->where('email', 'like', 'user' . rand(1, 100) . '%')
                    ->orWhere('name', 'like', 'User ' . rand(1, 100) . '%')
                    ->limit(10)
                    ->get();

                return [
                    'user_found' => !is_null($user),
                    'relations_loaded' => $userWithRelations->count(),
                    'search_results' => $searchResults->count(),
                ];
            },
            'iterations' => 100,
            'warmup_iterations' => 10,
        ];
    }

    /**
     * Database inventory queries scenario
     */
    public static function databaseInventoryQueries(): array
    {
        return [
            'name' => 'database_inventory_queries',
            'description' => 'Test inventory-related database query performance',
            'category' => 'database',
            'test' => function() {
                // Product lookup with inventory
                $product = DB::table('products')
                    ->join('inventory', 'products.id', '=', 'inventory.product_id')
                    ->where('products.id', rand(1, 500))
                    ->select('products.*', 'inventory.quantity', 'inventory.warehouse_id')
                    ->first();

                // Low stock products
                $lowStock = DB::table('inventory')
                    ->join('products', 'inventory.product_id', '=', 'products.id')
                    ->where('inventory.quantity', '<', 10)
                    ->where('inventory.quantity', '>', 0)
                    ->select('products.name', 'inventory.quantity', 'inventory.warehouse_id')
                    ->limit(20)
                    ->get();

                // Inventory movements for period
                $movements = DB::table('inventory_movements')
                    ->where('created_at', '>=', now()->subDays(30))
                    ->where('product_id', rand(1, 500))
                    ->orderBy('created_at', 'desc')
                    ->limit(50)
                    ->get();

                return [
                    'product_found' => !is_null($product),
                    'low_stock_count' => $lowStock->count(),
                    'movements_count' => $movements->count(),
                ];
            },
            'iterations' => 50,
            'warmup_iterations' => 5,
        ];
    }

    /**
     * Database sales queries scenario
     */
    public static function databaseSalesQueries(): array
    {
        return [
            'name' => 'database_sales_queries',
            'description' => 'Test sales-related database query performance',
            'category' => 'database',
            'test' => function() {
                // Recent sales invoices
                $recentInvoices = DB::table('sales_invoices')
                    ->join('customers', 'sales_invoices.customer_id', '=', 'customers.id')
                    ->where('sales_invoices.created_at', '>=', now()->subDays(7))
                    ->select('sales_invoices.*', 'customers.name as customer_name')
                    ->orderBy('sales_invoices.created_at', 'desc')
                    ->limit(25)
                    ->get();

                // Top selling products
                $topProducts = DB::table('sales_invoice_items')
                    ->join('products', 'sales_invoice_items.product_id', '=', 'products.id')
                    ->select('products.name', DB::raw('SUM(sales_invoice_items.quantity) as total_sold'))
                    ->where('sales_invoice_items.created_at', '>=', now()->subMonth())
                    ->groupBy('products.id', 'products.name')
                    ->orderBy('total_sold', 'desc')
                    ->limit(10)
                    ->get();

                // Customer sales summary
                $customerSales = DB::table('sales_invoices')
                    ->select('customer_id', DB::raw('COUNT(*) as invoice_count'), DB::raw('SUM(grand_total) as total_sales'))
                    ->where('created_at', '>=', now()->subMonth())
                    ->groupBy('customer_id')
                    ->orderBy('total_sales', 'desc')
                    ->limit(15)
                    ->get();

                return [
                    'recent_invoices' => $recentInvoices->count(),
                    'top_products' => $topProducts->count(),
                    'customer_summaries' => $customerSales->count(),
                ];
            },
            'iterations' => 30,
            'warmup_iterations' => 3,
        ];
    }

    /**
     * Complex database joins scenario
     */
    public static function databaseComplexJoins(): array
    {
        return [
            'name' => 'database_complex_joins',
            'description' => 'Test complex multi-table join performance',
            'category' => 'database',
            'test' => function() {
                // Complex sales analytics query
                $salesAnalytics = DB::table('sales_invoices')
                    ->join('sales_invoice_items', 'sales_invoices.id', '=', 'sales_invoice_items.sales_invoice_id')
                    ->join('products', 'sales_invoice_items.product_id', '=', 'products.id')
                    ->join('customers', 'sales_invoices.customer_id', '=', 'customers.id')
                    ->join('users', 'sales_invoices.created_by', '=', 'users.id')
                    ->leftJoin('inventory', function($join) {
                        $join->on('products.id', '=', 'inventory.product_id')
                             ->on('sales_invoices.warehouse_id', '=', 'inventory.warehouse_id');
                    })
                    ->where('sales_invoices.created_at', '>=', now()->subDays(30))
                    ->select(
                        'sales_invoices.invoice_number',
                        'customers.name as customer_name',
                        'products.name as product_name',
                        'sales_invoice_items.quantity',
                        'sales_invoice_items.unit_price',
                        'sales_invoice_items.total_price',
                        'inventory.quantity as stock_quantity',
                        'users.name as created_by_name',
                        'sales_invoices.created_at'
                    )
                    ->orderBy('sales_invoices.created_at', 'desc')
                    ->limit(100)
                    ->get();

                return [
                    'complex_query_results' => $salesAnalytics->count(),
                    'total_value' => $salesAnalytics->sum('total_price'),
                ];
            },
            'iterations' => 20,
            'warmup_iterations' => 2,
        ];
    }

    /**
     * Cache user sessions scenario
     */
    public static function cacheUserSessions(): array
    {
        return [
            'name' => 'cache_user_sessions',
            'description' => 'Test user session caching performance',
            'category' => 'cache',
            'test' => function() {
                $sessionId = 'session_' . rand(1, 1000);

                // Cache user session data
                $sessionData = [
                    'user_id' => rand(1, 1000),
                    'ip_address' => '192.168.1.' . rand(1, 255),
                    'user_agent' => 'Benchmark/1.0',
                    'last_activity' => now(),
                    'permissions' => ['read', 'write', 'delete'],
                ];

                Cache::put($sessionId, $sessionData, 3600);

                // Retrieve session data
                $retrieved = Cache::get($sessionId);

                // Update session activity
                $sessionData['last_activity'] = now();
                Cache::put($sessionId, $sessionData, 3600);

                // Check multiple sessions
                $sessionKeys = [];
                for ($i = 0; $i < 10; $i++) {
                    $key = 'session_' . rand(1, 1000);
                    $sessionKeys[] = $key;
                    Cache::put($key, ['user_id' => rand(1, 1000)], 3600);
                }

                $retrievedMultiple = Cache::many($sessionKeys);

                return [
                    'session_stored' => !is_null($retrieved),
                    'session_updated' => $retrieved['last_activity'] != $sessionData['last_activity'],
                    'multiple_sessions_retrieved' => count($retrievedMultiple),
                ];
            },
            'iterations' => 200,
            'warmup_iterations' => 20,
        ];
    }

    /**
     * Cache product catalog scenario
     */
    public static function cacheProductCatalog(): array
    {
        return [
            'name' => 'cache_product_catalog',
            'description' => 'Test product catalog caching performance',
            'category' => 'cache',
            'test' => function() {
                $categoryId = rand(1, 10);
                $cacheKey = "product_catalog_category_{$categoryId}";

                // Simulate product catalog data
                $catalogData = [];
                for ($i = 0; $i < 50; $i++) {
                    $catalogData[] = [
                        'id' => $i + 1,
                        'name' => "Product " . ($i + 1),
                        'price' => rand(10, 1000),
                        'category_id' => $categoryId,
                        'in_stock' => rand(0, 1),
                        'image_url' => "https://example.com/product_{$i}.jpg",
                    ];
                }

                // Cache catalog data
                Cache::put($cacheKey, $catalogData, 3600);

                // Retrieve and filter cached data
                $cachedCatalog = Cache::get($cacheKey);
                $inStockProducts = array_filter($cachedCatalog, fn($p) => $p['in_stock']);
                $priceRange = array_filter($cachedCatalog, fn($p) => $p['price'] >= 100 && $p['price'] <= 500);

                // Cache individual product details
                $productId = rand(1, 50);
                $productKey = "product_detail_{$productId}";
                $productDetail = $catalogData[$productId - 1] ?? null;

                if ($productDetail) {
                    $productDetail['description'] = str_repeat('Product description text. ', 20);
                    $productDetail['specifications'] = [
                        'weight' => rand(100, 5000) . 'g',
                        'dimensions' => rand(10, 100) . 'x' . rand(10, 100) . 'x' . rand(10, 100) . 'x' . rand(10, 100) . 'cm',
                        'material' => ['Plastic', 'Metal', 'Wood'][rand(0, 2)],
                    ];

                    Cache::put($productKey, $productDetail, 3600);
                    $retrievedProduct = Cache::get($productKey);
                }

                return [
                    'catalog_cached' => count($cachedCatalog) === 50,
                    'in_stock_filtered' => count($inStockProducts),
                    'price_range_filtered' => count($priceRange),
                    'product_detail_cached' => isset($retrievedProduct),
                ];
            },
            'iterations' => 100,
            'warmup_iterations' => 10,
        ];
    }

    /**
     * Cache dashboard metrics scenario
     */
    public static function cacheDashboardMetrics(): array
    {
        return [
            'name' => 'cache_dashboard_metrics',
            'description' => 'Test dashboard metrics caching performance',
            'category' => 'cache',
            'test' => function() {
                $dashboardKey = 'dashboard_metrics_' . rand(1, 10);

                // Simulate dashboard metrics data
                $metricsData = [
                    'total_sales' => rand(10000, 100000),
                    'total_orders' => rand(100, 1000),
                    'total_customers' => rand(50, 500),
                    'average_order_value' => rand(100, 1000),
                    'top_products' => [],
                    'sales_by_month' => [],
                    'inventory_levels' => [],
                    'recent_activities' => [],
                ];

                // Generate top products
                for ($i = 0; $i < 10; $i++) {
                    $metricsData['top_products'][] = [
                        'product_id' => $i + 1,
                        'product_name' => "Product " . ($i + 1),
                        'sales_count' => rand(10, 100),
                        'revenue' => rand(1000, 10000),
                    ];
                }

                // Generate sales by month
                for ($i = 0; $i < 12; $i++) {
                    $metricsData['sales_by_month'][] = [
                        'month' => date('M', strtotime("-{$i} months")),
                        'sales' => rand(5000, 20000),
                        'orders' => rand(50, 200),
                    ];
                }

                // Generate inventory levels
                for ($i = 0; $i < 20; $i++) {
                    $metricsData['inventory_levels'][] = [
                        'product_id' => $i + 1,
                        'product_name' => "Product " . ($i + 1),
                        'current_stock' => rand(0, 1000),
                        'reorder_point' => rand(10, 100),
                        'status' => rand(0, 1) ? 'in_stock' : 'low_stock',
                    ];
                }

                // Generate recent activities
                for ($i = 0; $i < 15; $i++) {
                    $metricsData['recent_activities'][] = [
                        'id' => $i + 1,
                        'type' => ['order', 'payment', 'inventory_adjustment'][rand(0, 2)],
                        'description' => "Activity description " . ($i + 1),
                        'timestamp' => now()->subMinutes(rand(1, 1440)),
                        'user' => 'User ' . rand(1, 50),
                    ];
                }

                // Cache dashboard metrics
                Cache::put($dashboardKey, $metricsData, 1800); // 30 minutes

                // Retrieve cached metrics
                $cachedMetrics = Cache::get($dashboardKey);

                // Simulate dashboard filtering/processing
                $lowStockItems = array_filter($cachedMetrics['inventory_levels'], fn($item) => $item['status'] === 'low_stock');
                $recentOrders = array_filter($cachedMetrics['recent_activities'], fn($activity) => $activity['type'] === 'order');
                $topRevenueProduct = collect($cachedMetrics['top_products'])->sortByDesc('revenue')->first();

                // Cache filtered results
                $filteredKey = $dashboardKey . '_filtered';
                $filteredData = [
                    'low_stock_count' => count($lowStockItems),
                    'recent_orders_count' => count($recentOrders),
                    'top_product' => $topRevenueProduct,
                    'total_revenue' => array_sum(array_column($cachedMetrics['sales_by_month'], 'sales')),
                ];

                Cache::put($filteredKey, $filteredData, 1800);
                $retrievedFiltered = Cache::get($filteredKey);

                return [
                    'metrics_cached' => !is_null($cachedMetrics),
                    'metrics_size' => strlen(json_encode($cachedMetrics)),
                    'low_stock_items' => count($lowStockItems),
                    'recent_orders' => count($recentOrders),
                    'filtered_data_cached' => !is_null($retrievedFiltered),
                    'cache_operations' => 3, // put main, put filtered, get filtered
                ];
            },
            'iterations' => 50,
            'warmup_iterations' => 5,
        ];
    }

    /**
     * Business logic sales invoice calculation scenario
     */
    public static function businessSalesInvoiceCalculation(): array
    {
        return [
            'name' => 'business_sales_invoice_calculation',
            'description' => 'Test sales invoice calculation business logic performance',
            'category' => 'business_logic',
            'test' => function() {
                // Simulate invoice calculation logic
                $items = [];
                $subtotal = 0;

                for ($i = 0; $i < rand(5, 20); $i++) {
                    $quantity = rand(1, 10);
                    $unitPrice = rand(10, 1000);
                    $discountPercent = rand(0, 15);
                    $taxRate = 15; // 15%

                    $lineTotal = $quantity * $unitPrice;
                    $discountAmount = $lineTotal * ($discountPercent / 100);
                    $taxableAmount = $lineTotal - $discountAmount;
                    $taxAmount = $taxableAmount * ($taxRate / 100);
                    $finalTotal = $taxableAmount + $taxAmount;

                    $items[] = [
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'discount_percent' => $discountPercent,
                        'tax_rate' => $taxRate,
                        'line_total' => $lineTotal,
                        'discount_amount' => $discountAmount,
                        'tax_amount' => $taxAmount,
                        'final_total' => $finalTotal,
                    ];

                    $subtotal += $finalTotal;
                }

                // Apply invoice-level discount
                $invoiceDiscountPercent = rand(0, 10);
                $invoiceDiscount = $subtotal * ($invoiceDiscountPercent / 100);
                $finalTotal = $subtotal - $invoiceDiscount;

                // Calculate payment terms
                $dueDate = now()->addDays(rand(7, 60));
                $paymentTerms = [
                    'net_30' => $dueDate->format('Y-m-d'),
                    'early_payment_discount' => rand(1, 5) . '% if paid within ' . rand(7, 14) . ' days',
                ];

                return [
                    'item_count' => count($items),
                    'subtotal' => round($subtotal, 2),
                    'invoice_discount_percent' => $invoiceDiscountPercent,
                    'final_total' => round($finalTotal, 2),
                    'payment_terms' => $paymentTerms,
                    'calculation_complexity' => count($items) * 4, // 4 calculations per item
                ];
            },
            'iterations' => 500,
            'warmup_iterations' => 50,
        ];
    }

    /**
     * Business logic financial reporting scenario
     */
    public static function businessFinancialReporting(): array
    {
        return [
            'name' => 'business_financial_reporting',
            'description' => 'Test financial reporting business logic performance',
            'category' => 'business_logic',
            'test' => function() {
                // Simulate financial report generation
                $reportPeriod = [
                    'start_date' => now()->subMonth(),
                    'end_date' => now(),
                ];

                // Income statement calculations
                $revenue = rand(100000, 500000);
                $cogs = $revenue * (rand(40, 60) / 100);
                $grossProfit = $revenue - $cogs;
                $operatingExpenses = $revenue * (rand(20, 30) / 100);
                $netIncome = $grossProfit - $operatingExpenses;

                // Balance sheet calculations
                $assets = rand(500000, 1000000);
                $liabilities = $assets * (rand(30, 50) / 100);
                $equity = $assets - $liabilities;

                // Cash flow calculations
                $operatingCashFlow = $netIncome + rand(10000, 50000);
                $investingCashFlow = -rand(20000, 80000);
                $financingCashFlow = rand(-30000, 30000);
                $netCashFlow = $operatingCashFlow + $investingCashFlow + $financingCashFlow;

                // Financial ratios
                $currentRatio = $assets / $liabilities;
                $profitMargin = ($netIncome / $revenue) * 100;
                $returnOnEquity = ($netIncome / $equity) * 100;

                return [
                    'revenue' => round($revenue, 2),
                    'net_income' => round($netIncome, 2),
                    'total_assets' => round($assets, 2),
                    'total_equity' => round($equity, 2),
                    'net_cash_flow' => round($netCashFlow, 2),
                    'current_ratio' => round($currentRatio, 2),
                    'profit_margin' => round($profitMargin, 2),
                    'return_on_equity' => round($returnOnEquity, 2),
                    'calculations_performed' => 15,
                ];
            },
            'iterations' => 100,
            'warmup_iterations' => 10,
        ];
    }

    /**
     * Business logic inventory adjustment scenario
     */
    public static function businessInventoryAdjustment(): array
    {
        return [
            'name' => 'business_inventory_adjustment',
            'description' => 'Test inventory adjustment business logic performance',
            'category' => 'business_logic',
            'test' => function() {
                // Simulate inventory adjustment logic
                $productId = rand(1, 500);
                $warehouseId = rand(1, 5);
                $adjustmentType = ['addition', 'reduction', 'correction'][rand(0, 2)];
                $quantity = rand(-50, 50);

                // Current stock simulation
                $currentStock = rand(0, 1000);
                $newStock = $currentStock + $quantity;

                // Business rules validation
                $validationResults = [
                    'sufficient_stock' => $adjustmentType === 'reduction' ? $currentStock >= abs($quantity) : true,
                    'reasonable_quantity' => abs($quantity) <= 1000,
                    'warehouse_exists' => true, // Assume valid
                    'product_exists' => true,   // Assume valid
                ];

                // Cost calculation (if reduction, calculate COGS)
                $unitCost = rand(10, 500);
                $totalCost = $quantity * $unitCost;

                // Update stock levels
                $updatedStock = $currentStock + $quantity;

                // Generate adjustment reference
                $reference = strtoupper($adjustmentType) . '-' . date('Ymd') . '-' . rand(1000, 9999);

                // Audit trail
                $auditEntry = [
                    'timestamp' => now(),
                    'user_id' => rand(1, 100),
                    'action' => 'inventory_adjustment',
                    'product_id' => $productId,
                    'warehouse_id' => $warehouseId,
                    'adjustment_type' => $adjustmentType,
                    'quantity' => $quantity,
                    'previous_stock' => $currentStock,
                    'new_stock' => $updatedStock,
                    'reference' => $reference,
                ];

                return [
                    'adjustment_processed' => $validationResults['sufficient_stock'] && $validationResults['reasonable_quantity'],
                    'product_id' => $productId,
                    'warehouse_id' => $warehouseId,
                    'adjustment_type' => $adjustmentType,
                    'quantity' => $quantity,
                    'previous_stock' => $currentStock,
                    'new_stock' => $updatedStock,
                    'total_cost_impact' => round($totalCost, 2),
                    'reference' => $reference,
                    'audit_logged' => true,
                    'validation_checks' => array_sum(array_map(fn($v) => $v ? 1 : 0, $validationResults)),
                ];
            },
            'iterations' => 300,
            'warmup_iterations' => 30,
        ];
    }

    /**
     * API product search scenario
     */
    public static function apiProductSearch(): array
    {
        return [
            'name' => 'api_product_search',
            'description' => 'Test product search API performance',
            'category' => 'api',
            'test' => function() {
                // Simulate product search logic
                $searchTerm = 'Product ' . rand(1, 100);
                $filters = [
                    'category_id' => rand(1, 10),
                    'min_price' => rand(10, 100),
                    'max_price' => rand(200, 1000),
                    'in_stock' => true,
                ];

                // Simulate search results
                $results = [];
                $resultCount = rand(5, 25);

                for ($i = 0; $i < $resultCount; $i++) {
                    $results[] = [
                        'id' => rand(1, 1000),
                        'name' => "Product " . rand(1, 1000),
                        'sku' => 'SKU-' . rand(10000, 99999),
                        'price' => rand($filters['min_price'], $filters['max_price']),
                        'category_id' => $filters['category_id'],
                        'in_stock' => true,
                        'stock_quantity' => rand(0, 100),
                        'description' => str_repeat('Product description. ', 10),
                        'image_url' => 'https://example.com/product.jpg',
                        'rating' => rand(30, 50) / 10,
                        'reviews_count' => rand(0, 100),
                    ];
                }

                // Apply sorting
                usort($results, function($a, $b) {
                    return $b['rating'] <=> $a['rating'];
                });

                // Apply pagination
                $page = 1;
                $perPage = 10;
                $paginatedResults = array_slice($results, ($page - 1) * $perPage, $perPage);

                return [
                    'search_term' => $searchTerm,
                    'total_results' => count($results),
                    'paginated_results' => count($paginatedResults),
                    'filters_applied' => count($filters),
                    'search_executed' => true,
                ];
            },
            'iterations' => 150,
            'warmup_iterations' => 15,
        ];
    }

    /**
     * API sales order creation scenario
     */
    public static function apiSalesOrderCreation(): array
    {
        return [
            'name' => 'api_sales_order_creation',
            'description' => 'Test sales order creation API performance',
            'category' => 'api',
            'test' => function() {
                // Simulate order creation
                $customerId = rand(1, 500);
                $items = [];
                $subtotal = 0;

                for ($i = 0; $i < rand(2, 8); $i++) {
                    $quantity = rand(1, 5);
                    $unitPrice = rand(50, 500);
                    $total = $quantity * $unitPrice;

                    $items[] = [
                        'product_id' => rand(1, 500),
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'total' => $total,
                    ];

                    $subtotal += $total;
                }

                $taxAmount = $subtotal * 0.15;
                $grandTotal = $subtotal + $taxAmount;

                $order = [
                    'order_number' => 'ORD-' . date('Ymd') . '-' . rand(1000, 9999),
                    'customer_id' => $customerId,
                    'order_date' => now(),
                    'items' => $items,
                    'subtotal' => $subtotal,
                    'tax_amount' => $taxAmount,
                    'grand_total' => $grandTotal,
                    'status' => 'pending',
                ];

                return [
                    'order_created' => true,
                    'order_number' => $order['order_number'],
                    'item_count' => count($items),
                    'grand_total' => round($grandTotal, 2),
                    'validation_passed' => true,
                ];
            },
            'iterations' => 100,
            'warmup_iterations' => 10,
        ];
    }

    /**
     * Integration inventory sync scenario
     */
    public static function integrationInventorySync(): array
    {
        return [
            'name' => 'integration_inventory_sync',
            'description' => 'Test inventory synchronization integration performance',
            'category' => 'integration',
            'test' => function() {
                // Simulate inventory sync from multiple sources
                $warehouseCount = rand(3, 5);
                $productCount = rand(50, 100);
                $syncedItems = 0;
                $conflicts = 0;

                for ($w = 0; $w < $warehouseCount; $w++) {
                    for ($p = 0; $p < $productCount; $p++) {
                        $currentStock = rand(0, 1000);
                        $incomingStock = rand(0, 1000);

                        // Check for conflicts
                        if (abs($currentStock - $incomingStock) > 100) {
                            $conflicts++;
                        }

                        // Sync inventory
                        $syncedItems++;
                    }
                }

                return [
                    'warehouses_synced' => $warehouseCount,
                    'products_synced' => $productCount,
                    'total_items_synced' => $syncedItems,
                    'conflicts_detected' => $conflicts,
                    'sync_successful' => true,
                ];
            },
            'iterations' => 30,
            'warmup_iterations' => 3,
        ];
    }

    /**
     * API user authentication scenario
     */
    public static function apiUserAuthentication(): array
    {
        return [
            'name' => 'api_user_authentication',
            'description' => 'Test user authentication API performance',
            'category' => 'api',
            'test' => function() {
                // Simulate authentication logic
                $email = 'user' . rand(1, 1000) . '@example.com';
                $password = 'password123'; // In real scenario, this would be hashed

                // User lookup simulation
                $user = [
                    'id' => rand(1, 1000),
                    'email' => $email,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                    'is_active' => true,
                    'email_verified' => true,
                ];

                // Password verification
                $passwordValid = password_verify($password, $user['password_hash']);

                if ($passwordValid && $user['is_active']) {
                    // Generate JWT-like token (simplified)
                    $tokenPayload = [
                        'user_id' => $user['id'],
                        'email' => $user['email'],
                        'iat' => time(),
                        'exp' => time() + 3600,
                        'permissions' => ['read', 'write'],
                    ];

                    $token = base64_encode(json_encode($tokenPayload));

                    // Cache user permissions
                    Cache::put("user_permissions_{$user['id']}", ['read', 'write', 'delete'], 3600);

                    return [
                        'authenticated' => true,
                        'user_id' => $user['id'],
                        'token_generated' => strlen($token) > 0,
                        'permissions_cached' => true,
                        'session_created' => true,
                    ];
                }

                return [
                    'authenticated' => false,
                    'error' => 'Invalid credentials',
                ];
            },
            'iterations' => 200,
            'warmup_iterations' => 20,
        ];
    }

    /**
     * Integration order to invoice scenario
     */
    public static function integrationOrderToInvoice(): array
    {
        return [
            'name' => 'integration_order_to_invoice',
            'description' => 'Test order to invoice integration performance',
            'category' => 'integration',
            'test' => function() {
                // Simulate order processing to invoice generation
                $orderId = rand(1000, 9999);
                $customerId = rand(1, 500);

                // Step 1: Validate order
                $order = [
                    'id' => $orderId,
                    'customer_id' => $customerId,
                    'status' => 'confirmed',
                    'items' => [],
                    'total_amount' => 0,
                ];

                for ($i = 0; $i < rand(3, 10); $i++) {
                    $item = [
                        'product_id' => rand(1, 500),
                        'quantity' => rand(1, 5),
                        'unit_price' => rand(50, 500),
                        'discount' => rand(0, 10),
                    ];
                    $item['total'] = $item['quantity'] * $item['unit_price'] * (1 - $item['discount'] / 100);
                    $order['items'][] = $item;
                    $order['total_amount'] += $item['total'];
                }

                // Step 2: Check inventory availability
                $inventoryChecks = [];
                foreach ($order['items'] as $item) {
                    $available = rand(0, 100) >= $item['quantity']; // 90% success rate
                    $inventoryChecks[] = [
                        'product_id' => $item['product_id'],
                        'requested' => $item['quantity'],
                        'available' => rand($item['quantity'], $item['quantity'] + 50),
                        'sufficient' => $available,
                    ];
                }

                $allItemsAvailable = collect($inventoryChecks)->every('sufficient');

                if ($allItemsAvailable) {
                    // Step 3: Generate invoice
                    $invoiceNumber = 'INV-' . date('Y') . '-' . str_pad($orderId, 6, '0', STR_PAD_LEFT);

                    $invoice = [
                        'invoice_number' => $invoiceNumber,
                        'order_id' => $orderId,
                        'customer_id' => $customerId,
                        'invoice_date' => now(),
                        'due_date' => now()->addDays(30),
                        'items' => $order['items'],
                        'subtotal' => $order['total_amount'],
                        'tax_rate' => 15,
                        'tax_amount' => $order['total_amount'] * 0.15,
                        'total_amount' => $order['total_amount'] * 1.15,
                        'status' => 'issued',
                    ];

                    // Step 4: Update inventory
                    $inventoryUpdates = [];
                    foreach ($order['items'] as $item) {
                        $inventoryUpdates[] = [
                            'product_id' => $item['product_id'],
                            'quantity_change' => -$item['quantity'],
                            'reason' => 'order_fulfillment',
                            'reference' => $invoiceNumber,
                        ];
                    }

                    // Step 5: Create accounting entries
                    $accountingEntries = [
                        [
                            'account' => 'revenue',
                            'debit' => 0,
                            'credit' => $invoice['total_amount'],
                            'description' => "Revenue from invoice {$invoiceNumber}",
                        ],
                        [
                            'account' => 'accounts_receivable',
                            'debit' => $invoice['total_amount'],
                            'credit' => 0,
                            'description' => "Accounts receivable from invoice {$invoiceNumber}",
                        ],
                    ];

                    return [
                        'order_processed' => true,
                        'invoice_generated' => true,
                        'inventory_updated' => count($inventoryUpdates),
                        'accounting_entries_created' => count($accountingEntries),
                        'integration_steps_completed' => 5,
                        'total_processing_time_simulated' => rand(100, 500), // ms
                    ];
                }

                return [
                    'order_processed' => false,
                    'error' => 'Insufficient inventory',
                    'failed_items' => collect($inventoryChecks)->where('sufficient', false)->count(),
                ];
            },
            'iterations' => 50,
            'warmup_iterations' => 5,
        ];
    }

    /**
     * Get scenario by name
     */
    public static function getScenario(string $name): ?array
    {
        $scenarios = self::getAllScenarios();
        return $scenarios[$name] ?? null;
    }

    /**
     * Get scenarios by category
     */
    public static function getScenariosByCategory(string $category): array
    {
        return array_filter(self::getAllScenarios(), function ($scenario) use ($category) {
            return $scenario['category'] === $category;
        });
    }

    /**
     * Get scenario names
     */
    public static function getScenarioNames(): array
    {
        return array_keys(self::getAllScenarios());
    }

    /**
     * Get categories
     */
    public static function getCategories(): array
    {
        $scenarios = self::getAllScenarios();
        return array_unique(array_column($scenarios, 'category'));
    }
}