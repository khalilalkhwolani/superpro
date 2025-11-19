# ERP Core Operational Guide: The Definitive Reference

## Table of Contents
1. [Section 1: The "10,000-Foot View" - Architectural Blueprint & Philosophy](#section-1-the-10000-foot-view---architectural-blueprint--philosophy)
2. [Section 2: The "Ground-Level View" - Anatomy of a Sales Transaction](#section-2-the-ground-level-view---anatomy-of-a-sales-transaction)
3. [Section 3: The "Risk Assessment" - Critical Files & Potential Failure Points](#section-3-the-risk-assessment---critical-files--potential-failure-points)

---

## Section 1: The "10,000-Foot View" - Architectural Blueprint & Philosophy

### Core Philosophy

Our ERP system is built on four fundamental principles that guide every architectural decision:

1. **"Explicit over Implicit"**: Every business rule, data transformation, and side effect is explicitly coded and clearly visible. No hidden magic or automatic behaviors that could cause unexpected issues.

2. **"Single Responsibility"**: Each class does exactly one thing and does it perfectly. A `Controller` handles HTTP, an `Action` orchestrates business logic, a `Repository` manages data access.

3. **"Performance by Design"**: We build for scale from day one. This means bulk database operations, cached lookups, and optimized queries rather than fixing performance issues later.

4. **"Database as a Data Store"**: The database stores data - that's it. Business logic lives in PHP application layers. Observers handle only non-critical relational integrity (like path/depth calculations in ChartOfAccounts).

### The "Action Pattern" Explained

The Action pattern is the beating heart of our business logic. Unlike traditional "Fat Controllers" or "Fat Services" that try to do everything, Actions are specialized orchestrators that:

- **Coordinate complex transactions**: A sales invoice requires creating the invoice, adjusting inventory, and recording journal entries - all within a single database transaction
- **Maintain testability**: Each Action can be unit tested in isolation
- **Enforce separation of concerns**: Business logic orchestration is separate from HTTP handling, data access, and presentation
- **Provide clear failure points**: When something goes wrong, you know exactly which Action to debug

### Component Roles (The "Who's Who")

| Component | Role | Example | Why It Matters |
|-----------|------|---------|----------------|
| **Controller** | The Traffic Cop | `SalesInvoiceController` receives HTTP requests and delegates to Actions | Keeps HTTP concerns separate from business logic |
| **Form Request** | The Gatekeeper | `StoreSalesInvoiceRequest` validates input before it reaches business logic | Prevents invalid data from corrupting transactions |
| **Action** | The Production Line Manager | `CreateSalesInvoiceAction` orchestrates repositories and sub-actions | Coordinates complex multi-step operations |
| **Repository** | The Librarian/Archivist | `SalesInvoiceRepository` handles bulk inserts for invoices and items | Isolates all database queries and provides clean data access |
| **Resource** | The Packager/Translator | `SalesInvoiceResource` formats JSON responses | Ensures consistent API output structure |
| **Observer** | The (Non-Critical) Spy | `ChartOfAccountObserver` updates path/depth on model events | Handles automatic relational integrity without business logic |
| **Service** | The Specialist/Consultant | `AccountMap` caches account IDs for instant lookups | Provides specialized functionality used across the system |

---

## Section 2: The "Ground-Level View" - Anatomy of a Sales Transaction

### The Journey of a Request

Let's trace a `POST /api/sales-invoices` request through the entire system, following the path taken by tests in `AccountingEngineIntegrityTest`:

#### Step 1: The Route (`routes/api.php`)
```php
Route::apiResource('sales-invoices', SalesInvoiceController::class);
```
The request arrives at Laravel's router and is directed to `SalesInvoiceController@store`.

#### Step 2: The Gatekeeper (`StoreSalesInvoiceRequest.php`)
Laravel automatically validates the request using our Form Request:
```php
public function rules(): array
{
    return [
        'customer_id' => 'required|exists:customers,id',
        'items' => 'required|array|min:1',
        'items.*.product_id' => 'required|exists:products,id',
        // ... more validation rules
    ];
}
```
If validation fails, Laravel returns a `422 Unprocessable Content` response. If it passes, the validated data proceeds to the controller.

#### Step 3: The Controller (`SalesInvoiceController.php`)
Our controller is now beautifully clean - just three lines:
```php
public function store(StoreSalesInvoiceRequest $request, CreateSalesInvoiceAction $action)
{
    $invoice = $action->execute($request->validated());
    return new SalesInvoiceResource($invoice);
}
```
It delegates all business logic to the Action and returns a properly formatted response.

#### Step 4: The Heart of the Operation (`CreateSalesInvoiceAction.php`)
The Action begins a database transaction and orchestrates the entire sales process:
```php
public function execute(array $validatedData): SalesInvoice
{
    return DB::transaction(function () use ($validatedData) {
        // Generate invoice number
        $invoiceNumber = $this->generateInvoiceNumber();

        // Create invoice data
        $invoiceData = $this->prepareInvoiceData($validatedData, $invoiceNumber);

        // Create the invoice record
        $invoice = $this->salesInvoiceRepository->create($invoiceData);

        // Bulk insert invoice items
        $this->salesInvoiceRepository->addItems($invoice, $validatedData['items']);

        // Adjust inventory (bulk update)
        $this->adjustInventoryAction->execute($validatedData['items']);

        // Create journal entry
        $journalEntry = $this->createSalesJournalEntryAction->execute($invoice, $validatedData['items']);

        // Link journal entry (event-less update)
        $this->salesInvoiceRepository->setJournalEntry($invoice->id, $journalEntry->id);

        // Return fully loaded invoice
        return $this->salesInvoiceRepository->findWithRelations($invoice->id, [
            'customer', 'branch', 'user', 'salesInvoiceItems.product', 'journalEntry'
        ]);
    });
}
```

#### Step 5: The Accounting Brain (`CreateSalesJournalEntryAction.php`)
This Action handles the complex financial recording:
```php
public function execute(SalesInvoice $invoice, array $items): JournalEntry
{
    // Calculate total COGS
    $totalCogs = $this->calculateTotalCogs($items);

    // Get account IDs instantly from cache
    $accountIds = $this->accountMap->getMultipleAccountIds([
        'Accounts Receivable', 'Sales Revenue', 'Cost of Goods Sold',
        'Inventory', 'VAT Payable', 'Sales Discounts'
    ]);

    // Build balanced journal lines
    $journalLines = $this->buildJournalLines($invoice, $accountIds, $totalCogs);

    // Create journal entry with bulk insert
    return $this->journalEntryRepository->create([
        'entry_number' => 'SALE-' . $invoice->id,
        'entry_date' => $invoice->invoice_date,
        'description' => "Sales Invoice {$invoice->invoice_number}",
        'source_type' => 'sales_invoice',
        'source_id' => $invoice->id,
        'total_debit' => $invoice->grand_total,
        'total_credit' => $invoice->grand_total,
        'lines' => $journalLines,
    ]);
}
```

#### Step 6: The Final Touch
The Action performs an event-less update to link the journal entry to the invoice, preventing any observer side effects during this critical operation.

#### Step 7: The Response (`SalesInvoiceResource.php`)
The final invoice object is passed to the Resource for formatting:
```php
public function toArray(Request $request): array
{
    return [
        'id' => $this->id,
        'invoice_number' => $this->invoice_number,
        'customer' => $this->whenLoaded('customer'),
        'items' => $this->whenLoaded('salesInvoiceItems', function () {
            return $this->salesInvoiceItems->map(function ($item) {
                return [
                    'product' => $item->whenLoaded('product'),
                    'quantity' => $item->quantity,
                    'total' => $item->total,
                    // ... more fields
                ];
            });
        }),
        'journal_entry' => $this->whenLoaded('journalEntry'),
        // ... complete response structure
    ];
}
```

### Visual Flow Diagram

```
HTTP Request
    ↓
routes/api.php → SalesInvoiceController@store
    ↓
StoreSalesInvoiceRequest (Validation)
    ↓ (Success)
SalesInvoiceController
    ↓
CreateSalesInvoiceAction.execute()
├── DB::transaction begins
├── SalesInvoiceRepository.create()
├── SalesInvoiceRepository.addItems() [Bulk Insert]
├── AdjustInventoryAction.execute() [Bulk Update]
├── CreateSalesJournalEntryAction.execute()
│   ├── AccountMap.getMultipleAccountIds() [Cached]
│   ├── JournalEntryRepository.create() [Bulk Insert]
│   └── Ensure debits = credits
├── SalesInvoiceRepository.setJournalEntry() [Event-less]
└── Return fully loaded invoice
    ↓
SalesInvoiceResource.toArray()
    ↓
JSON Response
```

---

## Section 3: The "Risk Assessment" - Critical Files & Potential Failure Points

### The "Heart & Brain" - High-Sensitivity Files

#### `CreateSalesInvoiceAction.php` - The "Heart"
**Why it's sensitive:** This Action orchestrates the entire sales transaction. An error here affects finances, inventory, and customer records simultaneously.

**Potential Errors:**
- Logic error in `calculateTotals()` affecting pricing
- Incorrect sequence of operations (e.g., adjusting inventory before creating invoice)
- Transaction rollback failures leaving partial data
- Memory issues with large item arrays

**Testing:** Covered by `AccountingEngineIntegrityTest::test_sales_cycle_creates_proper_accounting_entries`

#### `CreateSalesJournalEntryAction.php` - The "Financial Brain"
**Why it's sensitive:** This is where money is recorded. Incorrect journal entries can destroy financial reporting.

**Potential Errors:**
- Unbalanced entries (debits ≠ credits) - caught by `JournalEntryService::calculateTotals()`
- Wrong account IDs from `AccountMap` leading to incorrect financial categorization
- Missing or incorrect journal lines for complex transactions

**Testing:** Verified by journal entry balance checks in integrity tests

#### `ChartOfAccountsSeeder.php` - The "Constitution"
**Why it's sensitive:** Defines the entire financial structure. A missing account or wrong relationship breaks the entire accounting system.

**Potential Errors:**
- Missing `account_category` field (as we just fixed)
- Incorrect `system_name` preventing `AccountMap` from finding accounts
- Wrong parent-child relationships affecting reporting hierarchies

**Testing:** `AccountingEngineIntegrityTest::test_seeder_is_idempotent` ensures safe re-runs

#### `AccountMap.php` - The "Central Nervous System"
**Why it's sensitive:** Every financial transaction depends on correct account ID lookups. A failure here breaks all accounting.

**Potential Errors:**
- Cache corruption or missing cache entries
- Database changes not reflected in cache
- Exception handling failures for missing accounts

**Testing:** `AccountingEngineIntegrityTest::test_account_map_returns_correct_ids`

### The "Gatekeepers & Connectors" - Common Failure Points

#### `StoreSalesInvoiceRequest.php` - The "Front Gate"
**Why it's a failure point:** Catches 90% of user input errors before they reach business logic.

**Common Errors:**
- Validation rules too strict (blocking valid data)
- Validation rules too loose (allowing invalid data through)
- Missing required fields in complex nested validation

**Debugging:** Check validation error messages in API responses

#### `SalesInvoiceRepository.php` / `JournalEntryRepository.php` - The "Database Connectors"
**Why they are failure points:** Only components that write to database. All data corruption starts here.

**Common Errors:**
- `NOT NULL constraint failed` (missing required fields)
- Foreign key constraint violations
- Bulk insert failures with malformed data arrays

**Debugging:** Check the data arrays passed to `create()` and `insert()` methods

#### `routes/api.php` - The "Main Switchboard"
**Why it's a failure point:** Routes connect the outside world to our controllers.

**Common Errors:**
- Incorrect middleware blocking requests
- Typo in route definition
- Missing route model binding

**Debugging:** Use `php artisan route:list` to verify route registration

#### `ChartOfAccountObserver.php` - The "Silent Updater"
**Why it's a failure point:** Automatically maintains path/depth relationships on model events.

**Common Errors:**
- Infinite loops in complex hierarchies (why it's disabled in tests)
- Incorrect path calculations
- Performance issues with large account trees

**Debugging:** Temporarily disable in `AppServiceProvider` to isolate issues

### Debugging Starting Points (A "Where to Look First" Guide)

| Error Symptom | Primary Location | Secondary Check | Testing Command |
|---------------|------------------|-----------------|-----------------|
| `422 Unprocessable Content` | `StoreSalesInvoiceRequest.php` | Validation rules | Manual API testing |
| `500 Server Error` during sale | `CreateSalesInvoiceAction.php` | Transaction logic | `php artisan test --filter=test_sales_cycle_creates_proper_accounting_entries` |
| Wrong accounting amounts | `CreateSalesJournalEntryAction.php` | Account calculations | Journal entry balance checks |
| Seeder failures | `ChartOfAccountsSeeder.php` | Data structure | `php artisan db:seed --class=ChartOfAccountsSeeder` |
| `NOT NULL constraint failed` | Repository `create()` methods | Data array structure | Check database schema |
| Account lookup failures | `AccountMap.php` | Cache logic | `php artisan test --filter=test_account_map_returns_correct_ids` |
| Path/depth issues | `ChartOfAccountObserver.php` | Hierarchy logic | Observer unit tests |

### Emergency Recovery Procedures

1. **If database is corrupted:** Roll back to last good backup
2. **If seeder fails:** Check `ChartOfAccountsSeeder.php` for missing fields
3. **If transactions fail:** Verify all repositories return expected data
4. **If performance degrades:** Check `AccountMap` cache and bulk operations
5. **If tests fail:** Run `AccountingEngineIntegrityTest` to isolate issues

This guide serves as your single source of truth for understanding, maintaining, and extending the ERP Core. When in doubt, start with the component roles table and work your way through the debugging guide. The system is designed to fail fast and fail clearly - use that to your advantage.