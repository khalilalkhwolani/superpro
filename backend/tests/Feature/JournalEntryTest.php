<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\ChartOfAccount;
use App\Models\Currency;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class JournalEntryTest extends TestCase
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
    }

    private function createPermissionsAndRoles()
    {
        // Create permission
        Permission::create(['name' => 'manage-journal-entries']);

        // Create roles
        $warehouseManager = Role::create(['name' => 'Warehouse-Manager']);
        $cashier = Role::create(['name' => 'Cashier']);

        // Assign permissions
        $warehouseManager->givePermissionTo('manage-journal-entries');
    }

    private function createTestAccounts()
    {
        return [
            ChartOfAccount::create([
                'account_code' => '1000',
                'account_name' => 'Cash',
                'account_type' => 'asset',
                'account_category' => 'current_assets',
                'is_active' => true,
            ]),
            ChartOfAccount::create([
                'account_code' => '4000',
                'account_name' => 'Sales Revenue',
                'account_type' => 'revenue',
                'account_category' => 'operating_revenue',
                'is_active' => true,
            ]),
            ChartOfAccount::create([
                'account_code' => '5000',
                'account_name' => 'Cost of Goods Sold',
                'account_type' => 'expense',
                'account_category' => 'cost_of_sales',
                'is_active' => true,
            ]),
        ];
    }

    private function createTestBranch()
    {
        return Branch::create([
            'code' => 'TEST',
            'name' => 'Test Branch',
            'address' => 'Test Address',
            'phone' => '123456789',
            'email' => 'test@branch.com',
            'is_active' => true,
        ]);
    }

    private function createTestCurrency()
    {
        return Currency::create([
            'code' => 'SAR',
            'name' => 'Saudi Riyal',
            'symbol' => 'SAR',
            'exchange_rate' => 1.0,
            'is_base' => true,
            'is_active' => true,
        ]);
    }

    private function createAuthorizedUser()
    {
        $branch = $this->createTestBranch();

        $user = User::create([
            'username' => 'test_accountant',
            'email' => 'accountant@test.com',
            'password_hash' => bcrypt('password'),
            'full_name' => 'Test Accountant',
            'branch_id' => $branch->id,
            'is_active' => true,
        ]);

        $user->assignRole('Warehouse-Manager');
        return $user;
    }

    private function createUnauthorizedUser()
    {
        $branch = $this->createTestBranch();

        $user = User::create([
            'username' => 'test_cashier',
            'email' => 'cashier@test.com',
            'password_hash' => bcrypt('password'),
            'full_name' => 'Test Cashier',
            'branch_id' => $branch->id,
            'is_active' => true,
        ]);

        $user->assignRole('Cashier');
        return $user;
    }

    public function test_authorized_user_can_create_a_balanced_journal_entry()
    {
        // Create test accounts
        $accounts = $this->createTestAccounts();
        $cashAccount = $accounts[0];
        $revenueAccount = $accounts[1];

        // Create authorized user
        $user = $this->createAuthorizedUser();

        // Prepare balanced journal entry data
        $entryData = [
            'entry_date' => '2025-11-14',
            'description' => 'Test sales transaction',
            'lines' => [
                [
                    'account_id' => $cashAccount->id,
                    'debit_amount' => 1000.00,
                    'description' => 'Cash received from customer',
                ],
                [
                    'account_id' => $revenueAccount->id,
                    'credit_amount' => 1000.00,
                    'description' => 'Sales revenue',
                ],
            ],
        ];

        // Make request as authorized user
        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/journal-entries', $entryData);

        // Assert response
        $response->assertStatus(201)
            ->assertJsonStructure([
                'id',
                'entry_number',
                'entry_date',
                'description',
                'total_debit',
                'total_credit',
                'status',
                'created_by',
                'journal_entry_lines',
            ]);

        // Assert database records
        $this->assertDatabaseHas('journal_entries', [
            'entry_date' => '2025-11-14 00:00:00',
            'description' => 'Test sales transaction',
            'total_debit' => 1000.00,
            'total_credit' => 1000.00,
            'status' => 'draft',
            'created_by' => $user->id,
        ]);

        $this->assertDatabaseHas('journal_entry_lines', [
            'account_id' => $cashAccount->id,
            'debit_amount' => 1000.00,
            'credit_amount' => 0,
            'line_no' => 1,
        ]);

        $this->assertDatabaseHas('journal_entry_lines', [
            'account_id' => $revenueAccount->id,
            'debit_amount' => 0,
            'credit_amount' => 1000.00,
            'line_no' => 2,
        ]);

        // Assert correct counts
        $this->assertEquals(1, JournalEntry::count());
        $this->assertEquals(2, JournalEntryLine::count());
    }

    public function test_cannot_create_an_unbalanced_journal_entry()
    {
        // Create test accounts
        $accounts = $this->createTestAccounts();
        $cashAccount = $accounts[0];
        $revenueAccount = $accounts[1];

        // Create authorized user
        $user = $this->createAuthorizedUser();

        // Prepare unbalanced journal entry data (debits > credits)
        $entryData = [
            'entry_date' => '2025-11-14',
            'description' => 'Unbalanced transaction',
            'lines' => [
                [
                    'account_id' => $cashAccount->id,
                    'debit_amount' => 1500.00, // More than credit
                    'description' => 'Cash received',
                ],
                [
                    'account_id' => $revenueAccount->id,
                    'credit_amount' => 1000.00,
                    'description' => 'Sales revenue',
                ],
            ],
        ];

        // Make request as authorized user
        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/journal-entries', $entryData);

        // Assert response indicates failure
        $response->assertStatus(400); // Service throws exception, controller returns 400

        // Assert no records were created (transaction rollback)
        $this->assertEquals(0, JournalEntry::count());
        $this->assertEquals(0, JournalEntryLine::count());
    }

    public function test_unauthorized_user_cannot_create_a_journal_entry()
    {
        // Create test accounts
        $accounts = $this->createTestAccounts();
        $cashAccount = $accounts[0];
        $revenueAccount = $accounts[1];

        // Create unauthorized user
        $user = $this->createUnauthorizedUser();

        // Prepare valid journal entry data
        $entryData = [
            'entry_date' => '2025-11-14',
            'description' => 'Test transaction',
            'lines' => [
                [
                    'account_id' => $cashAccount->id,
                    'debit_amount' => 500.00,
                    'description' => 'Cash received',
                ],
                [
                    'account_id' => $revenueAccount->id,
                    'credit_amount' => 500.00,
                    'description' => 'Sales revenue',
                ],
            ],
        ];

        // Make request as unauthorized user
        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/journal-entries', $entryData);

        // Assert forbidden response
        $response->assertStatus(403);

        // Assert no records were created
        $this->assertEquals(0, JournalEntry::count());
        $this->assertEquals(0, JournalEntryLine::count());
    }

    public function test_validation_fails_for_invalid_data()
    {
        // Create authorized user
        $user = $this->createAuthorizedUser();

        // Test missing entry_date
        $invalidData = [
            'description' => 'Invalid entry',
            'lines' => [
                [
                    'account_id' => 999, // Non-existent account
                    'debit_amount' => 100.00,
                ],
            ],
        ];

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/journal-entries', $invalidData);

        // Check what status we actually get
        $status = $response->getStatusCode();

        // For missing entry_date, we expect 422 validation error
        $response->assertStatus(422)
            ->assertJson([
                'entry_date' => ['The entry date field is required.']
            ]);
    }

    public function test_journal_entry_with_multiple_lines_and_balance_calculation()
    {
        // Create test accounts
        $accounts = $this->createTestAccounts();
        $cashAccount = $accounts[0];
        $revenueAccount = $accounts[1];
        $cogsAccount = $accounts[2];

        // Create authorized user
        $user = $this->createAuthorizedUser();

        // Prepare complex balanced journal entry
        $entryData = [
            'entry_date' => '2025-11-14',
            'description' => 'Complex sales transaction',
            'lines' => [
                [
                    'account_id' => $cashAccount->id,
                    'debit_amount' => 1200.00,
                    'description' => 'Cash received from customer',
                ],
                [
                    'account_id' => $revenueAccount->id,
                    'credit_amount' => 1400.00,
                    'description' => 'Sales revenue',
                ],
                [
                    'account_id' => $cogsAccount->id,
                    'debit_amount' => 200.00,
                    'description' => 'Cost of goods sold',
                ],
            ],
        ];

        // Make request
        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/journal-entries', $entryData);

        // Assert response
        $response->assertStatus(201);

        // Assert database totals
        $this->assertDatabaseHas('journal_entries', [
            'total_debit' => 1400.00, // 1200 + 200
            'total_credit' => 1400.00, // 1400
            'created_by' => $user->id,
        ]);

        // Assert all lines created
        $this->assertEquals(3, JournalEntryLine::count());

        // Verify line numbers are sequential
        $lines = JournalEntryLine::orderBy('line_no')->get();
        $this->assertEquals(1, $lines[0]->line_no);
        $this->assertEquals(2, $lines[1]->line_no);
        $this->assertEquals(3, $lines[2]->line_no);
    }

    public function test_journal_entry_creation_handles_database_transaction_rollback_on_failure()
    {
        // Create test accounts
        $accounts = $this->createTestAccounts();
        $cashAccount = $accounts[0];
        $revenueAccount = $accounts[1];

        // Create authorized user
        $user = $this->createAuthorizedUser();

        // Prepare unbalanced data that will cause rollback
        $entryData = [
            'entry_date' => '2025-11-14',
            'description' => 'Transaction that should rollback',
            'lines' => [
                [
                    'account_id' => $cashAccount->id,
                    'debit_amount' => 1000.00,
                ],
                [
                    'account_id' => $revenueAccount->id,
                    'credit_amount' => 500.00, // Unbalanced
                ],
            ],
        ];

        // Make request
        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/journal-entries', $entryData);

        // Assert failure response
        $response->assertStatus(400);

        // Assert complete rollback - no partial data
        $this->assertEquals(0, JournalEntry::count());
        $this->assertEquals(0, JournalEntryLine::count());
    }
}