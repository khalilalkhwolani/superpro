<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\ChartOfAccount;

class ChartOfAccountsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define the complete COA structure with system accounts
        $coaStructure = [
            // ASSETS
            [
                'account_code' => '1',
                'account_name' => 'شجرة الحسابات',
                'account_type' => 'asset',
                'account_category' => 'asset',
                'is_control_account' => true,
                'is_active' => true,
            ],
            [
                'account_code' => '11',
                'account_name' => 'الأصول',
                'account_type' => 'asset',
                'account_category' => 'asset',
                'is_control_account' => true,
                'is_active' => true,
            ],
            [
                'account_code' => '111',
                'account_name' => 'الأصول المتداولة',
                'account_type' => 'asset',
                'account_category' => 'asset',
                'is_control_account' => true,
                'is_active' => true,
            ],
            [
                'account_code' => '1111',
                'account_name' => 'الصندوق',
                'account_type' => 'asset',
                'account_category' => 'asset',
                'system_name' => 'Cash on Hand',
                'is_control_account' => true,
                'is_active' => true,
            ],
            [
                'account_code' => '1112',
                'account_name' => 'البنك',
                'account_type' => 'asset',
                'account_category' => 'asset',
                'is_control_account' => true,
                'is_active' => true,
            ],
            [
                'account_code' => '1113',
                'account_name' => 'حسابات العملاء',
                'account_type' => 'asset',
                'account_category' => 'asset',
                'system_name' => 'Accounts Receivable',
                'is_control_account' => true,
                'is_active' => true,
            ],
            [
                'account_code' => '1114',
                'account_name' => 'المخزون',
                'account_type' => 'asset',
                'account_category' => 'asset',
                'system_name' => 'Inventory',
                'is_control_account' => true,
                'is_active' => true,
            ],

            // LIABILITIES
            [
                'account_code' => '21',
                'account_name' => 'الخصوم',
                'account_type' => 'liability',
                'account_category' => 'liability',
                'is_control_account' => true,
                'is_active' => true,
            ],
            [
                'account_code' => '211',
                'account_name' => 'الخصوم المتداولة',
                'account_type' => 'liability',
                'account_category' => 'liability',
                'is_control_account' => true,
                'is_active' => true,
            ],
            [
                'account_code' => '2111',
                'account_name' => 'حسابات الموردين',
                'account_type' => 'liability',
                'account_category' => 'liability',
                'system_name' => 'Accounts Payable',
                'is_control_account' => true,
                'is_active' => true,
            ],
            [
                'account_code' => '2112',
                'account_name' => 'ضريبة القيمة المضافة المستحقة',
                'account_type' => 'liability',
                'account_category' => 'liability',
                'system_name' => 'VAT Payable',
                'is_control_account' => false,
                'is_active' => true,
            ],

            // EQUITY
            [
                'account_code' => '31',
                'account_name' => 'حقوق الملكية',
                'account_type' => 'equity',
                'account_category' => 'equity',
                'is_control_account' => true,
                'is_active' => true,
            ],
            [
                'account_code' => '311',
                'account_name' => 'رأس المال',
                'account_type' => 'equity',
                'account_category' => 'equity',
                'is_control_account' => false,
                'is_active' => true,
            ],

            // REVENUE
            [
                'account_code' => '41',
                'account_name' => 'الإيرادات',
                'account_type' => 'revenue',
                'account_category' => 'revenue',
                'is_control_account' => true,
                'is_active' => true,
            ],
            [
                'account_code' => '411',
                'account_name' => 'إيرادات المبيعات',
                'account_type' => 'revenue',
                'account_category' => 'revenue',
                'system_name' => 'Sales Revenue',
                'is_control_account' => true,
                'is_active' => true,
            ],
            [
                'account_code' => '412',
                'account_name' => 'خصومات المبيعات',
                'account_type' => 'revenue',
                'account_category' => 'revenue',
                'system_name' => 'Sales Discounts',
                'is_control_account' => false,
                'is_active' => true,
            ],

            // EXPENSES
            [
                'account_code' => '51',
                'account_name' => 'المصروفات',
                'account_type' => 'expense',
                'account_category' => 'expense',
                'is_control_account' => true,
                'is_active' => true,
            ],
            [
                'account_code' => '511',
                'account_name' => 'تكلفة المبيعات',
                'account_type' => 'expense',
                'account_category' => 'expense',
                'system_name' => 'Cost of Goods Sold',
                'is_control_account' => true,
                'is_active' => true,
            ],
            [
                'account_code' => '512',
                'account_name' => 'إيجار',
                'account_type' => 'expense',
                'account_category' => 'expense',
                'is_control_account' => false,
                'is_active' => true,
            ],
            [
                'account_code' => '513',
                'account_name' => 'رواتب',
                'account_type' => 'expense',
                'account_category' => 'expense',
                'is_control_account' => false,
                'is_active' => true,
            ],
        ];

        // Create/update all accounts
        foreach ($coaStructure as $accountData) {
            ChartOfAccount::updateOrCreate(
                ['account_code' => $accountData['account_code']],
                $accountData
            );
        }

        // Set up parent relationships
        $this->setupParentRelationships();

        // Calculate and update path and depth for all accounts
        $this->calculatePathsAndDepths();
    }

    /**
     * Set up parent relationships for accounts
     */
    private function setupParentRelationships(): void
    {
        $relationships = [
            '11' => '1',      // الأصول -> شجرة الحسابات
            '111' => '11',    // الأصول المتداولة -> الأصول
            '1111' => '111',  // الصندوق -> الأصول المتداولة
            '1112' => '111',  // البنك -> الأصول المتداولة
            '1113' => '111',  // حسابات العملاء -> الأصول المتداولة
            '1114' => '111',  // المخزون -> الأصول المتداولة
            '21' => '1',      // الخصوم -> شجرة الحسابات
            '211' => '21',    // الخصوم المتداولة -> الخصوم
            '2111' => '211',  // حسابات الموردين -> الخصوم المتداولة
            '2112' => '211',  // ضريبة القيمة المضافة -> الخصوم المتداولة
            '31' => '1',      // حقوق الملكية -> شجرة الحسابات
            '311' => '31',    // رأس المال -> حقوق الملكية
            '41' => '1',      // الإيرادات -> شجرة الحسابات
            '411' => '41',    // إيرادات المبيعات -> الإيرادات
            '412' => '41',    // خصومات المبيعات -> الإيرادات
            '51' => '1',      // المصروفات -> شجرة الحسابات
            '511' => '51',    // تكلفة المبيعات -> المصروفات
            '512' => '51',    // إيجار -> المصروفات
            '513' => '51',    // رواتب -> المصروفات
        ];

        foreach ($relationships as $childCode => $parentCode) {
            $child = ChartOfAccount::where('account_code', $childCode)->first();
            $parent = ChartOfAccount::where('account_code', $parentCode)->first();

            if ($child && $parent) {
                $child->update(['parent_id' => $parent->id]);
            }
        }
    }

    /**
     * Calculate path and depth for all accounts recursively.
     */
    private function calculatePathsAndDepths(): void
    {
        $accounts = DB::table('chart_of_accounts')->orderBy('id')->get();

        foreach ($accounts as $account) {
            $this->updateAccountPathAndDepth($account->id);
        }
    }

    /**
     * Update path and depth for a single account.
     */
    private function updateAccountPathAndDepth(int $accountId): void
    {
        $account = DB::table('chart_of_accounts')->find($accountId);

        if (!$account) {
            return;
        }

        if ($account->parent_id === null) {
            // Root account
            DB::table('chart_of_accounts')
                ->where('id', $accountId)
                ->update([
                    'path' => (string) $accountId,
                    'depth' => 0
                ]);
        } else {
            // Child account
            $parent = DB::table('chart_of_accounts')->find($account->parent_id);

            if ($parent) {
                $path = $parent->path . '/' . $accountId;
                $depth = $parent->depth + 1;

                DB::table('chart_of_accounts')
                    ->where('id', $accountId)
                    ->update([
                        'path' => $path,
                        'depth' => $depth
                    ]);
            }
        }
    }
}
