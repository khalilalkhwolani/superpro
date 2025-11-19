<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\ChartOfAccount;
use App\Models\SalesInvoice;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Branch;
use App\Models\Warehouse;
use App\Services\Accounting\AccountMap;
use App\Actions\CreateSalesInvoiceAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;

class AccountingEngineIntegrityTest extends TestCase
{
    use RefreshDatabase;

    protected $accountMap;
    protected $createSalesInvoiceAction;
    protected $user;

    protected function setUp(): void
    {
        parent::setUp();

        // Create a test user and authenticate
        $this->user = \App\Models\User::factory()->create();
        $this->actingAs($this->user, 'api');

        // Create a default currency if it doesn't exist
        \App\Models\Currency::firstOrCreate(
            ['id' => 1],
            ['code' => 'SAR', 'name' => 'Saudi Riyal', 'symbol' => 'SAR', 'is_active' => true]
        );

        $this->accountMap = app(AccountMap::class);
        $this->createSalesInvoiceAction = app(CreateSalesInvoiceAction::class);

        // Run the seeder to set up accounts
        Artisan::call('db:seed', ['--class' => 'ChartOfAccountsSeeder']);
    }

    /**
     * Test that the seeder is idempotent
     */
    public function test_seeder_is_idempotent()
    {
        $initialCount = ChartOfAccount::count();

        // Run seeder again
        Artisan::call('db:seed', ['--class' => 'ChartOfAccountsSeeder']);

        $finalCount = ChartOfAccount::count();

        $this->assertEquals($initialCount, $finalCount, 'Seeder should be idempotent');
    }

    /**
     * Test that AccountMap returns correct IDs for critical accounts
     */
    public function test_account_map_returns_correct_ids()
    {
        $accounts = [
            'Accounts Receivable',
            'Sales Revenue',
            'Cost of Goods Sold',
            'Inventory',
            'VAT Payable',
            'Sales Discounts',
        ];

        foreach ($accounts as $systemName) {
            $accountId = $this->accountMap->getAccountId($systemName);
            $this->assertIsInt($accountId, "Account ID for {$systemName} should be an integer");

            $account = ChartOfAccount::find($accountId);
            $this->assertNotNull($account, "Account {$systemName} should exist");
            $this->assertEquals($systemName, $account->system_name, "Account system_name should match");
            $this->assertTrue($account->is_active, "Account {$systemName} should be active");
        }
    }

    /**
     * Test that ChartOfAccountObserver correctly calculates path and depth
     * NOTE: Observer is currently disabled to prevent memory leaks during testing
     */
    public function test_observer_correctly_calculates_path()
    {
        $this->markTestSkipped('ChartOfAccountObserver is disabled to prevent memory leaks during testing');
    }

    /**
     * Test that sales cycle creates proper journal entries and inventory adjustments
     */
    public function test_sales_cycle_creates_proper_accounting_entries()
    {
        // Create test data
        $branch = Branch::factory()->create();
        $warehouse = Warehouse::factory()->create();
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();

        // Create inventory for the product
        \App\Models\Inventory::create([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => 100,
            'reserved_quantity' => 0,
            'last_updated' => now(),
        ]);

        // Create a unit first
        $unit = \App\Models\Unit::factory()->create();

        // Create product price
        \App\Models\ProductPrice::create([
            'product_id' => $product->id,
            'unit_id' => $unit->id,
            'branch_id' => $branch->id,
            'cost_price' => 50.00,
            'selling_price' => 75.00,
            'is_active' => true,
            'effective_date' => now(),
        ]);

        $invoiceData = [
            'customer_id' => $customer->id,
            'branch_id' => $branch->id,
            'warehouse_id' => $warehouse->id,
            'invoice_date' => now()->format('Y-m-d'),
            'due_date' => now()->addDays(30)->format('Y-m-d'),
            'payment_type' => 'credit',
            'source' => 'api',
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 2,
                    'unit_price' => 75.00,
                    'discount_percent' => 0,
                    'tax_percent' => 0,
                    'cost_price' => 50.00,
                    'total' => 150.00,
                ],
            ],
        ];

        // Execute the sales invoice creation
        $invoice = $this->createSalesInvoiceAction->execute($invoiceData);

        // Verify invoice was created
        $this->assertInstanceOf(SalesInvoice::class, $invoice);
        $this->assertEquals(150.00, $invoice->grand_total);

        // Verify journal entry was created
        $this->assertNotNull($invoice->journal_entry_id);
        $journalEntry = $invoice->journalEntry;
        $this->assertNotNull($journalEntry);

        // Verify journal entry lines balance
        $totalDebit = $journalEntry->journalEntryLines->sum('debit_amount');
        $totalCredit = $journalEntry->journalEntryLines->sum('credit_amount');
        $this->assertEquals($totalDebit, $totalCredit, 'Journal entry should balance');

        // Verify inventory was adjusted
        $inventory = \App\Models\Inventory::where('product_id', $product->id)
            ->where('warehouse_id', $warehouse->id)
            ->first();
        $this->assertNotNull($inventory);
        $this->assertEquals(98, $inventory->quantity, 'Inventory should be reduced by 2 units');
    }

    /**
     * Test that AccountMap throws exception for non-existent accounts
     */
    public function test_account_map_throws_exception_for_missing_accounts()
    {
        $this->expectException(\Exception::class);
        $this->accountMap->getAccountId('NonExistentAccount');
    }

    /**
     * Test that system accounts are properly cached
     */
    public function test_account_map_caching_works()
    {
        // First call should warm the cache
        $accountId1 = $this->accountMap->getAccountId('Sales Revenue');

        // Second call should use cache
        $accountId2 = $this->accountMap->getAccountId('Sales Revenue');

        $this->assertEquals($accountId1, $accountId2, 'Cached result should match');

        // Clear cache and verify it still works
        $this->accountMap->clearCache();
        $accountId3 = $this->accountMap->getAccountId('Sales Revenue');
        $this->assertEquals($accountId1, $accountId3, 'Result after cache clear should match');
    }

    /**
     * Test integration with inventory adjustments
     */
    public function test_integration_with_inventory_adjustments()
    {
        // Create test data
        $branch = Branch::factory()->create();
        $warehouse = Warehouse::factory()->create();
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();

        // Create initial inventory
        $initialQuantity = 50;
        \App\Models\Inventory::create([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => $initialQuantity,
            'reserved_quantity' => 0,
            'last_updated' => now(),
        ]);

        // Create a unit first
        $unit = \App\Models\Unit::factory()->create();

        // Create product price
        \App\Models\ProductPrice::create([
            'product_id' => $product->id,
            'unit_id' => $unit->id,
            'branch_id' => $branch->id,
            'cost_price' => 20.00,
            'selling_price' => 30.00,
            'is_active' => true,
            'effective_date' => now(),
        ]);

        $invoiceData = [
            'customer_id' => $customer->id,
            'branch_id' => $branch->id,
            'warehouse_id' => $warehouse->id,
            'invoice_date' => now()->format('Y-m-d'),
            'payment_type' => 'credit',
            'source' => 'api',
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 5,
                    'unit_price' => 30.00,
                    'discount_percent' => 0,
                    'tax_percent' => 0,
                    'cost_price' => 20.00,
                    'total' => 150.00,
                ],
            ],
        ];

        // Execute sales
        $invoice = $this->createSalesInvoiceAction->execute($invoiceData);

        // Verify inventory reduction
        $inventory = \App\Models\Inventory::where('product_id', $product->id)
            ->where('warehouse_id', $warehouse->id)
            ->first();

        $this->assertEquals($initialQuantity - 5, $inventory->quantity,
            'Inventory should be reduced by sold quantity');

        // Verify journal entry includes COGS
        $journalEntry = $invoice->journalEntry;
        $cogsLines = $journalEntry->journalEntryLines->filter(function ($line) {
            $account = $line->account;
            return $account && $account->system_name === 'Cost of Goods Sold';
        });

        $this->assertCount(1, $cogsLines, 'Should have one COGS journal line');
        $this->assertEquals(100.00, $cogsLines->first()->debit_amount, 'COGS should be 5 units * 20 cost = 100');
    }
}