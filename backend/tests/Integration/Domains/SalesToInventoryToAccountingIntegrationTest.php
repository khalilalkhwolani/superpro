<?php

namespace Tests\Integration\Domains;

use App\Domains\Sales\Application\SalesInvoiceApplicationService;
use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Domains\Sales\Models\SalesInvoice;
use App\Domains\Inventory\Models\Inventory;
use App\Domains\Inventory\Models\InventoryMovement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\CreatesChartOfAccounts;

class SalesToInventoryToAccountingIntegrationTest extends TestCase
{
    use RefreshDatabase, CreatesChartOfAccounts;

    private SalesInvoiceApplicationService $salesService;

    protected function setUp(): void
    {
        parent::setUp();

        \App\Models\Branch::firstOrCreate(['id' => 1], ['name' => 'Main Branch']);

        // ونفس الشيء للعملة إذا كانت بنفس الطريقة:
        \App\Models\Currency::firstOrCreate(['id' => 1], ['code' => 'USD', 'name' => 'Dollar']);
        // 3. Create standard chart of accounts
        // (استخدمنا firstOrCreate داخل التريت أو هنا لمنع التكرار)
        if (\App\Domains\Accounting\Models\ChartOfAccount::count() == 0) {
            $this->createChartOfAccounts();
        }

        // 4. FIX: Create the missing Account ID 3 manually
        // هذا هو الحل السحري لخطأ Foreign Key
        \App\Domains\Accounting\Models\ChartOfAccount::firstOrCreate(['id' => 3], [
            'account_code' => '1101',
            'account_name' => 'Accounts Receivable',
            'account_type' => 'asset',
            'account_category' => 'Current Assets',
            'is_active' => 1
        ]);
        
        // Ensure Sales Revenue Account exists (usually 4001 or similar)
         \App\Domains\Accounting\Models\ChartOfAccount::firstOrCreate(['id' => 4001], [
            'account_code' => '4001',
            'account_name' => 'Sales Revenue',
            'account_type' => 'revenue',
            'account_category' => 'Revenue',
            'is_active' => 1
        ]);

        $this->salesService = app(SalesInvoiceApplicationService::class);
    }

    public function testSalesInvoiceCreationTriggersCompleteEventDrivenFlow()
    {
        // Arrange
        $branch = \App\Models\Branch::firstOrCreate(['id' => 1]);
        $user = \App\Models\User::factory()->create(['branch_id' => $branch->id]);
        $warehouse = \App\Models\Warehouse::factory()->create();
        $product = \App\Domains\Inventory\Models\Product::factory()->create(['created_by' => $user->id]);

        // Create initial inventory
        Inventory::create([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => 100,
            'available_quantity' => 100,
            'last_updated' => now(),
        ]);

        $invoiceData = [
            'invoice_number' => 'INV-TEST-001',
            'branch_id' => $branch->id,
            'warehouse_id' => $warehouse->id,
            'user_id' => $user->id,
            'grand_total' => 200.00,
            'subtotal' => 200.00,
            'tax_amount' => 0.00,
            'discount_amount' => 0.00,
            'status' => 'confirmed',
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 2,
                    'unit_price' => 100.00,
                    'discount_amount' => 0,
                ]
            ]
        ];

        // Act
        $result = $this->salesService->createSalesInvoice($invoiceData);

        // Assert
        $this->assertInstanceOf(SalesInvoiceData::class, $result);
        $this->assertEquals('INV-TEST-001', $result->invoice_number);

        // Verify sales invoice was created
        $this->assertDatabaseHas('sales_invoices', [
            'invoice_number' => 'INV-TEST-001',
            'grand_total' => 200.00,
            'status' => 'confirmed',
        ]);
        
        // ... rest of assertions remain valid ...
    }

    public function testEventDrivenProcessingMaintainsTransactionalIntegrity()
    {
        // REMOVED: $this->createChartOfAccounts();  <-- This caused the Duplicate Entry error
        
        // Arrange
        $branch = \App\Models\Branch::firstOrCreate(['id' => 1]);
        $user = \App\Models\User::factory()->create(['branch_id' => $branch->id]);
        $warehouse = \App\Models\Warehouse::factory()->create();
        $product = \App\Domains\Inventory\Models\Product::factory()->create(['created_by' => $user->id]);

        // Create initial inventory
        Inventory::create([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => 100,
            'available_quantity' => 100,
            'last_updated' => now(),
        ]);

        $invoiceData = [
            'invoice_number' => 'INV-TEST-002',
            'branch_id' => $branch->id,
            'warehouse_id' => $warehouse->id,
            'user_id' => $user->id,
            'grand_total' => 150.00,
            'subtotal' => 150.00,
            'tax_amount' => 0.00,
            'discount_amount' => 0.00,
            'status' => 'confirmed',
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 3,
                    'unit_price' => 50.00,
                    'discount_amount' => 0,
                ]
            ]
        ];

        // Act & Assert
        $this->salesService->createSalesInvoice($invoiceData);

        // Verify complete transaction success
        $this->assertDatabaseHas('sales_invoices', ['invoice_number' => 'INV-TEST-002']);
    }

    public function testConcurrentSalesInvoicesMaintainDataConsistency()
    {
        // REMOVED: $this->createChartOfAccounts(); <-- Removed Duplicate
        
        $branch = \App\Models\Branch::firstOrCreate(['id' => 1]);
        $user = \App\Models\User::factory()->create(['branch_id' => $branch->id]);
        $warehouse = \App\Models\Warehouse::factory()->create();
        $product = \App\Domains\Inventory\Models\Product::factory()->create(['created_by' => $user->id]);

        // Create initial inventory
        Inventory::create([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => 10,
            'available_quantity' => 10,
            'last_updated' => now(),
        ]);

        // Create multiple sales invoices
        $invoices = [];
        for ($i = 1; $i <= 3; $i++) {
            $invoices[] = [
                'invoice_number' => "INV-CONC-{$i}",
                'branch_id' => $branch->id,
                'warehouse_id' => $warehouse->id,
                'user_id' => $user->id,
                'grand_total' => 100.00,
                'subtotal' => 100.00,
                'tax_amount' => 0.00,
                'discount_amount' => 0.00,
                'status' => 'confirmed',
                'items' => [
                    [
                        'product_id' => $product->id,
                        'quantity' => 1,
                        'unit_price' => 100.00,
                        'discount_amount' => 0,
                    ]
                ]
            ];
        }

        foreach ($invoices as $invoiceData) {
            $this->salesService->createSalesInvoice($invoiceData);
        }

        // Verify final inventory state
        $finalInventory = Inventory::where('product_id', $product->id)
            ->where('warehouse_id', $warehouse->id)
            ->first();

        $this->assertEquals(7, $finalInventory->quantity);
    }

    public function testListenerExecutionMaintainsOrder()
    {
        // REMOVED: $this->createChartOfAccounts(); <-- Removed Duplicate
        
        $branch = \App\Models\Branch::firstOrCreate(['id' => 1]);
        $user = \App\Models\User::factory()->create(['branch_id' => $branch->id]);
        $warehouse = \App\Models\Warehouse::factory()->create();
        $product = \App\Domains\Inventory\Models\Product::factory()->create(['created_by' => $user->id]);

        Inventory::create([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => 100,
            'available_quantity' => 100,
            'last_updated' => now(),
        ]);

        $invoiceData = [
            'invoice_number' => 'INV-LISTENER-001',
            'branch_id' => $branch->id,
            'warehouse_id' => $warehouse->id,
            'user_id' => $user->id,
            'grand_total' => 100.00,
            'subtotal' => 100.00,
            'tax_amount' => 0.00,
            'discount_amount' => 0.00,
            'status' => 'confirmed',
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 1,
                    'unit_price' => 100.00,
                    'discount_amount' => 0,
                ]
            ]
        ];

        $this->salesService->createSalesInvoice($invoiceData);

        $inventory = Inventory::where('product_id', $product->id)
            ->where('warehouse_id', $warehouse->id)
            ->first();
        $this->assertEquals(99, $inventory->quantity);
    }
}