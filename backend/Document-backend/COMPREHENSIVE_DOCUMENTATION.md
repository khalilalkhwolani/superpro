# ERP Core API - Comprehensive Documentation

## Table of Contents
1. [System Overview](#system-overview)
2. [Architecture & Design Philosophy](#architecture--design-philosophy)
3. [Models & Database Schema](#models--database-schema)
4. [Controllers & API Endpoints](#controllers--api-endpoints)
5. [Actions & Business Logic](#actions--business-logic)
6. [Repositories & Data Access](#repositories--data-access)
7. [Services & Utilities](#services--utilities)
8. [Tests & Validation](#tests--validation)
9. [Migrations & Seeders](#migrations--seeders)
10. [Production Readiness Plan](#production-readiness-plan)

---

## System Overview

The ERP Core API is a comprehensive Enterprise Resource Planning system built with Laravel 11, designed to manage sales, inventory, accounting, and customer relationships. The system follows clean architecture principles with separation of concerns, emphasizing performance, reliability, and maintainability.

### Key Features
- **Sales Management**: Complete sales cycle with invoice generation, inventory adjustment, and accounting integration
- **Inventory Management**: Stock tracking, adjustments, transfers, and stocktakes
- **Accounting Engine**: Double-entry bookkeeping with automated journal entries
- **Customer Management**: CRM features with segmentation, payments, and loyalty programs
- **Supplier Management**: Purchase orders, goods receipts, and supplier payments
- **Multi-branch Support**: Branch-specific operations and reporting
- **Role-based Access Control**: Comprehensive permissions system

---

## Architecture & Design Philosophy

### Core Principles
1. **"Explicit over Implicit"**: All business rules and side effects are explicitly coded
2. **"Single Responsibility"**: Each class has one clear purpose
3. **"Performance by Design"**: Built for scale with bulk operations and caching
4. **"Database as Data Store"**: Business logic resides in application layers

### Component Architecture
```
HTTP Request → Controller → Action → Repository/Service → Database
                      ↓
                 Resource → JSON Response
```

### Action Pattern
Actions orchestrate complex business transactions, ensuring atomicity and testability:
- Coordinate multi-step operations within database transactions
- Maintain separation between HTTP handling and business logic
- Provide clear failure points for debugging

---

## Models & Database Schema

### Core Models

#### Customer Model
```php
class Customer extends Model
{
    protected $fillable = [
        'customer_code', 'name', 'email', 'phone', 'address',
        'city', 'customer_type', 'tax_id', 'credit_limit',
        'current_balance', 'loyalty_points', 'is_active',
        'created_by', 'chart_of_account_id'
    ];

    // Relationships
    public function salesInvoices() { return $this->hasMany(SalesInvoice::class); }
    public function receivables() { return $this->hasMany(Receivable::class); }
    public function customerPayments() { return $this->hasMany(CustomerPayment::class); }
    public function chartOfAccount() { return $this->belongsTo(ChartOfAccount::class); }

    // Scopes
    public function scopeRetail($query) { return $query->where('customer_type', 'retail'); }
    public function scopeActive($query) { return $query->where('is_active', true); }
}
```

#### SalesInvoice Model
```php
class SalesInvoice extends Model
{
    protected $fillable = [
        'invoice_number', 'branch_id', 'customer_id', 'user_id',
        'cash_register_id', 'cash_register_session_id', 'invoice_date',
        'due_date', 'subtotal', 'tax_amount', 'discount_amount',
        'shipping_amount', 'grand_total', 'paid_amount', 'status',
        'source', 'notes', 'journal_entry_id'
    ];

    // Accessor
    public function getDueAmountAttribute() {
        return $this->grand_total - $this->paid_amount;
    }

    // Relationships
    public function customer() { return $this->belongsTo(Customer::class); }
    public function salesInvoiceItems() { return $this->hasMany(SalesInvoiceItem::class, 'sales_invoice_id'); }
    public function journalEntry() { return $this->belongsTo(JournalEntry::class); }

    // Scopes
    public function scopeDraft($query) { return $query->where('status', 'draft'); }
    public function scopePaid($query) { return $query->where('status', 'paid'); }
}
```

### Other Key Models
- **Product**: Core product catalog with variants, pricing, and inventory
- **Inventory**: Stock levels by warehouse and product
- **ChartOfAccount**: Hierarchical accounting structure
- **JournalEntry**: Double-entry accounting transactions
- **Branch**: Multi-branch support
- **User**: Authentication and authorization
- **Supplier**: Vendor management
- **PurchaseOrder**: Procurement management

---

## Controllers & API Endpoints

### Authentication Controller
```php
class AuthController extends Controller
{
    public function login(Request $request)    // POST /api/login
    public function register(Request $request) // POST /api/register
    public function logout(Request $request)   // POST /api/logout
    public function user(Request $request)     // GET /api/user
}
```

### Sales Management
```php
class SalesInvoiceController extends Controller
{
    public function index()     // GET /api/sales-invoices
    public function store(StoreSalesInvoiceRequest $request, CreateSalesInvoiceAction $action)
    public function show(SalesInvoice $salesInvoice)   // GET /api/sales-invoices/{id}
    public function update(Request $request, SalesInvoice $salesInvoice)
    public function destroy(SalesInvoice $salesInvoice) // DELETE /api/sales-invoices/{id}
}
```

### Inventory Management
```php
class InventoryController extends Controller
{
    public function index(Request $request) // GET /api/inventory
}

class StocktakeController extends Controller
{
    public function index()     // GET /api/stocktakes
    public function store(Request $request)
    public function recordCount(Request $request, Stocktake $stocktake)
    public function complete(Request $request, Stocktake $stocktake)
}
```

### Accounting
```php
class ChartOfAccountController extends Controller
{
    public function index(): JsonResponse     // GET /api/chart-of-accounts
    public function active(Request $request): JsonResponse
    public function store(StoreChartOfAccountRequest $request)
    public function update(UpdateChartOfAccountRequest $request, ChartOfAccount $chartOfAccount)
}

class JournalEntryController extends Controller
{
    public function store(Request $request) // POST /api/journal-entries
}
```

### Customer Management
```php
class CustomerController extends Controller
{
    public function index()     // GET /api/customers
    public function store(Request $request)
    public function show(Customer $customer)   // GET /api/customers/{id}
    public function update(Request $request, Customer $customer)
    public function destroy(Customer $customer) // DELETE /api/customers/{id}
}

class CustomerPaymentController extends Controller
{
    public function store(Request $request) // POST /api/customer-payments
    public function index(Request $request) // GET /api/customer-payments
    public function show(CustomerPayment $customerPayment)
}
```

---

## Actions & Business Logic

### CreateSalesInvoiceAction
Orchestrates the complete sales transaction:
```php
class CreateSalesInvoiceAction
{
    public function execute(array $validatedData): SalesInvoice
    {
        return DB::transaction(function () use ($validatedData) {
            // Generate invoice number
            $invoiceNumber = $this->generateInvoiceNumber();

            // Create invoice data
            $invoiceData = $this->prepareInvoiceData($validatedData, $invoiceNumber);

            // Create invoice
            $invoice = $this->salesInvoiceRepository->create($invoiceData);

            // Bulk insert items
            $this->salesInvoiceRepository->addItems($invoice, $validatedData['items']);

            // Adjust inventory
            $this->adjustInventoryAction->execute($validatedData['items']);

            // Create journal entry
            $journalEntry = $this->createSalesJournalEntryAction->execute($invoice, $validatedData['items']);

            // Link journal entry
            $this->salesInvoiceRepository->setJournalEntry($invoice->id, $journalEntry->id);

            return $this->salesInvoiceRepository->findWithRelations($invoice->id, [...]);
        });
    }
}
```

### CreateSalesJournalEntryAction
Handles financial recording:
```php
class CreateSalesJournalEntryAction
{
    public function execute(SalesInvoice $invoice, array $items): JournalEntry
    {
        $totalCogs = $this->calculateTotalCogs($items);
        $accountIds = $this->accountMap->getMultipleAccountIds([...]);

        $journalLines = $this->buildJournalLines($invoice, $accountIds, $totalCogs);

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
}
```

### AdjustInventoryAction
Manages stock levels:
```php
class AdjustInventoryAction
{
    public function execute(array $items, string $movementType = 'sale', int $referenceId = null): void
    {
        // Adjust warehouse inventory
        $this->adjustWarehouseInventory($warehouseId, $items, $movementType, $referenceId);

        // Create inventory movements
        $this->createInventoryMovements($warehouseId, $items, $movementType, $referenceId);
    }
}
```

---

## Repositories & Data Access

### SalesInvoiceRepository
```php
class SalesInvoiceRepository
{
    public function create(array $data): SalesInvoice
    {
        return SalesInvoice::create($data);
    }

    public function addItems(SalesInvoice $invoice, array $items): bool
    {
        $invoiceItems = [];
        foreach ($items as $item) {
            $invoiceItems[] = [
                'sales_invoice_id' => $invoice->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total' => $item['quantity'] * $item['unit_price'],
            ];
        }
        return SalesInvoiceItem::insert($invoiceItems);
    }

    public function setJournalEntry(int $invoiceId, int $journalEntryId): bool
    {
        return SalesInvoice::where('id', $invoiceId)
            ->update(['journal_entry_id' => $journalEntryId]);
    }

    public function findWithRelations(int $id, array $relations = []): ?SalesInvoice
    {
        return SalesInvoice::with($relations)->find($id);
    }
}
```

### JournalEntryRepository
```php
class JournalEntryRepository
{
    public function create(array $data): JournalEntry
    {
        $journalEntry = JournalEntry::create(Arr::except($data, ['lines']));
        $this->createLines($journalEntry, $data['lines']);
        return $journalEntry;
    }

    private function createLines(JournalEntry $journalEntry, array $lines): void
    {
        $lineData = [];
        foreach ($lines as $line) {
            $lineData[] = array_merge($line, ['journal_entry_id' => $journalEntry->id]);
        }
        JournalEntryLine::insert($lineData);
    }
}
```

---

## Services & Utilities

### AccountMap Service
Provides cached account ID lookups:
```php
class AccountMap
{
    public function getBySystemName(string $systemName): ?ChartOfAccount
    {
        return Cache::rememberForever("account.{$systemName}",
            fn() => ChartOfAccount::where('system_name', $systemName)->first()
        );
    }

    public function getMultipleAccountIds(array $systemNames): array
    {
        $accounts = $this->getMultipleBySystemNames($systemNames);
        return collect($accounts)->pluck('id', 'system_name')->toArray();
    }

    public function clearCache(): void
    {
        Cache::flush();
    }
}
```

### JournalEntryService
Handles journal entry creation and validation:
```php
class JournalEntryService
{
    public function createJournalEntry(array $data): JournalEntry
    {
        $this->validateJournalEntryData($data);
        $totals = $this->calculateTotals($data['lines']);

        if ($totals['debit'] !== $totals['credit']) {
            throw new Exception('Journal entry must balance');
        }

        $journalEntry = JournalEntry::create([
            'entry_number' => $this->generateEntryNumber(),
            'entry_date' => $data['entry_date'],
            'description' => $data['description'],
            'total_debit' => $totals['debit'],
            'total_credit' => $totals['credit'],
        ]);

        $this->createJournalEntryLines($journalEntry, $data['lines']);
        return $journalEntry;
    }
}
```

### CustomerPaymentService
Manages customer payment processing:
```php
class CustomerPaymentService
{
    public function processPayment(array $data, int $userId): CustomerPayment
    {
        return DB::transaction(function () use ($data, $userId) {
            $payment = CustomerPayment::create([
                'customer_id' => $data['customer_id'],
                'amount' => $data['amount'],
                'payment_date' => $data['payment_date'],
                'payment_method' => $data['payment_method'],
                'reference_number' => $data['reference_number'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            // Create journal entry for payment
            $journalEntry = $this->createPaymentJournalEntry($payment, $customer);

            $payment->update(['journal_entry_id' => $journalEntry->id]);

            return $payment;
        });
    }
}
```

### InventoryService
Comprehensive inventory management:
```php
class InventoryService
{
    public function adjustInventory(int $productId, int $warehouseId, float $quantity, string $movementType, ...): void
    {
        // Update or create inventory record
        $inventory = Inventory::updateOrCreate(
            ['product_id' => $productId, 'warehouse_id' => $warehouseId],
            ['quantity' => DB::raw("quantity + {$quantity}")]
        );

        // Create movement record
        InventoryMovement::create([...]);
    }

    public function hasSufficientStock(array $items, int $warehouseId): bool
    {
        foreach ($items as $item) {
            $available = Inventory::where('product_id', $item['product_id'])
                ->where('warehouse_id', $warehouseId)
                ->value('quantity') ?? 0;

            if ($available < $item['quantity']) {
                return false;
            }
        }
        return true;
    }
}
```

---

## Tests & Validation

### Key Test Classes

#### AccountingEngineIntegrityTest
```php
class AccountingEngineIntegrityTest extends TestCase
{
    public function test_sales_cycle_creates_proper_accounting_entries()
    {
        // Setup test data
        $this->createTestData();

        // Create sales invoice
        $response = $this->postJson('/api/sales-invoices', $this->getValidSalesData());

        // Assertions
        $response->assertStatus(201);
        $this->assertDatabaseHas('journal_entries', [...]);
        $this->assertDatabaseHas('journal_entry_lines', [...]);
    }

    public function test_account_map_returns_correct_ids()
    {
        $this->seed(ChartOfAccountsSeeder::class);

        $accountMap = app(AccountMap::class);
        $accountId = $accountMap->getBySystemName('Accounts Receivable')->id;

        $this->assertEquals(1, $accountId); // Assuming seeded ID
    }
}
```

#### SalesCycleTest
```php
class SalesCycleTest extends TestCase
{
    public function test_cash_sale_creates_correct_journal_entries()
    {
        // Setup
        $this->createRolesAndPermissions();
        $this->createTestData();
        $this->createChartOfAccounts();

        // Execute sale
        $saleData = [...]; // Valid sale data
        $response = $this->actingAs($this->user)->postJson('/api/sales-invoices', $saleData);

        // Verify
        $response->assertStatus(201);
        $this->assertJournalEntryBalanced($response->json('data.journal_entry_id'));
    }

    public function test_insufficient_stock_prevents_sale()
    {
        // Setup low stock
        Inventory::where('product_id', 1)->update(['quantity' => 0]);

        // Attempt sale
        $response = $this->postJson('/api/sales-invoices', $saleData);

        $response->assertStatus(422);
        $this->assertStringContains('Insufficient stock', $response->json('message'));
    }
}
```

#### GoodsReceiptTest
```php
class GoodsReceiptTest extends TestCase
{
    public function test_authorized_user_can_process_goods_receipt_with_accounting_integration()
    {
        // Setup
        $this->createPermissionsAndRoles();
        $this->createTestData();
        $this->createAuthorizedUser();

        // Create goods receipt
        $receiptData = [...];
        $response = $this->actingAs($this->authorizedUser)
            ->postJson('/api/goods-receipts', $receiptData);

        // Assertions
        $response->assertStatus(201);
        $this->assertDatabaseHas('goods_receipts', [...]);
        $this->assertDatabaseHas('journal_entries', [...]);
    }
}
```

### Test Coverage Areas
- **Sales Cycle**: Complete transaction flow with accounting
- **Inventory Management**: Stock adjustments and validations
- **Accounting Integrity**: Balanced journal entries
- **Authorization**: Role-based access control
- **Data Validation**: Input sanitization and business rules
- **Performance**: Bulk operations and caching

---

## Migrations & Seeders

### Key Migrations

#### Sales Invoices Migration
```php
Schema::create('sales_invoices', function (Blueprint $table) {
    $table->id();
    $table->string('invoice_number')->unique();
    $table->foreignId('branch_id')->constrained();
    $table->foreignId('customer_id')->constrained();
    $table->foreignId('user_id')->constrained();
    $table->foreignId('cash_register_id')->nullable()->constrained();
    $table->foreignId('cash_register_session_id')->nullable()->constrained('cash_sessions');
    $table->date('invoice_date');
    $table->date('due_date')->nullable();
    $table->decimal('subtotal', 15, 2);
    $table->decimal('tax_amount', 15, 2)->default(0);
    $table->decimal('discount_amount', 15, 2)->default(0);
    $table->decimal('shipping_amount', 15, 2)->default(0);
    $table->decimal('grand_total', 15, 2);
    $table->decimal('paid_amount', 15, 2)->default(0);
    $table->enum('status', ['draft', 'confirmed', 'paid', 'partially_paid', 'overdue', 'cancelled', 'returned']);
    $table->enum('source', ['pos', 'online', 'mobile', 'api'])->default('api');
    $table->text('notes')->nullable();
    $table->foreignId('journal_entry_id')->nullable()->constrained();
    $table->timestamps();
    $table->softDeletes();
});
```

#### Chart of Accounts Migration
```php
Schema::create('chart_of_accounts', function (Blueprint $table) {
    $table->id();
    $table->string('account_code')->unique();
    $table->string('account_name');
    $table->string('system_name')->nullable()->unique();
    $table->enum('account_type', ['asset', 'liability', 'equity', 'revenue', 'expense']);
    $table->enum('account_category', ['current', 'non_current', 'operating', 'non_operating']);
    $table->foreignId('parent_id')->nullable()->constrained('chart_of_accounts');
    $table->string('path')->nullable();
    $table->integer('depth')->default(0);
    $table->boolean('is_active')->default(true);
    $table->foreignId('currency_id')->constrained();
    $table->timestamps();
});
```

### Important Seeders

#### ChartOfAccountsSeeder
```php
class ChartOfAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'account_code' => '1000',
                'account_name' => 'Cash',
                'system_name' => 'Cash',
                'account_type' => 'asset',
                'account_category' => 'current',
            ],
            [
                'account_code' => '1100',
                'account_name' => 'Accounts Receivable',
                'system_name' => 'Accounts Receivable',
                'account_type' => 'asset',
                'account_category' => 'current',
            ],
            // ... more accounts
        ];

        foreach ($accounts as $account) {
            ChartOfAccount::create($account);
        }

        $this->setupParentRelationships();
        $this->calculatePathsAndDepths();
    }
}
```

#### RolesAndPermissionsSeeder
```php
class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'create-sales-invoice',
            'view-sales-invoice',
            'edit-sales-invoice',
            'delete-sales-invoice',
            'manage-inventory',
            'manage-accounts',
            // ... more permissions
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'Administrator']);
        $managerRole = Role::firstOrCreate(['name' => 'Manager']);
        $cashierRole = Role::firstOrCreate(['name' => 'Cashier']);

        // Assign permissions to roles
        $adminRole->permissions()->sync(Permission::all());
        $managerRole->permissions()->sync([...]);
        $cashierRole->permissions()->sync([...]);
    }
}
```

---

## Production Readiness Plan

### Current Status Assessment
✅ **Completed Components:**
- Core sales cycle with accounting integration
- Inventory management system
- Customer and supplier management
- Basic authentication and authorization
- Comprehensive test suite
- Database schema and seeders

⚠️ **Partially Implemented:**
- Multi-branch support (basic structure exists)
- Advanced reporting (basic models exist)
- Promotions and loyalty (service exists)
- End-of-day reporting (model exists)

❌ **Missing Components:**
- Frontend user interface
- Advanced analytics and dashboards
- Email notifications
- API rate limiting and throttling
- Comprehensive logging and monitoring
- Backup and recovery procedures
- Performance optimization
- Security hardening

### Phase 1: Core Completion (2-3 weeks)
**Milestones:**
1. **Complete Multi-branch Functionality**
   - Implement branch-specific inventory isolation
   - Add branch-based reporting
   - Test cross-branch operations

2. **Enhance Accounting Engine**
   - Add account balance calculations
   - Implement period-end closings
   - Add financial statement generation

3. **Complete Inventory Features**
   - Implement automatic reorder points
   - Add batch/lot tracking
   - Enhance stocktake workflow

**Requirements:**
- Additional migrations for branch isolation
- Enhanced AccountMap service
- New repository methods

### Phase 2: Advanced Features (3-4 weeks)
**Milestones:**
1. **Reporting System**
   - Sales performance reports
   - Inventory turnover analysis
   - Customer profitability reports
   - Financial statements

2. **Promotions & Loyalty**
   - Complete coupon system
   - Loyalty point calculations
   - Automated promotions

3. **Supplier Management**
   - Complete purchase order workflow
   - Supplier performance tracking
   - Automated payments

**Requirements:**
- Report generation service
- Advanced query builders
- Email notification system

### Phase 3: User Interface (4-5 weeks)
**Milestones:**
1. **Admin Dashboard**
   - Real-time metrics
   - User management interface
   - System configuration

2. **POS System**
   - Touch-friendly interface
   - Receipt printing
   - Cash management

3. **Customer Portal**
   - Order history
   - Payment processing
   - Account management

**Requirements:**
- React/Vue.js frontend
- API documentation
- Mobile responsiveness

### Phase 4: Production Readiness (2-3 weeks)
**Milestones:**
1. **Security Hardening**
   - Input validation
   - SQL injection prevention
   - XSS protection
   - Rate limiting

2. **Performance Optimization**
   - Database indexing
   - Query optimization
   - Caching strategy
   - CDN integration

3. **Monitoring & Logging**
   - Error tracking
   - Performance monitoring
   - Audit trails
   - Backup automation

**Requirements:**
- Security audit
- Load testing
- Monitoring tools (Sentry, DataDog)
- Backup solutions

### Phase 5: Deployment & Launch (1-2 weeks)
**Milestones:**
1. **Environment Setup**
   - Production server configuration
   - SSL certificate installation
   - Database optimization

2. **Data Migration**
   - Legacy system data import
   - Data validation
   - User training

3. **Go-Live Support**
   - Post-launch monitoring
   - User support
   - Bug fixes

**Requirements:**
- Cloud infrastructure (AWS/Azure)
- CI/CD pipeline
- Documentation completion

### Risk Assessment & Mitigation
**Technical Risks:**
- **Data Integrity**: Comprehensive testing and transaction management
- **Performance**: Database optimization and caching
- **Security**: Regular security audits and updates

**Business Risks:**
- **Scope Creep**: Strict milestone adherence
- **Resource Constraints**: Phased development approach
- **User Adoption**: Comprehensive training and documentation

### Success Metrics
- **Functional Completeness**: 100% of planned features implemented
- **Test Coverage**: >90% code coverage
- **Performance**: <500ms response time for 95% of requests
- **Security**: Zero critical vulnerabilities
- **User Satisfaction**: >90% user acceptance

### Resource Requirements
**Development Team:**
- 2-3 Backend Developers
- 1-2 Frontend Developers
- 1 QA Engineer
- 1 DevOps Engineer

**Infrastructure:**
- Production server (4-8 CPU cores, 16-32GB RAM)
- Database server (separate for high availability)
- Load balancer
- CDN for static assets

**Budget Considerations:**
- Development: $50,000 - $100,000
- Infrastructure: $500 - $2,000/month
- Third-party services: $200 - $1,000/month

This plan provides a structured approach to transform the current ERP core into a fully production-ready system, with clear milestones and measurable success criteria.