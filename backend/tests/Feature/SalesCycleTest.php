<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Category;
use App\Models\Warehouse;
use App\Models\ChartOfAccount;
use App\Models\SalesInvoice;
use App\Models\CustomerPayment;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use App\Models\User;
use App\Models\ProductPrice;
use App\Models\Inventory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SalesCycleTest extends TestCase
{
    use RefreshDatabase;

    protected $branch;
    protected $warehouse;
    protected $customer;
    protected $product1;
    protected $product2;
    protected $user;

    protected function setUp(): void
    {
        parent::setUp();

        // Create roles and permissions
        $this->createRolesAndPermissions();

        // Create test data
        $this->createTestData();
    }

    private function createRolesAndPermissions()
    {
        // Create permissions
        \Spatie\Permission\Models\Permission::create(['name' => 'create-sales-invoice']);
        \Spatie\Permission\Models\Permission::create(['name' => 'process-customer-payment']);

        // Create roles
        $admin = Role::create(['name' => 'admin']);

        // Assign permissions
        $admin->givePermissionTo(['create-sales-invoice', 'process-customer-payment']);
    }

    private function createTestData()
    {
        // Run the chart of accounts seeder to ensure system accounts exist
        $this->seed(\Database\Seeders\ChartOfAccountsSeeder::class);

        // Create branch first
        $this->branch = Branch::create([
            'code' => 'BR-MAIN',
            'name' => 'Main Branch',
            'address' => 'Main Street, 123',
            'phone' => '555-0100',
            'email' => 'main@example.com',
            'is_active' => true,
        ]);

        // Create user
        $this->user = User::create([
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password_hash' => bcrypt('password'),
            'full_name' => 'Test User',
            'branch_id' => $this->branch->id,
            'is_active' => true,
        ]);
        $this->user->assignRole('admin');

        // Create currency
        $currency = \App\Models\Currency::create([
            'code' => 'USD',
            'name' => 'US Dollar',
            'symbol' => '$',
            'exchange_rate' => 1.0,
            'is_active' => true,
        ]);

        // Create unit
        $unit = \App\Models\Unit::create([
            'name' => 'Piece',
            'abbreviation' => 'pcs',
            'symbol' => 'pcs',
            'is_active' => true,
        ]);

        // Create warehouse
        $this->warehouse = Warehouse::create([
            'code' => 'WH-001',
            'name' => 'Main Warehouse',
            'branch_id' => $this->branch->id,
            'address' => 'Warehouse Street, 456',
            'phone' => '555-0200',
            'is_active' => true,
        ]);

        // Create category
        $category = Category::create([
            'name' => 'Test Category',
            'description' => 'Test category for sales',
            'is_active' => true,
        ]);

        // Create products
        $this->product1 = Product::create([
            'sku' => 'PROD-001',
            'name' => 'Test Product 1',
            'category_id' => $category->id,
            'is_active' => true,
            'created_by' => $this->user->id,
        ]);

        $this->product2 = Product::create([
            'sku' => 'PROD-002',
            'name' => 'Test Product 2',
            'category_id' => $category->id,
            'is_active' => true,
            'created_by' => $this->user->id,
        ]);

        // Create product prices
        ProductPrice::create([
            'product_id' => $this->product1->id,
            'unit_id' => $unit->id,
            'branch_id' => $this->branch->id,
            'cost_price' => 50.00,
            'selling_price' => 75.00,
            'is_active' => true,
            'effective_date' => now(),
        ]);

        ProductPrice::create([
            'product_id' => $this->product2->id,
            'unit_id' => $unit->id,
            'branch_id' => $this->branch->id,
            'cost_price' => 30.00,
            'selling_price' => 45.00,
            'is_active' => true,
            'effective_date' => now(),
        ]);

        // Create inventory
        Inventory::create([
            'product_id' => $this->product1->id,
            'warehouse_id' => $this->warehouse->id,
            'quantity' => 100,
        ]);

        Inventory::create([
            'product_id' => $this->product2->id,
            'warehouse_id' => $this->warehouse->id,
            'quantity' => 100,
        ]);

        // Create customer - use system Accounts Receivable account
        $accountsReceivable = ChartOfAccount::where('system_name', 'Accounts Receivable')->first();
        $this->customer = Customer::create([
            'customer_code' => 'CUST-001',
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'phone' => '555-0300',
            'address' => 'Customer Street, 789',
            'customer_type' => 'retail',
            'credit_limit' => 1000.00,
            'current_balance' => 0,
            'loyalty_points' => 0,
            'is_active' => true,
            'created_by' => $this->user->id,
            'chart_of_account_id' => $accountsReceivable->id,
        ]);
    }

    private function createChartOfAccounts()
    {
        // Create main accounts
        $assets = ChartOfAccount::create([
            'account_code' => '1000',
            'account_name' => 'Assets',
            'account_type' => 'asset',
            'account_category' => 'asset',
            'is_active' => true,
            'parent_id' => null,
        ]);

        $liabilities = ChartOfAccount::create([
            'account_code' => '2000',
            'account_name' => 'Liabilities',
            'account_type' => 'liability',
            'account_category' => 'liability',
            'is_active' => true,
            'parent_id' => null,
        ]);

        $equity = ChartOfAccount::create([
            'account_code' => '3000',
            'account_name' => 'Equity',
            'account_type' => 'equity',
            'account_category' => 'equity',
            'is_active' => true,
            'parent_id' => null,
        ]);

        $revenue = ChartOfAccount::create([
            'account_code' => '4000',
            'account_name' => 'Revenue',
            'account_type' => 'revenue',
            'account_category' => 'revenue',
            'is_active' => true,
            'parent_id' => null,
        ]);

        $expenses = ChartOfAccount::create([
            'account_code' => '5000',
            'account_name' => 'Expenses',
            'account_type' => 'expense',
            'account_category' => 'expense',
            'is_active' => true,
            'parent_id' => null,
        ]);

        // Create sub-accounts
        $cash = ChartOfAccount::create([
            'account_code' => '1100',
            'account_name' => 'Cash and Cash Equivalents',
            'account_type' => 'asset',
            'account_category' => 'asset',
            'is_active' => true,
            'parent_id' => $assets->id,
        ]);

        $this->cashAccount = ChartOfAccount::create([
            'account_code' => '1110',
            'account_name' => 'Petty Cash',
            'system_name' => 'Cash on Hand',
            'account_type' => 'asset',
            'account_category' => 'asset',
            'is_active' => true,
            'parent_id' => $cash->id,
        ]);

        $receivables = ChartOfAccount::create([
            'account_code' => '1200',
            'account_name' => 'Accounts Receivable',
            'account_type' => 'asset',
            'account_category' => 'asset',
            'is_active' => true,
            'parent_id' => $assets->id,
        ]);

        $this->customerAccount = ChartOfAccount::create([
            'account_code' => '1210',
            'account_name' => 'Customer A/R - Test Customer',
            'account_type' => 'asset',
            'account_category' => 'asset',
            'is_active' => true,
            'parent_id' => $receivables->id,
        ]);

        $inventory = ChartOfAccount::create([
            'account_code' => '1300',
            'account_name' => 'Inventory',
            'system_name' => 'Inventory',
            'account_type' => 'asset',
            'account_category' => 'asset',
            'is_active' => true,
            'parent_id' => $assets->id,
        ]);

        $this->salesRevenueAccount = ChartOfAccount::create([
            'account_code' => '4100',
            'account_name' => 'Sales Revenue',
            'system_name' => 'Sales Revenue',
            'account_type' => 'revenue',
            'account_category' => 'revenue',
            'is_active' => true,
            'parent_id' => $revenue->id,
        ]);

        $cogs = ChartOfAccount::create([
            'account_code' => '5100',
            'account_name' => 'Cost of Goods Sold',
            'system_name' => 'Cost of Goods Sold',
            'account_type' => 'expense',
            'account_category' => 'expense',
            'is_active' => true,
            'parent_id' => $expenses->id,
        ]);

        // Additional accounts needed for journal entries
        ChartOfAccount::create([
            'account_code' => '5200',
            'account_name' => 'Sales Discounts',
            'system_name' => 'Sales Discounts',
            'account_type' => 'expense',
            'account_category' => 'expense',
            'is_active' => true,
            'parent_id' => $expenses->id,
        ]);

        ChartOfAccount::create([
            'account_code' => '4200',
            'account_name' => 'Shipping Revenue',
            'system_name' => 'Shipping Revenue',
            'account_type' => 'revenue',
            'account_category' => 'revenue',
            'is_active' => true,
            'parent_id' => $revenue->id,
        ]);

        ChartOfAccount::create([
            'account_code' => '4300',
            'account_name' => 'VAT Payable',
            'system_name' => 'VAT Payable',
            'account_type' => 'liability',
            'account_category' => 'liability',
            'is_active' => true,
            'parent_id' => $liabilities->id,
        ]);


    }

    public function test_cash_sale_creates_correct_journal_entries()
    {
        // Prepare cash sale data
        $saleData = [
            'customer_id' => $this->customer->id,
            'branch_id' => $this->branch->id,
            'warehouse_id' => $this->warehouse->id,
            'payment_type' => 'cash',
            'cash_account_id' => ChartOfAccount::where('system_name', 'Cash on Hand')->first()->id,
            'invoice_date' => now()->format('Y-m-d'),
            'items' => [
                [
                    'product_id' => $this->product1->id,
                    'quantity' => 2,
                    'unit_price' => 75.00,
                    'cost_price' => 50.00,
                    'discount_percent' => 0,
                    'tax_percent' => 0,
                ],
                [
                    'product_id' => $this->product2->id,
                    'quantity' => 1,
                    'unit_price' => 45.00,
                    'cost_price' => 30.00,
                    'discount_percent' => 5,
                    'tax_percent' => 0,
                ],
            ],
        ];

        // Make request
        $response = $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/sales-invoices', $saleData);

        // Assert response
        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'invoice_number',
                    'grand_total',
                    'journal_entry' => [
                        'id',
                        'entry_number',
                        'total_debit',
                        'total_credit',
                    ]
                ]
            ]);

        $invoice = $response->json()['data'];

        // Assert invoice was created
        $this->assertDatabaseHas('sales_invoices', [
            'invoice_number' => $invoice['invoice_number'],
            'customer_id' => $this->customer->id,
            'grand_total' => $invoice['grand_total'],
            'paid_amount' => $invoice['grand_total'], // Cash sale should be fully paid
        ]);

        // Assert journal entry was created and balanced
        $this->assertDatabaseHas('journal_entries', [
            'source_type' => 'sales_invoice',
            'source_id' => SalesInvoice::where('invoice_number', $invoice['invoice_number'])->first()->id,
        ]);

        $journalEntry = JournalEntry::where('source_type', 'sales_invoice')
            ->where('source_id', SalesInvoice::where('invoice_number', $invoice['invoice_number'])->first()->id)
            ->first();

        $this->assertEquals($journalEntry->total_debit, $journalEntry->total_credit);

        // Assert correct journal lines for cash sale
        // Debit: Cash Account (should be the account specified in the request)
        $this->assertDatabaseHas('journal_entry_lines', [
            'entry_id' => $journalEntry->id,
            'account_id' => ChartOfAccount::where('system_name', 'Cash on Hand')->first()->id,
            'debit_amount' => $invoice['grand_total'],
            'credit_amount' => 0,
        ]);

        // Credit: Sales Revenue
        $this->assertDatabaseHas('journal_entry_lines', [
            'entry_id' => $journalEntry->id,
            'account_id' => ChartOfAccount::where('system_name', 'Sales Revenue')->first()->id,
            'debit_amount' => 0,
            'credit_amount' => 195.00, // 2*75 + 1*45 = 150 + 45 = 195 (gross sales before discount)
        ]);

        // Assert inventory was reduced
        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => $this->product1->id,
            'warehouse_id' => $this->warehouse->id,
            'quantity' => -2,
            'movement_type' => 'sale',
        ]);
    }

    public function test_credit_sale_creates_correct_journal_entries()
    {
        // Prepare credit sale data
        $saleData = [
            'customer_id' => $this->customer->id,
            'branch_id' => $this->branch->id,
            'warehouse_id' => $this->warehouse->id,
            'payment_type' => 'credit',
            'invoice_date' => now()->format('Y-m-d'),
            'due_date' => now()->addDays(30)->format('Y-m-d'),
            'items' => [
                [
                    'product_id' => $this->product1->id,
                    'quantity' => 1,
                    'unit_price' => 75.00,
                    'cost_price' => 50.00,
                    'discount_percent' => 0,
                    'tax_percent' => 10,
                ],
            ],
        ];

        // Make request
        $response = $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/sales-invoices', $saleData);

        // Assert response
        $response->assertStatus(201);

        $invoice = $response->json()['data'];

        // Assert invoice was created with zero paid amount
        $this->assertDatabaseHas('sales_invoices', [
            'invoice_number' => $invoice['invoice_number'],
            'customer_id' => $this->customer->id,
            'paid_amount' => 0, // Credit sale should not be paid
        ]);

        // Assert journal entry was created
        $salesInvoice = SalesInvoice::where('invoice_number', $invoice['invoice_number'])->first();
        $journalEntry = $salesInvoice->journalEntry;

        $this->assertNotNull($journalEntry);
        $this->assertEquals($journalEntry->total_debit, $journalEntry->total_credit);

        // Assert correct journal lines for credit sale
        // Debit: Customer A/R Account
        $this->assertDatabaseHas('journal_entry_lines', [
            'entry_id' => $journalEntry->id,
            'account_id' => $this->customer->chart_of_account_id,
            'debit_amount' => $invoice['grand_total'],
            'credit_amount' => 0,
        ]);

        // Credit: Sales Revenue (subtotal before tax)
        $this->assertDatabaseHas('journal_entry_lines', [
            'entry_id' => $journalEntry->id,
            'account_id' => ChartOfAccount::where('system_name', 'Sales Revenue')->first()->id,
            'debit_amount' => 0,
            'credit_amount' => 75.00, // Subtotal before tax
        ]);

        // Credit: VAT Payable
        $this->assertDatabaseHas('journal_entry_lines', [
            'entry_id' => $journalEntry->id,
            'account_id' => ChartOfAccount::where('system_name', 'VAT Payable')->first()->id,
            'debit_amount' => 0,
            'credit_amount' => 7.50, // 10% of 75
        ]);
    }

    public function test_customer_payment_creates_correct_journal_entries()
    {
        // First create a credit sale
        $saleData = [
            'customer_id' => $this->customer->id,
            'branch_id' => $this->branch->id,
            'warehouse_id' => $this->warehouse->id,
            'payment_type' => 'credit',
            'invoice_date' => now()->format('Y-m-d'),
            'items' => [
                [
                    'product_id' => $this->product1->id,
                    'quantity' => 1,
                    'unit_price' => 75.00,
                    'cost_price' => 50.00,
                    'discount_percent' => 0,
                    'tax_percent' => 10,
                ],
            ],
        ];

        $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/sales-invoices', $saleData);

        // Now process payment
        $paymentData = [
            'customer_id' => $this->customer->id,
            'amount' => 82.50, // Full amount
            'payment_date' => now()->format('Y-m-d'),
            'cash_account_id' => ChartOfAccount::where('system_name', 'Cash on Hand')->first()->id,
            'notes' => 'Full payment for invoice',
        ];

        $response = $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/customer-payments', $paymentData);

        // Assert response
        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'customer_payment' => [
                    'id',
                    'reference_number',
                    'amount',
                    'journal_entry' => [
                        'id',
                        'entry_number',
                    ]
                ]
            ]);

        $payment = $response->json()['customer_payment'];

        // Assert payment was created
        $this->assertDatabaseHas('customer_payments', [
            'reference_number' => $payment['reference_number'],
            'customer_id' => $this->customer->id,
            'amount' => 82.50,
        ]);

        // Assert journal entry was created and balanced
        $customerPayment = CustomerPayment::where('reference_number', $payment['reference_number'])->first();
        $journalEntry = $customerPayment->journalEntry;

        $this->assertNotNull($journalEntry);
        $this->assertEquals($journalEntry->total_debit, $journalEntry->total_credit);

        // Assert correct journal lines for payment
        // Debit: Cash Account
        $this->assertDatabaseHas('journal_entry_lines', [
            'entry_id' => $journalEntry->id,
            'account_id' => ChartOfAccount::where('system_name', 'Cash on Hand')->first()->id,
            'debit_amount' => 82.50,
            'credit_amount' => 0,
        ]);

        // Credit: Customer A/R Account
        $this->assertDatabaseHas('journal_entry_lines', [
            'entry_id' => $journalEntry->id,
            'account_id' => $this->customer->chart_of_account_id,
            'debit_amount' => 0,
            'credit_amount' => 82.50,
        ]);
    }

    public function test_customer_balance_calculated_from_journal_entries()
    {
        // Create credit sale
        $saleData = [
            'customer_id' => $this->customer->id,
            'branch_id' => $this->branch->id,
            'warehouse_id' => $this->warehouse->id,
            'payment_type' => 'credit',
            'invoice_date' => now()->format('Y-m-d'),
            'items' => [
                [
                    'product_id' => $this->product1->id,
                    'quantity' => 1,
                    'unit_price' => 75.00,
                    'cost_price' => 50.00,
                    'discount_percent' => 0,
                    'tax_percent' => 10,
                ],
            ],
        ];

        $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/sales-invoices', $saleData);

        // Check that customer balance is calculated from journal entries
        $customerService = app(\App\Services\CustomerPaymentService::class);
        $balance = $customerService->getCustomerOutstandingBalance($this->customer->id);

        $this->assertEquals(82.50, $balance);

        // Process partial payment
        $paymentData = [
            'customer_id' => $this->customer->id,
            'amount' => 50.00,
            'payment_date' => now()->format('Y-m-d'),
            'cash_account_id' => ChartOfAccount::where('system_name', 'Cash on Hand')->first()->id,
        ];

        $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/customer-payments', $paymentData);

        // Check updated balance
        $updatedBalance = $customerService->getCustomerOutstandingBalance($this->customer->id);
        $this->assertEquals(32.50, $updatedBalance);
    }

    public function test_insufficient_stock_prevents_sale()
    {
        // Try to sell more than available stock
        $saleData = [
            'customer_id' => $this->customer->id,
            'branch_id' => $this->branch->id,
            'warehouse_id' => $this->warehouse->id,
            'payment_type' => 'cash',
            'cash_account_id' => ChartOfAccount::where('system_name', 'Cash on Hand')->first()->id,
            'invoice_date' => now()->format('Y-m-d'),
            'items' => [
                [
                    'product_id' => $this->product1->id,
                    'quantity' => 200, // More than available (100)
                    'unit_price' => 75.00,
                    'cost_price' => 50.00,
                    'discount_percent' => 0,
                    'tax_percent' => 10,
                ],
            ],
        ];

        $response = $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/sales-invoices', $saleData);

        // Assert validation fails
        $response->assertStatus(422);
    }

    public function test_payment_exceeds_outstanding_balance_is_rejected()
    {
        // Create small credit sale
        $saleData = [
            'customer_id' => $this->customer->id,
            'branch_id' => $this->branch->id,
            'warehouse_id' => $this->warehouse->id,
            'payment_type' => 'credit',
            'invoice_date' => now()->format('Y-m-d'),
            'items' => [
                [
                    'product_id' => $this->product1->id,
                    'quantity' => 1,
                    'unit_price' => 10.00,
                    'cost_price' => 5.00,
                    'discount_percent' => 0,
                    'tax_percent' => 0,
                ],
            ],
        ];

        $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/sales-invoices', $saleData);

        // Try to pay more than outstanding balance
        $paymentData = [
            'customer_id' => $this->customer->id,
            'amount' => 50.00, // More than the 10.00 owed
            'payment_date' => now()->format('Y-m-d'),
            'cash_account_id' => ChartOfAccount::where('system_name', 'Cash on Hand')->first()->id,
        ];

        $response = $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/customer-payments', $paymentData);

        // Assert payment is rejected
        $response->assertStatus(422);
    }
}
