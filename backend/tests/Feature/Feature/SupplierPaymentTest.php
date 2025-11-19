<?php

namespace Tests\Feature\Feature;

use App\Models\Branch;
use App\Models\ChartOfAccount;
use App\Models\Currency;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SupplierPaymentTest extends TestCase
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

        ChartOfAccount::create([
            'id' => 3,
            'account_code' => '1110',
            'account_name' => 'Cash',
            'account_type' => 'asset',
            'account_category' => 'current_assets',
            'is_active' => true,
        ]);
    }

    private function createPermissionsAndRoles()
    {
        // Create permission
        Permission::create(['name' => 'make-supplier-payment']);

        // Create roles
        $accountant = Role::create(['name' => 'Accountant']);
        $cashier = Role::create(['name' => 'Cashier']);

        // Assign permissions
        $accountant->givePermissionTo('make-supplier-payment');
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

        return compact('branch', 'supplier');
    }

    private function createAuthorizedUser()
    {
        $branch = Branch::where('code', 'TEST')->first();

        $user = User::create([
            'username' => 'test_accountant',
            'email' => 'accountant@test.com',
            'password_hash' => bcrypt('password'),
            'full_name' => 'Test Accountant',
            'branch_id' => $branch->id,
            'is_active' => true,
        ]);

        $user->assignRole('Accountant');
        return $user;
    }

    public function test_authorized_user_can_process_supplier_payment_with_accounting_integration()
    {
        // Create test data
        $data = $this->createTestData();
        $user = $this->createAuthorizedUser();

        // Prepare supplier payment data
        $paymentData = [
            'supplier_id' => $data['supplier']->id,
            'amount' => 500.00,
            'payment_method_account_id' => 3, // Cash account
            'payment_date' => now()->toDateString(),
            'notes' => 'Test supplier payment',
        ];

        // Make request as authorized user
        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/supplier-payments', $paymentData);

        // Assert response
        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'supplier_payment' => [
                    'id',
                    'reference_number',
                    'supplier_id',
                    'user_id',
                    'payment_method_account_id',
                    'journal_entry_id',
                    'amount',
                    'payment_date',
                ],
            ]);

        // Assert supplier payment was created
        $this->assertDatabaseHas('supplier_payments', [
            'supplier_id' => $data['supplier']->id,
            'user_id' => $user->id,
            'payment_method_account_id' => 3,
            'amount' => 500.00,
        ]);

        // Assert journal entry was created
        $supplierPayment = SupplierPayment::where('supplier_id', $data['supplier']->id)->first();
        $this->assertNotNull($supplierPayment->journal_entry_id);

        $this->assertDatabaseHas('journal_entries', [
            'id' => $supplierPayment->journal_entry_id,
            'description' => "Supplier payment to {$data['supplier']->name} - Reference: {$supplierPayment->reference_number}",
            'total_debit' => 500.00,
            'total_credit' => 500.00,
            'status' => 'draft',
        ]);

        // Assert journal entry lines
        $this->assertDatabaseHas('journal_entry_lines', [
            'entry_id' => $supplierPayment->journal_entry_id,
            'account_id' => 2, // Accounts Payable account
            'debit_amount' => 500.00,
            'credit_amount' => 0,
        ]);

        $this->assertDatabaseHas('journal_entry_lines', [
            'entry_id' => $supplierPayment->journal_entry_id,
            'account_id' => 3, // Cash account
            'debit_amount' => 0,
            'credit_amount' => 500.00,
        ]);
    }

    public function test_unauthorized_user_cannot_process_supplier_payment()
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

        $paymentData = [
            'supplier_id' => $data['supplier']->id,
            'amount' => 100.00,
            'payment_method_account_id' => 3,
        ];

        // Make request as unauthorized user
        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/supplier-payments', $paymentData);

        // Assert forbidden
        $response->assertStatus(403);

        // Assert no supplier payment was created
        $this->assertEquals(0, SupplierPayment::count());
    }

    public function test_validation_fails_for_invalid_supplier_payment_data()
    {
        // Create test data
        $data = $this->createTestData();
        $user = $this->createAuthorizedUser();

        // Test with invalid data (negative amount)
        $paymentData = [
            'supplier_id' => $data['supplier']->id,
            'amount' => -100.00, // Invalid negative amount
            'payment_method_account_id' => 3,
        ];

        // Make request
        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/supplier-payments', $paymentData);

        // Assert validation failure
        $response->assertStatus(422);

        // Assert no supplier payment was created
        $this->assertEquals(0, SupplierPayment::count());
    }
}
