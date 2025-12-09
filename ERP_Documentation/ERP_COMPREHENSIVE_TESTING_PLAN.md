# ERP Comprehensive Testing Plan

## Overview

This document outlines a comprehensive testing strategy for the ERP system following Domain-Driven Design (DDD) principles. The plan covers all testing levels from unit tests to security testing, with special focus on the implemented domain improvements including event-driven architecture, bounded contexts, and performance optimizations.

## System Architecture Context

### Bounded Contexts
- **Sales Context**: SalesInvoice, SalesOrder, Customer, Promotion, Coupon, MarketingCampaign
- **Purchasing Context**: PurchaseOrder, PurchaseInvoice, Supplier, GoodsReceipt
- **Inventory Context**: Product, Inventory, Warehouse, StockAdjustment, InventoryMovement
- **Accounting Context**: JournalEntry, ChartOfAccount, AccountingPeriod, AccountBalance
- **Finance Context**: Budget, CashFlow, FinancialReport, Forecast
- **Human Resources Context**: Employee, Department, Position, Payroll, Attendance

### Key Domain Improvements
- Aggregate Roots with business invariants
- Value Objects (Money, Quantity)
- Domain Events and cross-context communication
- Event-driven architecture with queues
- Performance optimizations and indexing
- API versioning support

## 1. Unit Tests

### Target Components
- **Aggregate Roots**: Business logic validation, state transitions, domain events
- **Value Objects**: Immutability, business operations, validation
- **Domain Services**: Complex business logic, multi-aggregate operations
- **Controllers**: Request validation, response formatting, error handling
- **Repositories**: Data access patterns, query specifications

### Testing Tools & Packages
```json
{
  "require-dev": {
    "phpunit/phpunit": "^11.5.3",
    "mockery/mockery": "^1.6",
    "fakerphp/faker": "^1.23",
    "phpunit/php-code-coverage": "^11.0"
  }
}
```

### Test Structure
```
tests/Unit/
├── Domains/
│   ├── Sales/
│   │   ├── Models/
│   │   │   ├── SalesInvoiceTest.php
│   │   │   ├── CustomerTest.php
│   │   │   └── PromotionTest.php
│   │   ├── ValueObjects/
│   │   │   ├── MoneyTest.php
│   │   │   └── QuantityTest.php
│   │   ├── Services/
│   │   │   └── PricingServiceTest.php
│   │   └── Events/
│   │       └── SalesInvoiceCreatedTest.php
│   ├── Accounting/
│   │   ├── Models/
│   │   │   ├── JournalEntryTest.php
│   │   │   └── ChartOfAccountTest.php
│   │   └── ValueObjects/
│   │       └── AccountCodeTest.php
│   └── [Other Domains...]
├── Http/
│   └── Controllers/
│       └── Api/
│           └── SalesControllerTest.php
└── Shared/
    ├── Infrastructure/
    │   └── CacheableRepositoryTest.php
    └── Performance/
        └── PerformanceMonitorTest.php
```

### Example: SalesInvoice Aggregate Root Test
```php
<?php

namespace Tests\Unit\Domains\Sales\Models;

use App\Domains\Sales\Models\SalesInvoice;
use App\Domains\Sales\ValueObjects\Money;
use App\Domains\Sales\Events\SalesInvoiceCreated;
use Tests\TestCase;

class SalesInvoiceTest extends TestCase
{
    public function test_can_create_sales_invoice()
    {
        $customerId = 1;
        $invoice = SalesInvoice::create($customerId, 'INV-001');

        $this->assertEquals($customerId, $invoice->customer_id);
        $this->assertEquals('INV-001', $invoice->invoice_number);
        $this->assertEquals(SalesInvoice::STATUS_DRAFT, $invoice->status);
    }

    public function test_business_invariant_total_must_be_positive()
    {
        $this->expectException(\DomainException::class);

        $invoice = SalesInvoice::create(1, 'INV-001');
        $invoice->addItem('Product A', new Money(0, 'SAR'), 1);
    }

    public function test_domain_event_raised_on_creation()
    {
        $invoice = SalesInvoice::create(1, 'INV-001');

        $events = $invoice->releaseEvents();
        $this->assertCount(1, $events);
        $this->assertInstanceOf(SalesInvoiceCreated::class, $events[0]);
    }

    public function test_cannot_cancel_paid_invoice()
    {
        $this->expectException(\DomainException::class);

        $invoice = SalesInvoice::create(1, 'INV-001');
        $invoice->markAsPaid();
        $invoice->cancel();
    }
}
```

### Example: Money Value Object Test
```php
<?php

namespace Tests\Unit\Domains\Sales\ValueObjects;

use App\Domains\Sales\ValueObjects\Money;
use Tests\TestCase;

class MoneyTest extends TestCase
{
    public function test_money_is_immutable()
    {
        $money = new Money(100, 'SAR');
        $newMoney = $money->add(new Money(50, 'SAR'));

        $this->assertEquals(100, $money->amount);
        $this->assertEquals(150, $newMoney->amount);
    }

    public function test_cannot_add_different_currencies()
    {
        $this->expectException(\InvalidArgumentException::class);

        $sar = new Money(100, 'SAR');
        $usd = new Money(10, 'USD');
        $sar->add($usd);
    }

    public function test_apply_discount()
    {
        $money = new Money(200, 'SAR');
        $discounted = $money->applyDiscount(0.1); // 10% discount

        $this->assertEquals(180, $discounted->amount);
    }
}
```

## 2. Integration Tests

### Scope
- Cross-domain event communication
- API endpoints with full request/response cycle
- Database operations and transactions
- External service integrations
- Queue processing and async operations

### Testing Tools
```json
{
  "require-dev": {
    "laravel/dusk": "^8.0",  // For browser testing if needed
    "guzzlehttp/guzzle": "^7.8"  // For HTTP testing
  }
}
```

### Test Categories

#### Event Integration Tests
```php
<?php

namespace Tests\Integration\Events;

use App\Domains\Sales\Events\SalesInvoiceCreated;
use App\Domains\Accounting\Listeners\CreateJournalEntryOnSalesInvoiceCreation;
use App\Domains\Sales\Models\SalesInvoice;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class CrossDomainEventIntegrationTest extends TestCase
{
    public function test_sales_invoice_creation_triggers_journal_entry()
    {
        Event::fake();

        // Create sales invoice
        $invoice = SalesInvoice::create(1, 'INV-001');
        $invoice->addItem('Product A', new Money(1000, 'SAR'), 1);
        $invoice->save();

        // Assert event was fired
        Event::assertDispatched(SalesInvoiceCreated::class, function ($event) use ($invoice) {
            return $event->invoiceId === $invoice->id;
        });

        // Process the event (simulate queue processing)
        $listener = new CreateJournalEntryOnSalesInvoiceCreation();
        $event = new SalesInvoiceCreated($invoice->id, $invoice->total_amount);
        $listener->handle($event);

        // Assert journal entry was created
        $this->assertDatabaseHas('journal_entries', [
            'reference_type' => 'sales_invoice',
            'reference_id' => $invoice->id,
            'debit' => 1000,
            'credit' => 0
        ]);
    }
}
```

#### API Integration Tests
```php
<?php

namespace Tests\Integration\Api;

use App\Domains\Sales\Models\SalesInvoice;
use Tests\TestCase;

class SalesApiIntegrationTest extends TestCase
{
    public function test_create_sales_invoice_through_api()
    {
        $data = [
            'customer_id' => 1,
            'invoice_number' => 'INV-001',
            'items' => [
                [
                    'product_id' => 1,
                    'quantity' => 2,
                    'unit_price' => 500
                ]
            ]
        ];

        $response = $this->postJson('/api/sales/invoices', $data);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'data' => [
                        'id',
                        'invoice_number',
                        'total_amount',
                        'status'
                    ]
                ]);

        $this->assertDatabaseHas('sales_invoices', [
            'invoice_number' => 'INV-001',
            'customer_id' => 1
        ]);
    }

    public function test_cross_context_integration_sales_to_accounting()
    {
        // Create sales invoice
        $response = $this->postJson('/api/sales/invoices', [
            'customer_id' => 1,
            'invoice_number' => 'INV-001',
            'items' => [['product_id' => 1, 'quantity' => 1, 'unit_price' => 1000]]
        ]);

        $invoiceId = $response->json('data.id');

        // Process queue (simulate async processing)
        $this->artisan('queue:work --once');

        // Assert journal entry was created
        $this->assertDatabaseHas('journal_entries', [
            'reference_type' => 'sales_invoice',
            'reference_id' => $invoiceId
        ]);
    }
}
```

#### Queue Integration Tests
```php
<?php

namespace Tests\Integration\Queue;

use App\Jobs\GenerateFinancialReportJob;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class QueueIntegrationTest extends TestCase
{
    public function test_financial_report_job_processes_correctly()
    {
        Queue::fake();

        // Dispatch job
        GenerateFinancialReportJob::dispatch(1, '2024-01-01', '2024-01-31');

        // Assert job was pushed to queue
        Queue::assertPushed(GenerateFinancialReportJob::class, function ($job) {
            return $job->reportId === 1;
        });

        // Execute job
        $job = new GenerateFinancialReportJob(1, '2024-01-01', '2024-01-31');
        $job->handle();

        // Assert report was generated
        $this->assertDatabaseHas('financial_reports', [
            'id' => 1,
            'status' => 'completed'
        ]);
    }
}
```

## 3. E2E Tests

### Scope
- Complete business processes from start to finish
- API-only testing (no frontend interactions)
- Critical user journeys and workflows
- Data consistency across bounded contexts

### Core Business Processes to Test

#### Sales Process E2E
```php
<?php

namespace Tests\E2E;

use Tests\TestCase;

class SalesProcessTest extends TestCase
{
    public function test_complete_sales_process()
    {
        // 1. Create customer
        $customerResponse = $this->postJson('/api/sales/customers', [
            'name' => 'Test Customer',
            'email' => 'customer@test.com'
        ]);
        $customerId = $customerResponse->json('data.id');

        // 2. Create product
        $productResponse = $this->postJson('/api/inventory/products', [
            'name' => 'Test Product',
            'sku' => 'TEST-001',
            'price' => 1000
        ]);
        $productId = $productResponse->json('data.id');

        // 3. Add inventory
        $this->postJson('/api/inventory/stock-adjustments', [
            'product_id' => $productId,
            'quantity' => 100,
            'type' => 'initial'
        ]);

        // 4. Create sales invoice
        $invoiceResponse = $this->postJson('/api/sales/invoices', [
            'customer_id' => $customerId,
            'items' => [
                ['product_id' => $productId, 'quantity' => 2, 'unit_price' => 1000]
            ]
        ]);
        $invoiceId = $invoiceResponse->json('data.id');

        // 5. Confirm invoice
        $this->putJson("/api/sales/invoices/{$invoiceId}/confirm");

        // 6. Mark as paid
        $this->putJson("/api/sales/invoices/{$invoiceId}/pay", [
            'payment_method' => 'cash',
            'amount' => 2000
        ]);

        // 7. Process async operations
        $this->artisan('queue:work --stop-when-empty');

        // 8. Verify cross-context effects
        // Check inventory was reduced
        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => $productId,
            'quantity' => -2,
            'reference_type' => 'sales_invoice'
        ]);

        // Check journal entry was created
        $this->assertDatabaseHas('journal_entries', [
            'reference_type' => 'sales_invoice',
            'reference_id' => $invoiceId,
            'debit' => 2000
        ]);

        // Check customer balance updated
        $this->assertDatabaseHas('customers', [
            'id' => $customerId,
            'balance' => 0  // Paid in full
        ]);
    }
}
```

#### Purchase Process E2E
```php
<?php

namespace Tests\E2E;

use Tests\TestCase;

class PurchaseProcessTest extends TestCase
{
    public function test_complete_purchase_process()
    {
        // 1. Create supplier
        $supplierResponse = $this->postJson('/api/purchasing/suppliers', [
            'name' => 'Test Supplier',
            'email' => 'supplier@test.com'
        ]);
        $supplierId = $supplierResponse->json('data.id');

        // 2. Create purchase order
        $poResponse = $this->postJson('/api/purchasing/orders', [
            'supplier_id' => $supplierId,
            'items' => [
                ['product_id' => 1, 'quantity' => 50, 'unit_price' => 800]
            ]
        ]);
        $poId = $poResponse->json('data.id');

        // 3. Approve purchase order
        $this->putJson("/api/purchasing/orders/{$poId}/approve");

        // 4. Create purchase invoice
        $invoiceResponse = $this->postJson('/api/purchasing/invoices', [
            'purchase_order_id' => $poId,
            'invoice_number' => 'PINV-001',
            'items' => [
                ['product_id' => 1, 'quantity' => 50, 'unit_price' => 800]
            ]
        ]);
        $invoiceId = $invoiceResponse->json('data.id');

        // 5. Record goods receipt
        $this->postJson('/api/purchasing/goods-receipts', [
            'purchase_sales_invoice_id' => $invoiceId,
            'items' => [
                ['product_id' => 1, 'quantity' => 50, 'location' => 'WH-001']
            ]
        ]);

        // 6. Process async operations
        $this->artisan('queue:work --stop-when-empty');

        // 7. Verify cross-context effects
        // Check inventory was increased
        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => 1,
            'quantity' => 50,
            'reference_type' => 'goods_receipt'
        ]);

        // Check journal entry was created
        $this->assertDatabaseHas('journal_entries', [
            'reference_type' => 'purchase_invoice',
            'reference_id' => $invoiceId,
            'credit' => 40000  // 50 * 800
        ]);
    }
}
```

## 4. Performance Tests

### Tools & Packages
```json
{
  "require-dev": {
    "phpbench/phpbench": "^1.2",
    "blackfireio/php-sdk": "^1.28"
  }
}
```

### Performance Test Categories

#### API Load Testing
```php
<?php

namespace Tests\Performance;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;

class ApiPerformanceTest extends TestCase
{
    use WithFaker;

    public function test_sales_invoice_creation_under_load()
    {
        $customers = collect();
        $products = collect();

        // Setup test data
        for ($i = 0; $i < 10; $i++) {
            $customer = \App\Domains\Sales\Models\Customer::create([
                'name' => $this->faker->name,
                'email' => $this->faker->email
            ]);
            $customers->push($customer);

            $product = \App\Domains\Inventory\Models\Product::create([
                'name' => $this->faker->word,
                'sku' => 'SKU-' . $i,
                'price' => $this->faker->numberBetween(100, 1000)
            ]);
            $products->push($product);
        }

        $startTime = microtime(true);

        // Simulate concurrent invoice creation
        $responses = [];
        for ($i = 0; $i < 50; $i++) {
            $customer = $customers->random();
            $product = $products->random();

            $response = $this->postJson('/api/sales/invoices', [
                'customer_id' => $customer->id,
                'items' => [
                    [
                        'product_id' => $product->id,
                        'quantity' => $this->faker->numberBetween(1, 5),
                        'unit_price' => $product->price
                    ]
                ]
            ]);

            $responses[] = $response;
            $response->assertStatus(201);
        }

        $endTime = microtime(true);
        $totalTime = $endTime - $startTime;

        // Assert performance requirements
        $this->assertLessThan(30, $totalTime, 'Invoice creation should complete within 30 seconds');
        $this->assertGreaterThan(1.5, 50 / $totalTime, 'Should handle at least 1.5 invoices per second');

        // Process queues
        $this->artisan('queue:work --stop-when-empty');

        // Verify all journal entries created
        $this->assertEquals(50, \App\Domains\Accounting\Models\JournalEntry::count());
    }
}
```

#### Database Query Performance
```php
<?php

namespace Tests\Performance;

use App\Domains\Sales\Models\SalesInvoice;
use App\Domains\Accounting\Models\JournalEntry;
use Tests\TestCase;

class DatabasePerformanceTest extends TestCase
{
    public function test_complex_financial_report_query_performance()
    {
        // Setup large dataset
        $this->setupLargeDataset();

        $startTime = microtime(true);

        // Complex query simulating financial report
        $result = SalesInvoice::selectRaw('
                YEAR(created_at) as year,
                MONTH(created_at) as month,
                SUM(total_amount) as total_sales,
                COUNT(*) as invoice_count
            ')
            ->where('status', 'paid')
            ->whereBetween('created_at', ['2024-01-01', '2024-12-31'])
            ->groupByRaw('YEAR(created_at), MONTH(created_at)')
            ->orderByRaw('YEAR(created_at), MONTH(created_at)')
            ->get();

        $endTime = microtime(true);
        $queryTime = $endTime - $startTime;

        // Assert query performance
        $this->assertLessThan(2.0, $queryTime, 'Financial report query should complete within 2 seconds');

        // Assert result accuracy
        $this->assertGreaterThan(0, $result->count());
        $this->assertEquals(12, $result->count()); // 12 months
    }

    private function setupLargeDataset()
    {
        // Create 1000+ records for performance testing
        SalesInvoice::factory()->count(1200)->create();
        JournalEntry::factory()->count(2400)->create();
    }
}
```

#### Memory Usage Testing
```php
<?php

namespace Tests\Performance;

use App\Jobs\GenerateFinancialReportJob;
use Tests\TestCase;

class MemoryPerformanceTest extends TestCase
{
    public function test_large_report_generation_memory_usage()
    {
        // Setup large dataset
        $this->setupLargeDataset();

        $initialMemory = memory_get_usage();

        // Generate large financial report
        $job = new GenerateFinancialReportJob(1, '2024-01-01', '2024-12-31');
        $job->handle();

        $finalMemory = memory_get_usage();
        $memoryUsed = $finalMemory - $initialMemory;

        // Assert memory usage is within limits (100MB)
        $this->assertLessThan(100 * 1024 * 1024, $memoryUsed,
            'Report generation should use less than 100MB of memory');

        // Assert report was generated successfully
        $this->assertDatabaseHas('financial_reports', [
            'id' => 1,
            'status' => 'completed'
        ]);
    }
}
```

## 5. Security Tests

### Security Testing Categories

#### Authentication & Authorization
```php
<?php

namespace Tests\Security;

use App\Models\User;
use Tests\TestCase;

class AuthenticationSecurityTest extends TestCase
{
    public function test_unauthenticated_access_blocked()
    {
        $response = $this->getJson('/api/sales/invoices');

        $response->assertStatus(401);
    }

    public function test_role_based_access_control()
    {
        $user = User::factory()->create();
        $admin = User::factory()->create()->assignRole('admin');
        $sales = User::factory()->create()->assignRole('sales');

        // Admin can access all
        $this->actingAs($admin)
            ->getJson('/api/admin/users')
            ->assertStatus(200);

        // Sales cannot access admin
        $this->actingAs($sales)
            ->getJson('/api/admin/users')
            ->assertStatus(403);

        // Sales can access sales
        $this->actingAs($sales)
            ->getJson('/api/sales/invoices')
            ->assertStatus(200);
    }

    public function test_api_rate_limiting()
    {
        $user = User::factory()->create();

        // Make many requests quickly
        for ($i = 0; $i < 65; $i++) {
            $response = $this->actingAs($user)
                ->getJson('/api/sales/invoices');
        }

        // Should be rate limited
        $response->assertStatus(429);
    }
}
```

#### Input Validation & SQL Injection
```php
<?php

namespace Tests\Security;

use Tests\TestCase;

class InputValidationSecurityTest extends TestCase
{
    public function test_sql_injection_prevention()
    {
        $user = User::factory()->create();

        $maliciousInput = "'; DROP TABLE users; --";

        $response = $this->actingAs($user)
            ->postJson('/api/sales/customers', [
                'name' => $maliciousInput,
                'email' => 'test@example.com'
            ]);

        $response->assertStatus(201);

        // Verify table still exists and data was properly escaped
        $this->assertDatabaseHas('customers', [
            'name' => $maliciousInput,
            'email' => 'test@example.com'
        ]);

        // Verify no other tables were affected
        $this->assertDatabaseHas('users', [
            'id' => $user->id
        ]);
    }

    public function test_xss_prevention()
    {
        $user = User::factory()->create();

        $xssPayload = '<script>alert("XSS")</script>';

        $response = $this->actingAs($user)
            ->postJson('/api/sales/customers', [
                'name' => $xssPayload,
                'email' => 'test@example.com'
            ]);

        $response->assertStatus(201);

        // Verify XSS payload is stored but not executed in responses
        $getResponse = $this->actingAs($user)
            ->getJson('/api/sales/customers/' . $response->json('data.id'));

        $getResponse->assertStatus(200)
            ->assertJsonMissing(['script']); // Should be sanitized
    }

    public function test_mass_assignment_prevention()
    {
        $user = User::factory()->create();

        // Attempt mass assignment of protected fields
        $response = $this->actingAs($user)
            ->postJson('/api/sales/customers', [
                'name' => 'Test Customer',
                'email' => 'test@example.com',
                'is_admin' => true,  // Should be ignored
                'password' => 'hacked'  // Should be ignored
            ]);

        $response->assertStatus(201);

        $customer = \App\Domains\Sales\Models\Customer::find($response->json('data.id'));

        // Verify protected fields were not set
        $this->assertFalse(isset($customer->is_admin));
        $this->assertFalse(isset($customer->password));
    }
}
```

#### API Security Testing
```php
<?php

namespace Tests\Security;

use Tests\TestCase;

class ApiSecurityTest extends TestCase
{
    public function test_cors_configuration()
    {
        $response = $this->get('/api/sales/invoices', [
            'Origin' => 'https://malicious-site.com'
        ]);

        // Should not allow unauthorized origins
        $response->assertHeaderMissing('Access-Control-Allow-Origin');
    }

    public function test_https_enforcement()
    {
        // This would be tested in production environment
        // with proper SSL termination setup
        $this->markTestSkipped('Requires production SSL setup');
    }

    public function test_sensitive_data_not_logged()
    {
        $user = User::factory()->create();

        // Make request with sensitive data
        $this->actingAs($user)
            ->postJson('/api/sales/invoices', [
                'customer_id' => 1,
                'items' => [
                    ['product_id' => 1, 'quantity' => 1, 'unit_price' => 1000]
                ],
                'credit_card' => '4111111111111111'  // Sensitive data
            ]);

        // Check logs don't contain sensitive data
        $logContent = file_get_contents(storage_path('logs/laravel.log'));

        $this->assertStringNotContainsString('4111111111111111', $logContent);
    }
}
```

## 6. CI/CD Integration with Coverage

### GitHub Actions Configuration
```yaml
# .github/workflows/testing.yml
name: Comprehensive Testing

on:
  push:
    branches: [ main, develop ]
  pull_request:
    branches: [ main, develop ]

jobs:
  test:
    runs-on: ubuntu-latest

    services:
      mysql:
        image: mysql:8.0
        env:
          MYSQL_ROOT_PASSWORD: root
          MYSQL_DATABASE: super_testing
        ports:
          - 3306:3306
        options: --health-cmd="mysqladmin ping" --health-interval=10s --health-timeout=5s --health-retries=3

      redis:
        image: redis:7-alpine
        ports:
          - 6379:6379

    steps:
    - uses: actions/checkout@v4

    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: '8.2'
        extensions: pdo, pdo_mysql
        tools: composer:v2

    - name: Install dependencies
      run: composer install --no-progress --prefer-dist --optimize-autoloader

    - name: Copy environment file
      run: cp .env.ci .env

    - name: Generate application key
      run: php artisan key:generate

    - name: Run migrations
      run: php artisan migrate --force

    - name: Run seeders for testing
      run: php artisan db:seed --class=TestingSeeder

    - name: Run Unit Tests
      run: php artisan test --testsuite=Unit --coverage --min=90

    - name: Run Integration Tests
      run: php artisan test --testsuite=Integration --coverage --min=85

    - name: Run E2E Tests
      run: php artisan test --testsuite=E2E --coverage --min=80

    - name: Run Security Tests
      run: php artisan test --testsuite=Security

    - name: Run Performance Tests
      run: php artisan test --testsuite=Performance

    - name: Upload coverage to Codecov
      uses: codecov/codecov-action@v3
      with:
        file: ./coverage.xml
        flags: unittests
        name: codecov-umbrella

  performance-monitoring:
    runs-on: ubuntu-latest
    if: github.ref == 'refs/heads/main'

    steps:
    - uses: actions/checkout@v4

    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: '8.2'

    - name: Run Blackfire Performance Tests
      uses: blackfireio/action-blackfire@main
      with:
        blackfire-client-id: ${{ secrets.BLACKFIRE_CLIENT_ID }}
        blackfire-client-token: ${{ secrets.BLACKFIRE_CLIENT_TOKEN }}
        blackfire-env: ${{ secrets.BLACKFIRE_ENVIRONMENT }}
```

### PHPUnit Configuration for Coverage
```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
         xsi:noNamespaceSchemaLocation="vendor/phpunit/phpunit/phpunit.xsd"
         bootstrap="vendor/autoload.php"
         colors="true"
         cacheDirectory=".phpunit.cache">
    <testsuites>
        <testsuite name="Unit">
            <directory>tests/Unit</directory>
        </testsuite>
        <testsuite name="Integration">
            <directory>tests/Integration</directory>
        </testsuite>
        <testsuite name="E2E">
            <directory>tests/E2E</directory>
        </testsuite>
        <testsuite name="Security">
            <directory>tests/Security</directory>
        </testsuite>
        <testsuite name="Performance">
            <directory>tests/Performance</directory>
        </testsuite>
    </testsuites>

    <coverage>
        <include>
            <directory suffix=".php">./app</directory>
        </include>
        <exclude>
            <directory>./app/Console</directory>
            <file>./app/Http/Kernel.php</file>
        </exclude>
        <report>
            <html outputDirectory="reports/coverage/html"/>
            <xml outputFile="reports/coverage/coverage.xml"/>
            <text outputFile="reports/coverage/coverage.txt" showUncoveredFiles="true"/>
        </report>
    </coverage>

    <php>
        <env name="APP_ENV" value="testing"/>
        <env name="APP_MAINTENANCE_DRIVER" value="file"/>
        <env name="BCRYPT_ROUNDS" value="4"/>
        <env name="CACHE_STORE" value="array"/>
        <env name="DB_CONNECTION" value="mysql"/>
        <env name="DB_DATABASE" value="super_testing"/>
        <env name="MAIL_MAILER" value="array"/>
        <env name="QUEUE_CONNECTION" value="sync"/>
        <env name="SESSION_DRIVER" value="array"/>
        <env name="PULSE_ENABLED" value="false"/>
        <env name="TELESCOPE_ENABLED" value="false"/>
        <env name="NIGHTWATCH_ENABLED" value="false"/>
    </php>
</phpunit>
```

## 7. Implementation Timeline (4-6 Weeks)

### Week 1: Foundation & Unit Tests
**Days 1-2**: Setup testing infrastructure
- Install additional testing packages
- Configure PHPUnit for multiple test suites
- Setup test database and fixtures
- Create base test classes

**Days 3-5**: Unit Tests Implementation
- Value Objects tests (Money, Quantity, etc.)
- Aggregate Roots tests (SalesInvoice, JournalEntry, etc.)
- Domain Services tests
- Controllers unit tests
- Repositories unit tests

**Days 6-7**: Code Coverage Baseline
- Achieve 90%+ coverage for domain layer
- Setup coverage reporting
- Identify coverage gaps

### Week 2: Integration & Cross-Domain Tests
**Days 8-10**: Event Integration Tests
- Domain event publishing/subscription
- Cross-context communication
- Queue processing tests
- Async operation verification

**Days 11-12**: API Integration Tests
- Full request/response cycle tests
- Authentication/authorization integration
- Database transaction tests
- External service mocking

**Days 13-14**: Database Integration
- Complex query performance
- Transaction boundary testing
- Data consistency validation

### Week 3: E2E & Business Process Tests
**Days 15-17**: Core Business Processes
- Complete sales process E2E
- Complete purchasing process E2E
- Inventory management workflows
- Financial reporting processes

**Days 18-19**: Multi-Context Integration
- End-to-end cross-context workflows
- Data consistency across contexts
- Business rule validation

**Days 20-21**: Edge Cases & Error Handling
- Failure scenarios
- Rollback mechanisms
- Error recovery processes

### Week 4: Performance & Security
**Days 22-24**: Performance Testing
- Load testing setup
- API performance benchmarks
- Database query optimization
- Memory usage monitoring

**Days 25-26**: Security Testing
- Authentication/authorization tests
- Input validation & injection prevention
- API security verification
- CORS and HTTPS enforcement

**Days 27-28**: CI/CD Integration
- GitHub Actions setup
- Coverage reporting integration
- Performance monitoring
- Security scanning integration

### Week 5-6: Optimization & Documentation (if needed)
**Days 29-35**: Test Optimization
- Flaky test identification and fixing
- Test execution time optimization
- Parallel test execution setup
- Test data management improvement

**Days 36-42**: Documentation & Training
- Test documentation completion
- Team training on testing practices
- Maintenance procedures documentation
- Monitoring and alerting setup

## 8. Success Metrics

### Coverage Targets
- **Unit Tests**: ≥90% coverage
- **Integration Tests**: ≥85% coverage
- **E2E Tests**: ≥80% coverage
- **Overall Coverage**: ≥85%

### Performance Benchmarks
- API Response Time: <500ms for 95th percentile
- Test Execution Time: <30 minutes for full suite
- Memory Usage: <100MB per request
- Concurrent Users: Support 100+ simultaneous users

### Quality Gates
- All critical business processes covered by E2E tests
- Security vulnerabilities: Zero high/critical issues
- Code quality: Maintain A grade in static analysis
- Documentation: 100% test scenarios documented

## 9. Maintenance & Evolution

### Regular Activities
- **Weekly**: Run full test suite and review coverage
- **Monthly**: Performance regression testing
- **Quarterly**: Security audit and penetration testing
- **Bi-annually**: Test infrastructure review and updates

### Test Evolution
- Add tests for new features (TDD approach)
- Update tests when business rules change
- Performance tests with each major release
- Security tests with dependency updates

### Monitoring & Alerting
- Test failure notifications
- Coverage drop alerts
- Performance regression alerts
- Security vulnerability alerts

This comprehensive testing plan ensures the ERP system maintains high quality, security, and performance while supporting the complex domain-driven architecture and cross-context integrations.