<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\Stocktake;
use App\Models\StocktakeItem;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class StocktakeFlowTest extends TestCase
{
    use RefreshDatabase;

    protected $branch;
    protected $warehouse;
    protected $product1;
    protected $product2;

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
        \Spatie\Permission\Models\Permission::create(['name' => 'manage-stocktake']);
        \Spatie\Permission\Models\Permission::create(['name' => 'complete-stocktake']);

        // Create roles
        $warehouseManager = Role::create(['name' => 'Warehouse-Manager']);
        $cashier = Role::create(['name' => 'Cashier']);

        // Assign permissions
        $warehouseManager->givePermissionTo(['manage-stocktake', 'complete-stocktake']);
    }

    private function createTestData()
    {
        // Create branch first
        $this->branch = Branch::create([
            'code' => 'BR-HQ',
            'name' => 'Headquarters',
            'address' => 'Main Street, 123',
            'phone' => '555-0100',
            'email' => 'hq@example.com',
            'is_active' => true,
        ]);

        // Create a test user
        $testUser = User::create([
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password_hash' => bcrypt('password'),
            'full_name' => 'Test User',
            'branch_id' => $this->branch->id,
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
        $category = \App\Models\Category::create([
            'name' => 'Test Category',
            'description' => 'Test category for stocktake',
            'is_active' => true,
        ]);

        // Create products
        $this->product1 = Product::create([
            'sku' => 'PROD-001',
            'name' => 'Test Product 1',
            'category_id' => $category->id,
            'is_active' => true,
            'created_by' => $testUser->id,
        ]);

        $this->product2 = Product::create([
            'sku' => 'PROD-002',
            'name' => 'Test Product 2',
            'category_id' => $category->id,
            'is_active' => true,
            'created_by' => $testUser->id,
        ]);

        // Create inventory for products
        Inventory::create([
            'product_id' => $this->product1->id,
            'warehouse_id' => $this->warehouse->id,
            'quantity' => 10,
        ]);

        Inventory::create([
            'product_id' => $this->product2->id,
            'warehouse_id' => $this->warehouse->id,
            'quantity' => 15,
        ]);
    }

    public function test_warehouse_manager_can_start_a_stocktake()
    {
        // Create warehouse manager user
        $user = User::create([
            'username' => 'warehousemanager_test',
            'email' => 'warehouse_test@example.com',
            'password_hash' => bcrypt('password'),
            'full_name' => 'Warehouse Manager Test',
            'branch_id' => $this->branch->id,
            'is_active' => true,
        ]);
        $user->assignRole('Warehouse-Manager');

        // Prepare payload
        $payload = [
            'warehouse_id' => $this->warehouse->id,
            'products' => [$this->product1->id, $this->product2->id],
            'notes' => 'Test stocktake',
        ];

        // Make request
        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/stocktakes', $payload);

        // Assert response
        $response->assertStatus(201)
            ->assertJsonStructure([
                'id',
                'reference_number',
                'warehouse_id',
                'status',
                'start_date',
                'stocktake_items' => [
                    '*' => [
                        'id',
                        'product_id',
                        'system_quantity',
                        'counted_quantity',
                    ]
                ]
            ])
            ->assertJson([
                'status' => 'in_progress',
                'warehouse_id' => $this->warehouse->id,
            ]);

        // Assert database records
        $this->assertDatabaseHas('stocktakes', [
            'warehouse_id' => $this->warehouse->id,
            'status' => 'in_progress',
            'created_by' => $user->id,
        ]);

        $this->assertDatabaseHas('stocktake_items', [
            'product_id' => $this->product1->id,
            'system_quantity' => 10,
            'counted_quantity' => 0,
        ]);

        $this->assertDatabaseHas('stocktake_items', [
            'product_id' => $this->product2->id,
            'system_quantity' => 15,
            'counted_quantity' => 0,
        ]);
    }

    public function test_warehouse_manager_can_record_counts_for_a_stocktake()
    {
        // Create warehouse manager user
        $user = User::create([
            'username' => 'warehousemanager_test2',
            'email' => 'warehouse_test2@example.com',
            'password_hash' => bcrypt('password'),
            'full_name' => 'Warehouse Manager Test 2',
            'branch_id' => $this->branch->id,
            'is_active' => true,
        ]);
        $user->assignRole('Warehouse-Manager');

        // Create a stocktake
        $stocktake = Stocktake::create([
            'warehouse_id' => $this->warehouse->id,
            'reference_number' => 'STK-2025-0001',
            'start_date' => now(),
            'status' => 'in_progress',
            'created_by' => $user->id,
        ]);

        // Create stocktake items
        StocktakeItem::create([
            'stocktake_id' => $stocktake->id,
            'product_id' => $this->product1->id,
            'system_quantity' => 10,
            'counted_quantity' => 0,
            'adjustment_status' => 'pending',
        ]);

        StocktakeItem::create([
            'stocktake_id' => $stocktake->id,
            'product_id' => $this->product2->id,
            'system_quantity' => 15,
            'counted_quantity' => 0,
            'adjustment_status' => 'pending',
        ]);

        // Prepare payload
        $payload = [
            'items' => [
                [
                    'product_id' => $this->product1->id,
                    'counted_quantity' => 8,
                ],
                [
                    'product_id' => $this->product2->id,
                    'counted_quantity' => 16,
                ],
            ]
        ];

        // Make request
        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/stocktakes/{$stocktake->id}/record-count", $payload);

        // Assert response
        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Counts recorded successfully',
            ]);

        // Assert database updates
        $this->assertDatabaseHas('stocktake_items', [
            'stocktake_id' => $stocktake->id,
            'product_id' => $this->product1->id,
            'counted_quantity' => 8,
        ]);

        $this->assertDatabaseHas('stocktake_items', [
            'stocktake_id' => $stocktake->id,
            'product_id' => $this->product2->id,
            'counted_quantity' => 16,
        ]);
    }

    public function test_warehouse_manager_can_complete_a_stocktake_with_variances()
    {
        // Create warehouse manager user
        $user = User::create([
            'username' => 'warehousemanager_test3',
            'email' => 'warehouse_test3@example.com',
            'password_hash' => bcrypt('password'),
            'full_name' => 'Warehouse Manager Test 3',
            'branch_id' => $this->branch->id,
            'is_active' => true,
        ]);
        $user->assignRole('Warehouse-Manager');

        // Create a stocktake
        $stocktake = Stocktake::create([
            'warehouse_id' => $this->warehouse->id,
            'reference_number' => 'STK-2025-0001',
            'start_date' => now(),
            'status' => 'in_progress',
            'created_by' => $user->id,
        ]);

        // Create stocktake items with variances
        StocktakeItem::create([
            'stocktake_id' => $stocktake->id,
            'product_id' => $this->product1->id,
            'system_quantity' => 10,
            'counted_quantity' => 8, // Variance: -2
            'adjustment_status' => 'pending',
        ]);

        StocktakeItem::create([
            'stocktake_id' => $stocktake->id,
            'product_id' => $this->product2->id,
            'system_quantity' => 15,
            'counted_quantity' => 15, // No variance
            'adjustment_status' => 'pending',
        ]);

        // Make request to complete stocktake
        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/stocktakes/{$stocktake->id}/complete");

        // Assert response
        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Stocktake completed successfully',
            ]);

        // Assert stocktake is completed
        $this->assertDatabaseHas('stocktakes', [
            'id' => $stocktake->id,
            'status' => 'completed',
        ]);

        $stocktake->refresh();
        $this->assertNotNull($stocktake->end_date);

        // Assert inventory adjustment was created for the variance
        $this->assertDatabaseHas('inventory_adjustments', [
            'warehouse_id' => $this->warehouse->id,
            'reason' => 'Stocktake Reconciliation',
        ]);

        // Assert inventory adjustment items
        $this->assertDatabaseHas('inventory_adjustment_items', [
            'product_id' => $this->product1->id,
            'adjustment_quantity' => -2, // Variance amount
        ]);

        // Assert stocktake items were updated
        $this->assertDatabaseHas('stocktake_items', [
            'stocktake_id' => $stocktake->id,
            'product_id' => $this->product1->id,
            'adjustment_status' => 'adjusted',
        ]);

        $this->assertDatabaseHas('stocktake_items', [
            'stocktake_id' => $stocktake->id,
            'product_id' => $this->product2->id,
            'adjustment_status' => 'skipped',
        ]);
    }

    public function test_unauthorized_user_cannot_manage_stocktakes()
    {
        // Create cashier user (no stocktake permissions)
        $user = User::create([
            'username' => 'cashier_test',
            'email' => 'cashier_test@example.com',
            'password_hash' => bcrypt('password'),
            'full_name' => 'Cashier Test',
            'branch_id' => $this->branch->id,
            'is_active' => true,
        ]);
        $user->assignRole('Cashier');

        // Prepare payload
        $payload = [
            'warehouse_id' => $this->warehouse->id,
            'products' => [$this->product1->id],
        ];

        // Attempt to create stocktake
        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/stocktakes', $payload);

        // Assert forbidden
        $response->assertStatus(403);
    }
}
