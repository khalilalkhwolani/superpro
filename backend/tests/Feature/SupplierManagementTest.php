<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SupplierManagementTest extends TestCase
{
    use RefreshDatabase;

    protected $branch;
    protected $warehouseManager;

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
        \Spatie\Permission\Models\Permission::create(['name' => 'manage-suppliers']);

        $warehouseManager = Role::create(['name' => 'Warehouse-Manager']);
        $warehouseManager->givePermissionTo('manage-suppliers');
    }

    private function createTestData()
    {
        $this->branch = Branch::create([
            'code' => 'BR-HQ',
            'name' => 'Headquarters',
            'address' => 'Main Street, 123',
            'phone' => '555-0100',
            'email' => 'hq@example.com',
            'is_active' => true,
        ]);

        $this->warehouseManager = User::create([
            'username' => 'warehousemanager_test',
            'email' => 'warehouse_test@example.com',
            'password_hash' => bcrypt('password'),
            'full_name' => 'Warehouse Manager Test',
            'branch_id' => $this->branch->id,
            'is_active' => true,
        ]);
        $this->warehouseManager->assignRole('Warehouse-Manager');
    }

    public function test_warehouse_manager_can_create_supplier()
    {
        $supplierData = [
            'supplier_code' => 'SUP-001',
            'name' => 'Test Supplier',
            'contact_person' => 'John Doe',
            'email' => 'john@testsupplier.com',
            'phone' => '+966501234567',
            'address' => 'Test Address',
            'tax_number' => '123456789',
            'payment_terms' => 'Net 30',
            'status' => true,
        ];

        $response = $this->actingAs($this->warehouseManager, 'sanctum')
            ->postJson('/api/suppliers', $supplierData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'id',
                'supplier_code',
                'name',
                'contact_person',
                'email',
                'phone',
                'address',
                'tax_number',
                'payment_terms',
                'status',
                'chart_of_account' => [
                    'id',
                    'account_code',
                    'name',
                ],
                'creator' => [
                    'id',
                    'full_name',
                ],
                'created_at',
                'updated_at',
            ]);

        // Assert database records
        $this->assertDatabaseHas('suppliers', [
            'supplier_code' => 'SUP-001',
            'name' => 'Test Supplier',
            'email' => 'john@testsupplier.com',
        ]);

        // Assert chart of account was created
        $this->assertDatabaseHas('chart_of_accounts', [
            'name' => 'Test Supplier',
            'account_type' => 'liability',
        ]);
    }

    public function test_warehouse_manager_can_list_suppliers()
    {
        // Create a test supplier
        Supplier::create([
            'supplier_code' => 'SUP-001',
            'name' => 'Test Supplier',
            'contact_person' => 'John Doe',
            'email' => 'john@testsupplier.com',
            'phone' => '+966501234567',
            'address' => 'Test Address',
            'tax_number' => '123456789',
            'payment_terms' => 'Net 30',
            'status' => true,
            'created_by' => $this->warehouseManager->id,
        ]);

        $response = $this->actingAs($this->warehouseManager, 'sanctum')
            ->getJson('/api/suppliers');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'supplier_code',
                        'name',
                        'contact_person',
                        'email',
                        'phone',
                        'address',
                        'tax_number',
                        'payment_terms',
                        'status',
                        'created_at',
                        'updated_at',
                    ]
                ],
                'meta' => [
                    'current_page',
                    'last_page',
                    'per_page',
                    'total',
                ],
            ]);
    }

    public function test_unauthorized_user_cannot_manage_suppliers()
    {
        $cashier = User::create([
            'username' => 'cashier_test',
            'email' => 'cashier_test@example.com',
            'password_hash' => bcrypt('password'),
            'full_name' => 'Cashier Test',
            'branch_id' => $this->branch->id,
            'is_active' => true,
        ]);
        $cashier->assignRole('Cashier');

        $supplierData = [
            'supplier_code' => 'SUP-001',
            'name' => 'Test Supplier',
            'status' => true,
        ];

        $response = $this->actingAs($cashier, 'sanctum')
            ->postJson('/api/suppliers', $supplierData);

        $response->assertStatus(403);
    }
}