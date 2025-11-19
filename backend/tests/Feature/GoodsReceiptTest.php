<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Category;
use App\Models\ChartOfAccount;
use App\Models\Currency;
use App\Models\GoodsReceipt;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class GoodsReceiptTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Create basic permissions and roles
        $this->createPermissionsAndRoles();

        // Create test currency with ID 1
        Currency::create([
            'id' => 1,
            'code' => 'SAR',
            'name' => 'Saudi Riyal',
            'symbol' => 'SAR',
            'exchange_rate' => 1.0,
            'is_base' => true,
            'is_active' => true,
        ]);

        // Create test accounts
        ChartOfAccount::create([
            'id' => 1,
            'account_code' => '1100',
            'account_name' => 'Inventory',
            'account_type' => 'asset',
            'account_category' => 'current_assets',
            'is_active' => true,
        ]);

        ChartOfAccount::create([
            'id' => 2,
            'account_code' => '2100',
            'account_name' => 'Accounts Payable',
            'account_type' => 'liability',
            'account_category' => 'current_liabilities',
            'is_active' => true,
        ]);
    }

    private function createPermissionsAndRoles()
    {
        // Create permission
        Permission::create(['name' => 'receive-goods']);

        // Create roles
        $warehouseManager = Role::create(['name' => 'Warehouse-Manager']);
        $cashier = Role::create(['name' => 'Cashier']);

        // Assign permissions
        $warehouseManager->givePermissionTo('receive-goods');
    }

    private function createTestData()
    {
        // Create test data for the test
        $branch = Branch::create([
            'code' => 'TEST',
            'name' => 'Test Branch',
            'address' => 'Test Address',
            'phone' => '123456789',
            'email' => 'test@branch.com',
            'is_active' => true,
        ]);

        $supplier = Supplier::create([
            'supplier_code' => 'SUP-001',
            'name' => 'Test Supplier',
            'contact_person' => 'John Doe',
            'email' => 'supplier@test.com',
            'phone' => '987654321',
            'address' => 'Supplier Address',
            'is_active' => true,
        ]);

        $warehouse = Warehouse::create([
            'code' => 'WH001',
            'name' => 'Test Warehouse',
            'branch_id' => $branch->id,
            'address' => 'Warehouse Address',
            'phone' => '555-0123',
            'is_active' => true,
        ]);

        $category = Category::create([
            'name' => 'Test Category',
            'description' => 'Test category for goods receipt',
            'is_active' => true,
        ]);

        // Create a test user for created_by
        $testUser = User::create([
            'username' => 'testuser',
            'email' => 'testuser@example.com',
            'password_hash' => bcrypt('password'),
            'full_name' => 'Test User',
            'branch_id' => $branch->id,
            'is_active' => true,
        ]);

        $product = Product::create([
            'sku' => 'TEST-001',
            'name' => 'Test Product',
            'category_id' => $category->id,
            'is_active' => true,
            'created_by' => $testUser->id,
        ]);

        return compact('branch', 'supplier', 'warehouse', 'category', 'product', 'testUser');
    }

    private function createAuthorizedUser()
    {
        $branch = Branch::where('code', 'TEST')->first();

        $user = User::create([
            'username' => 'test_receiver',
            'email' => 'receiver@test.com',
            'password_hash' => bcrypt('password'),
            'full_name' => 'Test Receiver',
            'branch_id' => $branch->id,
            'is_active' => true,
        ]);

        $user->assignRole('Warehouse-Manager');
        return $user;
    }

    public function test_authorized_user_can_process_goods_receipt_with_accounting_integration()
    {
        // Create test data
        $data = $this->createTestData();
        $user = $this->createAuthorizedUser();

        // Create purchase order
        $purchaseOrder = PurchaseOrder::create([
            'order_number' => 'PO-TEST-001',
            'branch_id' => $data['branch']->id,
            'supplier_id' => $data['supplier']->id,
            'warehouse_id' => $data['warehouse']->id,
            'user_id' => $data['testUser']->id,
            'order_date' => now(),
            'status' => 'sent',
            'subtotal' => 1000.00,
            'grand_total' => 1000.00,
        ]);

        // Create purchase order item
        PurchaseOrderItem::create([
            'order_id' => $purchaseOrder->id,
            'product_id' => $data['product']->id,
            'quantity' => 10,
            'unit_price' => 100.00,
            'total' => 1000.00,
            'received_quantity' => 0,
        ]);

        // Prepare goods receipt data
        $receiptData = [
            'purchase_order_id' => $purchaseOrder->id,
            'warehouse_id' => $data['warehouse']->id,
            'items' => [
                [
                    'product_id' => $data['product']->id,
                    'received_quantity' => 5, // Receive 5 out of 10 ordered
                ],
            ],
            'notes' => 'Test goods receipt',
        ];

        // Make request as authorized user
        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/goods-receipts', $receiptData);

        // Assert response
        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'goods_receipt' => [
                    'id',
                    'receipt_number',
                    'purchase_order_id',
                    'warehouse_id',
                    'supplier_id',
                    'user_id',
                    'receipt_date',
                    'status',
                    'journal_entry_id',
                    'goods_receipt_items',
                    'journal_entry',
                ],
            ]);

        // Assert goods receipt was created
        $this->assertDatabaseHas('goods_receipts', [
            'purchase_order_id' => $purchaseOrder->id,
            'warehouse_id' => $data['warehouse']->id,
            'supplier_id' => $data['supplier']->id,
            'user_id' => $user->id,
            'status' => 'completed',
        ]);

        // Assert goods receipt items were created
        $this->assertDatabaseHas('goods_receipt_items', [
            'product_id' => $data['product']->id,
            'quantity' => 5,
            'unit_cost' => 100.00,
        ]);

        // Assert inventory was updated
        $this->assertDatabaseHas('inventory', [
            'product_id' => $data['product']->id,
            'warehouse_id' => $data['warehouse']->id,
            'quantity' => 5,
        ]);

        // Assert purchase order item was updated
        $this->assertDatabaseHas('purchase_order_items', [
            'order_id' => $purchaseOrder->id,
            'product_id' => $data['product']->id,
            'received_quantity' => 5,
        ]);

        // Assert journal entry was created
        $goodsReceipt = GoodsReceipt::where('purchase_order_id', $purchaseOrder->id)->first();
        $this->assertNotNull($goodsReceipt->journal_entry_id);

        $this->assertDatabaseHas('journal_entries', [
            'id' => $goodsReceipt->journal_entry_id,
            'description' => "Goods receipt from supplier {$data['supplier']->name} - PO {$purchaseOrder->order_number}",
            'total_debit' => 500.00, // 5 * 100
            'total_credit' => 500.00,
            'status' => 'draft',
        ]);

        // Assert journal entry lines
        $this->assertDatabaseHas('journal_entry_lines', [
            'entry_id' => $goodsReceipt->journal_entry_id,
            'account_id' => 1, // Inventory account
            'debit_amount' => 500.00,
            'credit_amount' => 0,
        ]);

        $this->assertDatabaseHas('journal_entry_lines', [
            'entry_id' => $goodsReceipt->journal_entry_id,
            'account_id' => 2, // Accounts Payable account
            'debit_amount' => 0,
            'credit_amount' => 500.00,
        ]);

        // Assert purchase order status was updated
        $purchaseOrder->refresh();
        $this->assertEquals('partially_received', $purchaseOrder->status);
    }

    public function test_cannot_receive_more_than_ordered_quantity()
    {
        // Create test data
        $data = $this->createTestData();
        $user = $this->createAuthorizedUser();

        // Create purchase order with 10 quantity
        $purchaseOrder = PurchaseOrder::create([
            'order_number' => 'PO-TEST-002',
            'branch_id' => $data['branch']->id,
            'supplier_id' => $data['supplier']->id,
            'warehouse_id' => $data['warehouse']->id,
            'user_id' => $data['testUser']->id,
            'order_date' => now(),
            'status' => 'sent',
            'subtotal' => 1000.00,
            'grand_total' => 1000.00,
        ]);

        PurchaseOrderItem::create([
            'order_id' => $purchaseOrder->id,
            'product_id' => $data['product']->id,
            'quantity' => 10,
            'unit_price' => 100.00,
            'total' => 1000.00,
            'received_quantity' => 0,
        ]);

        // Try to receive 15 (more than ordered)
        $receiptData = [
            'purchase_order_id' => $purchaseOrder->id,
            'warehouse_id' => $data['warehouse']->id,
            'items' => [
                [
                    'product_id' => $data['product']->id,
                    'received_quantity' => 15, // More than ordered
                ],
            ],
        ];

        // Make request
        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/goods-receipts', $receiptData);

        // Assert validation failure
        $response->assertStatus(422);

        // Assert no goods receipt was created
        $this->assertEquals(0, GoodsReceipt::count());
    }

    public function test_unauthorized_user_cannot_process_goods_receipt()
    {
        // Create test data
        $data = $this->createTestData();

        // Create unauthorized user (cashier)
        $branch = Branch::first();
        $user = User::create([
            'username' => 'test_cashier',
            'email' => 'cashier@test.com',
            'password_hash' => bcrypt('password'),
            'full_name' => 'Test Cashier',
            'branch_id' => $branch->id,
            'is_active' => true,
        ]);
        $user->assignRole('Cashier');

        // Create purchase order
        $purchaseOrder = PurchaseOrder::create([
            'order_number' => 'PO-TEST-003',
            'branch_id' => $data['branch']->id,
            'supplier_id' => $data['supplier']->id,
            'warehouse_id' => $data['warehouse']->id,
            'user_id' => $data['testUser']->id,
            'order_date' => now(),
            'status' => 'sent',
            'subtotal' => 100.00,
            'grand_total' => 100.00,
        ]);

        $receiptData = [
            'purchase_order_id' => $purchaseOrder->id,
            'warehouse_id' => $data['warehouse']->id,
            'items' => [
                [
                    'product_id' => $data['product']->id,
                    'received_quantity' => 1,
                ],
            ],
        ];

        // Make request as unauthorized user
        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/goods-receipts', $receiptData);

        // Assert forbidden
        $response->assertStatus(403);

        // Assert no goods receipt was created
        $this->assertEquals(0, GoodsReceipt::count());
    }
}