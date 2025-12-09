# Cross-Domain Business Processes Refactoring Plans

## Overview

This document outlines detailed refactoring plans for cross-domain business processes in the ERP system. Each plan follows Domain-Driven Design (DDD) principles with Application Services as orchestrators, data-rich Domain Events using DTOs, lightweight Listeners, and Domain Services containing business logic.

## Priority Processes

### 1. Sales → Inventory Process (Sales Invoice Creation)

**Current Issues:**
- Direct inventory adjustment in listener without proper domain logic
- Event only passes IDs, not rich data
- No atomic transaction across domains
- Potential N+1 queries when processing multiple items

**Refactored Architecture:**

#### Application Service: `SalesInvoiceApplicationService`
**File:** `backend/app/Domains/Sales/Application/SalesInvoiceApplicationService.php`

```php
<?php

namespace App\Domains\Sales\Application;

use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Domains\Sales\Domain\Services\SalesInvoiceDomainService;
use App\Domains\Sales\Events\SalesInvoiceCreated;
use Illuminate\Support\Facades\DB;

class SalesInvoiceApplicationService
{
    public function __construct(
        private SalesInvoiceDomainService $domainService
    ) {}

    public function createSalesInvoice(array $data): SalesInvoiceData
    {
        return DB::transaction(function () use ($data) {
            // Create invoice using domain service
            $invoiceData = $this->domainService->createInvoice($data);

            // Fire domain event with rich data
            event(new SalesInvoiceCreated($invoiceData));

            return $invoiceData;
        });
    }
}
```

#### Domain Event with DTO: `SalesInvoiceCreated`
**File:** `backend/app/Domains/Sales/Events/SalesInvoiceCreated.php`

```php
<?php

namespace App\Domains\Sales\Events;

use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Shared\Contracts\IDomainEvent;

class SalesInvoiceCreated implements IDomainEvent
{
    public SalesInvoiceData $invoiceData;

    public function __construct(SalesInvoiceData $invoiceData)
    {
        $this->invoiceData = $invoiceData;
    }

    public function getAggregateId(): string
    {
        return (string) $this->invoiceData->id;
    }

    public function getEventName(): string
    {
        return 'sales_invoice_created';
    }

    public function getOccurredOn(): \DateTimeImmutable
    {
        return \DateTimeImmutable::createFromMutable(now());
    }

    public function toArray(): array
    {
        return [
            'invoice_data' => $this->invoiceData->toArray(),
            'occurred_at' => $this->getOccurredOn()->format('Y-m-d H:i:s'),
        ];
    }
}
```

#### Listener: `SalesInvoiceCreatedListener`
**File:** `backend/app/Domains/Sales/Listeners/SalesInvoiceCreatedListener.php`

```php
<?php

namespace App\Domains\Sales\Listeners;

use App\Domains\Sales\Events\SalesInvoiceCreated;
use App\Domains\Inventory\Application\InventoryApplicationService;
use Illuminate\Contracts\Queue\ShouldQueue;

class SalesInvoiceCreatedListener implements ShouldQueue
{
    public $queue = 'inventory';

    public function __construct(
        private InventoryApplicationService $inventoryAppService
    ) {}

    public function handle(SalesInvoiceCreated $event): void
    {
        $this->inventoryAppService->processSalesInvoice($event->invoiceData);
    }
}
```

#### Domain Service: `SalesInvoiceDomainService`
**File:** `backend/app/Domains/Sales/Domain/Services/SalesInvoiceDomainService.php`

```php
<?php

namespace App\Domains\Sales\Domain\Services;

use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Domains\Sales\Models\SalesInvoice;
use App\Domains\Sales\Repositories\SalesInvoiceRepository;

class SalesInvoiceDomainService
{
    public function __construct(
        private SalesInvoiceRepository $repository
    ) {}

    public function createInvoice(array $data): SalesInvoiceData
    {
        // Business logic for invoice creation
        $invoice = $this->repository->create($data);

        // Calculate totals, validate business rules
        $this->calculateTotals($invoice);
        $this->validateBusinessRules($invoice);

        return SalesInvoiceData::fromModel($invoice);
    }

    private function calculateTotals(SalesInvoice $invoice): void
    {
        // Complex business logic for totals calculation
    }

    private function validateBusinessRules(SalesInvoice $invoice): void
    {
        // Business rule validations
    }
}
```

#### Inventory Application Service: `InventoryApplicationService`
**File:** `backend/app/Domains/Inventory/Application/InventoryApplicationService.php`

```php
<?php

namespace App\Domains\Inventory\Application;

use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Domains\Inventory\Domain\Services\InventoryDomainService;
use Illuminate\Support\Facades\DB;

class InventoryApplicationService
{
    public function __construct(
        private InventoryDomainService $domainService
    ) {}

    public function processSalesInvoice(SalesInvoiceData $invoiceData): void
    {
        DB::transaction(function () use ($invoiceData) {
            // Batch process all items to prevent N+1 queries
            $this->domainService->adjustStockForSalesInvoice($invoiceData);
        });
    }
}
```

#### Inventory Domain Service: `InventoryDomainService`
**File:** `backend/app/Domains/Inventory/Domain/Services/InventoryDomainService.php`

```php
<?php

namespace App\Domains\Inventory\Domain\Services;

use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Domains\Inventory\Repositories\InventoryRepository;

class InventoryDomainService
{
    public function __construct(
        private InventoryRepository $repository
    ) {}

    public function adjustStockForSalesInvoice(SalesInvoiceData $invoiceData): void
    {
        // Batch load inventory records to prevent N+1
        $productIds = collect($invoiceData->items)->pluck('product_id')->unique();
        $inventories = $this->repository->findByProductIdsAndWarehouse(
            $productIds,
            $invoiceData->warehouse_id
        );

        foreach ($invoiceData->items as $item) {
            $inventory = $inventories->first(fn($inv) => $inv->product_id === $item->product_id);

            if ($inventory) {
                $this->repository->adjustStock(
                    $inventory,
                    -$item->quantity,
                    'sale',
                    $invoiceData->id,
                    'sales_invoice'
                );
            }
        }
    }
}
```

### 2. Sales → Accounting Process (Sales Invoice Accounting)

**Refactored Architecture:**

#### Application Service: `AccountingApplicationService`
**File:** `backend/app/Domains/Accounting/Application/AccountingApplicationService.php`

```php
<?php

namespace App\Domains\Accounting\Application;

use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Domains\Accounting\Domain\Services\AccountingDomainService;
use Illuminate\Support\Facades\DB;

class AccountingApplicationService
{
    public function __construct(
        private AccountingDomainService $domainService
    ) {}

    public function processSalesInvoice(SalesInvoiceData $invoiceData): void
    {
        DB::transaction(function () use ($invoiceData) {
            $this->domainService->createJournalEntryForSales($invoiceData);
        });
    }
}
```

#### Domain Event: `SalesInvoiceAccounted`
**File:** `backend/app/Domains/Accounting/Events/SalesInvoiceAccounted.php`

```php
<?php

namespace App\Domains\Accounting\Events;

use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Shared\Contracts\IDomainEvent;

class SalesInvoiceAccounted implements IDomainEvent
{
    public SalesInvoiceData $invoiceData;
    public int $journalEntryId;

    public function __construct(SalesInvoiceData $invoiceData, int $journalEntryId)
    {
        $this->invoiceData = $invoiceData;
        $this->journalEntryId = $journalEntryId;
    }

    // ... IDomainEvent implementation
}
```

#### Listener: `SalesInvoiceAccountingListener`
**File:** `backend/app/Domains/Accounting/Listeners/SalesInvoiceAccountingListener.php`

```php
<?php

namespace App\Domains\Accounting\Listeners;

use App\Domains\Sales\Events\SalesInvoiceCreated;
use App\Domains\Accounting\Application\AccountingApplicationService;
use Illuminate\Contracts\Queue\ShouldQueue;

class SalesInvoiceAccountingListener implements ShouldQueue
{
    public $queue = 'accounting';

    public function __construct(
        private AccountingApplicationService $accountingAppService
    ) {}

    public function handle(SalesInvoiceCreated $event): void
    {
        try {
            $this->accountingAppService->processSalesInvoice($event->invoiceData);
        } catch (\Exception $e) {
            // Log and potentially trigger compensation
            \Log::error('Failed to create accounting entry for sales invoice', [
                'sales_invoice_id' => $event->invoiceData->id,
                'error' => $e->getMessage()
            ]);

            // Could fire SalesInvoiceAccountingFailed event for compensation
            throw $e;
        }
    }
}
```

#### Domain Service: `AccountingDomainService`
**File:** `backend/app/Domains/Accounting/Domain/Services/AccountingDomainService.php`

```php
<?php

namespace App\Domains\Accounting\Domain\Services;

use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Domains\Accounting\Repositories\JournalEntryRepository;
use App\Domains\Accounting\Repositories\ChartOfAccountRepository;

class AccountingDomainService
{
    public function __construct(
        private JournalEntryRepository $journalRepository,
        private ChartOfAccountRepository $accountRepository
    ) {}

    public function createJournalEntryForSales(SalesInvoiceData $invoiceData): int
    {
        // Get account mappings (cached to prevent N+1)
        $accounts = $this->getAccountMappings();

        $lines = [
            [
                'account_id' => $accounts['accounts_receivable'],
                'debit_amount' => $invoiceData->grand_total,
                'description' => "Sales invoice {$invoiceData->invoice_number}",
            ],
            [
                'account_id' => $accounts['sales_revenue'],
                'credit_amount' => $invoiceData->subtotal,
                'description' => 'Sales revenue',
            ],
        ];

        // Add tax and discount entries as needed
        if ($invoiceData->tax_amount > 0) {
            $lines[] = [
                'account_id' => $accounts['sales_tax_payable'],
                'credit_amount' => $invoiceData->tax_amount,
                'description' => 'Sales tax payable',
            ];
        }

        $journalEntry = $this->journalRepository->create([
            'entry_date' => $invoiceData->invoice_date,
            'description' => "Sales invoice {$invoiceData->invoice_number}",
            'reference_type' => 'sales_invoice',
            'reference_id' => $invoiceData->id,
            'lines' => $lines,
        ]);

        return $journalEntry->id;
    }

    private function getAccountMappings(): array
    {
        // Cached account mappings to prevent repeated queries
        return Cache::remember('accounting_mappings', 3600, function () {
            return [
                'accounts_receivable' => $this->accountRepository->findByCode('1100')->id,
                'sales_revenue' => $this->accountRepository->findByCode('4000')->id,
                'sales_tax_payable' => $this->accountRepository->findByCode('2500')->id,
            ];
        });
    }
}
```

### 3. Purchasing → Inventory Process (Goods Receipt Processing)

**Refactored Architecture:**

#### Application Service: `GoodsReceiptApplicationService`
**File:** `backend/app/Domains/Purchasing/Application/GoodsReceiptApplicationService.php`

```php
<?php

namespace App\Domains\Purchasing\Application;

use App\Domains\Purchasing\DTOs\GoodsReceiptData;
use App\Domains\Purchasing\Domain\Services\GoodsReceiptDomainService;
use App\Domains\Purchasing\Events\GoodsReceiptCreated;
use Illuminate\Support\Facades\DB;

class GoodsReceiptApplicationService
{
    public function __construct(
        private GoodsReceiptDomainService $domainService
    ) {}

    public function createGoodsReceipt(array $data): GoodsReceiptData
    {
        return DB::transaction(function () use ($data) {
            $receiptData = $this->domainService->createReceipt($data);

            event(new GoodsReceiptCreated($receiptData));

            return $receiptData;
        });
    }
}
```

#### Domain Event: `GoodsReceiptCreated`
**File:** `backend/app/Domains/Purchasing/Events/GoodsReceiptCreated.php`

```php
<?php

namespace App\Domains\Purchasing\Events;

use App\Domains\Purchasing\DTOs\GoodsReceiptData;
use App\Shared\Contracts\IDomainEvent;

class GoodsReceiptCreated implements IDomainEvent
{
    public GoodsReceiptData $receiptData;

    public function __construct(GoodsReceiptData $receiptData)
    {
        $this->receiptData = $receiptData;
    }

    // ... IDomainEvent implementation
}
```

#### Listener: `GoodsReceiptInventoryListener`
**File:** `backend/app/Domains/Inventory/Listeners/GoodsReceiptInventoryListener.php`

```php
<?php

namespace App\Domains\Inventory\Listeners;

use App\Domains\Purchasing\Events\GoodsReceiptCreated;
use App\Domains\Inventory\Application\InventoryApplicationService;
use Illuminate\Contracts\Queue\ShouldQueue;

class GoodsReceiptInventoryListener implements ShouldQueue
{
    public $queue = 'inventory';

    public function __construct(
        private InventoryApplicationService $inventoryAppService
    ) {}

    public function handle(GoodsReceiptCreated $event): void
    {
        $this->inventoryAppService->processGoodsReceipt($event->receiptData);
    }
}
```

#### Domain Service: `GoodsReceiptDomainService`
**File:** `backend/app/Domains/Purchasing/Domain/Services/GoodsReceiptDomainService.php`

```php
<?php

namespace App\Domains\Purchasing\Domain\Services;

use App\Domains\Purchasing\DTOs\GoodsReceiptData;
use App\Domains\Purchasing\Repositories\GoodsReceiptRepository;

class GoodsReceiptDomainService
{
    public function __construct(
        private GoodsReceiptRepository $repository
    ) {}

    public function createReceipt(array $data): GoodsReceiptData
    {
        // Validate against purchase order
        $this->validateAgainstPurchaseOrder($data);

        // Quality checks
        $this->performQualityChecks($data);

        $receipt = $this->repository->create($data);

        return GoodsReceiptData::fromModel($receipt);
    }

    private function validateAgainstPurchaseOrder(array $data): void
    {
        // Business logic for PO validation
    }

    private function performQualityChecks(array $data): void
    {
        // Quality inspection logic
    }
}
```

## Patterns for Other Cross-Domain Processes

### Inventory → Accounting (Stock Adjustments)

**Pattern:**
- Application Service: `StockAdjustmentApplicationService`
- Domain Event: `StockAdjustmentCreated` (with `StockAdjustmentData` DTO)
- Listener: `StockAdjustmentAccountingListener`
- Domain Service: `StockAdjustmentAccountingDomainService`

**Key Considerations:**
- Only create journal entries for adjustments that affect financial statements
- Use configurable account mappings for different adjustment types
- Batch processing for bulk adjustments

### Human Resources → Finance (Payroll Processing)

**Pattern:**
- Application Service: `PayrollApplicationService`
- Domain Event: `PayrollProcessed` (with `PayrollData` DTO)
- Listener: `PayrollFinanceListener`
- Domain Service: `PayrollAccountingDomainService`

**Key Considerations:**
- Complex tax calculations and deductions
- Multi-currency support for international payroll
- Integration with accounting periods

### Sales → Finance (Credit Limit Management)

**Pattern:**
- Application Service: `CreditLimitApplicationService`
- Domain Event: `CreditLimitExceeded` (with `CustomerCreditData` DTO)
- Listener: `CreditLimitFinanceListener`
- Domain Service: `CreditLimitDomainService`

## N+1 Query Prevention Strategies

### 1. Batch Loading with DTOs
```php
// Instead of loading models in loops, use batch queries
$productIds = collect($invoiceData->items)->pluck('product_id');
$inventories = $this->inventoryRepository->findByProductIds($productIds);
```

### 2. Cached Account Mappings
```php
private function getAccountMappings(): array
{
    return Cache::remember('accounting_mappings', 3600, function () {
        return $this->accountRepository->getCommonMappings();
    });
}
```

### 3. Eager Loading in Repositories
```php
public function findWithRelations(int $id): SalesInvoice
{
    return SalesInvoice::with([
        'customer:id,name',
        'salesInvoiceItems.product:id,name,sku',
        'warehouse:id,name'
    ])->find($id);
}
```

## Error Handling and Rollback Mechanisms

### 1. Saga Pattern for Complex Transactions
```php
class SalesInvoiceSaga
{
    public function process(SalesInvoiceData $data): void
    {
        DB::beginTransaction();

        try {
            // Step 1: Create invoice
            $invoice = $this->salesService->createInvoice($data);

            // Step 2: Adjust inventory
            $this->inventoryService->adjustStock($data);

            // Step 3: Create accounting entry
            $this->accountingService->createJournalEntry($data);

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();

            // Compensating actions
            $this->compensateFailedOperations($invoice ?? null, $e);
        }
    }
}
```

### 2. Event-Driven Compensation
```php
class FailedOperationListener
{
    public function handle(OperationFailed $event): void
    {
        // Log failure
        $this->logger->logFailure($event);

        // Trigger compensation event
        event(new CompensationRequired($event->operationId));
    }
}
```

### 3. Circuit Breaker Pattern
```php
class AccountingCircuitBreaker
{
    public function processSalesInvoice(SalesInvoiceData $data): void
    {
        if ($this->circuitBreaker->isOpen()) {
            // Queue for later processing
            $this->queueFailedOperation($data);
            return;
        }

        try {
            $this->accountingService->createJournalEntry($data);
            $this->circuitBreaker->recordSuccess();
        } catch (\Exception $e) {
            $this->circuitBreaker->recordFailure();
            throw $e;
        }
    }
}
```

## Scalability Considerations

### 1. Queue Partitioning
```php
// config/queue.php
'connections' => [
    'inventory' => [
        'driver' => 'redis',
        'queue' => 'inventory',
        'retry_after' => 90,
    ],
    'accounting' => [
        'driver' => 'redis',
        'queue' => 'accounting',
        'retry_after' => 90,
    ],
]
```

### 2. Horizontal Scaling with Workers
```bash
# Deploy multiple workers per queue
php artisan queue:work --queue=inventory --max-jobs=1000 --sleep=3
php artisan queue:work --queue=accounting --max-jobs=1000 --sleep=3
```

### 3. Database Connection Pooling
```php
// config/database.php
'mysql' => [
    'pool_size' => env('DB_POOL_SIZE', 10),
    'pool_mode' => PDO::MYSQL_ATTR_USE_BUFFERED_QUERY,
],
```

### 4. Caching Strategy
```php
class MultiLevelCacheManager
{
    public function remember(string $key, $ttl, callable $callback)
    {
        // L1: In-memory cache
        // L2: Redis cache
        // L3: Database
    }
}
```

## Implementation Roadmap

### Phase 1: Core Infrastructure
1. Create Application Service base classes
2. Implement DTO patterns with serialization
3. Set up domain event infrastructure
4. Create repository patterns with batch loading

### Phase 2: Priority Processes
1. Refactor Sales → Inventory process
2. Refactor Sales → Accounting process
3. Refactor Purchasing → Inventory process

### Phase 3: Advanced Patterns
1. Implement Saga pattern for complex transactions
2. Add circuit breaker and retry mechanisms
3. Implement compensation patterns

### Phase 4: Monitoring and Optimization
1. Add performance monitoring
2. Implement horizontal scaling
3. Set up alerting for failed operations

## File Structure Summary

```
backend/app/Domains/
├── Sales/
│   ├── Application/
│   │   └── SalesInvoiceApplicationService.php
│   ├── Domain/
│   │   ├── Services/
│   │   │   └── SalesInvoiceDomainService.php
│   │   └── Events/
│   │       └── SalesInvoiceCreated.php
│   ├── DTOs/
│   │   └── SalesInvoiceData.php
│   └── Listeners/
│       └── SalesInvoiceCreatedListener.php
├── Inventory/
│   ├── Application/
│   │   └── InventoryApplicationService.php
│   ├── Domain/
│   │   └── Services/
│   │       └── InventoryDomainService.php
│   └── Listeners/
│       └── GoodsReceiptInventoryListener.php
└── Accounting/
    ├── Application/
    │   └── AccountingApplicationService.php
    ├── Domain/
    │   └── Services/
    │       └── AccountingDomainService.php
    └── Listeners/
        └── SalesInvoiceAccountingListener.php