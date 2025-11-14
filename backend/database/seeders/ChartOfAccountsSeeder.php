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
        // Disable foreign key constraints
        Schema::disableForeignKeyConstraints();

        // Clear existing data
        DB::table('chart_of_accounts')->truncate();

        $accounts = [
            [
                'id' => 1,
                'account_code' => '1000',
                'account_name' => 'شجرة الحسابات',
                'parent_id' => null,
                'account_type' => 'asset',
                'account_category' => 'Root',
                'is_control_account' => true,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 2,
                'account_code' => '1100',
                'account_name' => 'الأصول',
                'parent_id' => 1,
                'account_type' => 'asset',
                'account_category' => 'Assets',
                'is_control_account' => true,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 3,
                'account_code' => '1200',
                'account_name' => 'الخصوم',
                'parent_id' => 1,
                'account_type' => 'liability',
                'account_category' => 'Liabilities',
                'is_control_account' => true,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 4,
                'account_code' => '1400',
                'account_name' => 'المصروفات',
                'parent_id' => 1,
                'account_type' => 'expense',
                'account_category' => 'Expenses',
                'is_control_account' => true,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 5,
                'account_code' => '1500',
                'account_name' => 'الإيرادات',
                'parent_id' => 1,
                'account_type' => 'revenue',
                'account_category' => 'Revenue',
                'is_control_account' => true,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 100,
                'account_code' => '1110',
                'account_name' => 'الأصول الثابتة',
                'parent_id' => 2,
                'account_type' => 'asset',
                'account_category' => 'Fixed Assets',
                'is_control_account' => true,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 101,
                'account_code' => '1111',
                'account_name' => 'أثاث',
                'parent_id' => 100,
                'account_type' => 'asset',
                'account_category' => 'Fixed Assets',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 102,
                'account_code' => '1112',
                'account_name' => 'أجهزة ومعدات',
                'parent_id' => 100,
                'account_type' => 'asset',
                'account_category' => 'Fixed Assets',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 103,
                'account_code' => '1113',
                'account_name' => 'وسائل النقل',
                'parent_id' => 100,
                'account_type' => 'asset',
                'account_category' => 'Fixed Assets',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 104,
                'account_code' => '1114',
                'account_name' => 'مباني',
                'parent_id' => 100,
                'account_type' => 'asset',
                'account_category' => 'Fixed Assets',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 105,
                'account_code' => '1115',
                'account_name' => 'أراضي',
                'parent_id' => 100,
                'account_type' => 'asset',
                'account_category' => 'Fixed Assets',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 110,
                'account_code' => '1120',
                'account_name' => 'الأصول المتداولة',
                'parent_id' => 2,
                'account_type' => 'asset',
                'account_category' => 'Current Assets',
                'is_control_account' => true,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 111,
                'account_code' => '1121',
                'account_name' => 'الخزينة',
                'parent_id' => 110,
                'account_type' => 'asset',
                'account_category' => 'Cash',
                'is_control_account' => true,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 112,
                'account_code' => '112101',
                'account_name' => 'صندوق ريال يمني',
                'parent_id' => 111,
                'account_type' => 'asset',
                'account_category' => 'Cash',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 113,
                'account_code' => '112102',
                'account_name' => 'صندوق دولار أمريكي',
                'parent_id' => 111,
                'account_type' => 'asset',
                'account_category' => 'Cash',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 114,
                'account_code' => '112103',
                'account_name' => 'صندوق ريال سعودي',
                'parent_id' => 111,
                'account_type' => 'asset',
                'account_category' => 'Cash',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 115,
                'account_code' => '1122',
                'account_name' => 'البنك',
                'parent_id' => 110,
                'account_type' => 'asset',
                'account_category' => 'Bank',
                'is_control_account' => true,
                'is_bank_account' => true,
                'is_active' => true,
            ],
            [
                'id' => 120,
                'account_code' => '1123',
                'account_name' => 'المخزون',
                'parent_id' => 110,
                'account_type' => 'asset',
                'account_category' => 'Inventory',
                'is_control_account' => true,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 121,
                'account_code' => '112301',
                'account_name' => 'مخزون الذهب الجديد',
                'parent_id' => 120,
                'account_type' => 'asset',
                'account_category' => 'Inventory',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 122,
                'account_code' => '112302',
                'account_name' => 'مخزون الذهب الكسر (المستعمل)',
                'parent_id' => 120,
                'account_type' => 'asset',
                'account_category' => 'Inventory',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 130,
                'account_code' => '1124',
                'account_name' => 'المدينون',
                'parent_id' => 110,
                'account_type' => 'asset',
                'account_category' => 'Receivables',
                'is_control_account' => true,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 131,
                'account_code' => '112401',
                'account_name' => 'العملاء',
                'parent_id' => 130,
                'account_type' => 'asset',
                'account_category' => 'Receivables',
                'is_control_account' => true,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 140,
                'account_code' => '1125',
                'account_name' => 'عهد الموظفين',
                'parent_id' => 110,
                'account_type' => 'asset',
                'account_category' => 'Employee Advances',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 150,
                'account_code' => '1126',
                'account_name' => 'أوراق القبض',
                'parent_id' => 110,
                'account_type' => 'asset',
                'account_category' => 'Notes Receivable',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 200,
                'account_code' => '1210',
                'account_name' => 'الخصوم المتداولة',
                'parent_id' => 3,
                'account_type' => 'liability',
                'account_category' => 'Current Liabilities',
                'is_control_account' => true,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 201,
                'account_code' => '1211',
                'account_name' => 'الدائنون',
                'parent_id' => 200,
                'account_type' => 'liability',
                'account_category' => 'Payables',
                'is_control_account' => true,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 202,
                'account_code' => '121101',
                'account_name' => 'الموردون',
                'parent_id' => 201,
                'account_type' => 'liability',
                'account_category' => 'Payables',
                'is_control_account' => true,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 205,
                'account_code' => '1212',
                'account_name' => 'أوراق الدفع',
                'parent_id' => 200,
                'account_type' => 'liability',
                'account_category' => 'Notes Payable',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 210,
                'account_code' => '1213',
                'account_name' => 'أرصدة افتتاحية دائنة',
                'parent_id' => 200,
                'account_type' => 'liability',
                'account_category' => 'Opening Balances',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 220,
                'account_code' => '1220',
                'account_name' => 'الخصوم طويلة الأجل',
                'parent_id' => 3,
                'account_type' => 'liability',
                'account_category' => 'Long-term Liabilities',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 300,
                'account_code' => '1300',
                'account_name' => 'رأس المال وحقوق الملكية',
                'parent_id' => 1,
                'account_type' => 'equity',
                'account_category' => 'Equity',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 301,
                'account_code' => '1301',
                'account_name' => 'رأس المال',
                'parent_id' => 300,
                'account_type' => 'equity',
                'account_category' => 'Equity',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 302,
                'account_code' => '1302',
                'account_name' => 'أرباح وخسائر مرحلة',
                'parent_id' => 300,
                'account_type' => 'equity',
                'account_category' => 'Equity',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 400,
                'account_code' => '1410',
                'account_name' => 'إيرادات المبيعات',
                'parent_id' => 5,
                'account_type' => 'revenue',
                'account_category' => 'Sales Revenue',
                'is_control_account' => true,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 401,
                'account_code' => '1411',
                'account_name' => 'مبيعات الذهب والمصنعية',
                'parent_id' => 400,
                'account_type' => 'revenue',
                'account_category' => 'Sales Revenue',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 402,
                'account_code' => '1412',
                'account_name' => 'مردودات المبيعات',
                'parent_id' => 400,
                'account_type' => 'revenue',
                'account_category' => 'Sales Returns',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 410,
                'account_code' => '1420',
                'account_name' => 'إيرادات أخرى',
                'parent_id' => 5,
                'account_type' => 'revenue',
                'account_category' => 'Other Revenue',
                'is_control_account' => true,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 411,
                'account_code' => '1421',
                'account_name' => 'أرباح بيع وشراء العملات',
                'parent_id' => 410,
                'account_type' => 'revenue',
                'account_category' => 'Other Revenue',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 412,
                'account_code' => '1422',
                'account_name' => 'إيرادات صيانة وتصليح',
                'parent_id' => 410,
                'account_type' => 'revenue',
                'account_category' => 'Other Revenue',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 500,
                'account_code' => '1310',
                'account_name' => 'تكلفة المبيعات',
                'parent_id' => 4,
                'account_type' => 'expense',
                'account_category' => 'Cost of Goods Sold',
                'is_control_account' => true,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 501,
                'account_code' => '1311',
                'account_name' => 'تكلفة الذهب المباع',
                'parent_id' => 500,
                'account_type' => 'expense',
                'account_category' => 'Cost of Goods Sold',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 502,
                'account_code' => '1312',
                'account_name' => 'شحن مشتريات',
                'parent_id' => 500,
                'account_type' => 'expense',
                'account_category' => 'Cost of Goods Sold',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 503,
                'account_code' => '1313',
                'account_name' => 'خصم مسموح به',
                'parent_id' => 500,
                'account_type' => 'expense',
                'account_category' => 'Cost of Goods Sold',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 510,
                'account_code' => '1320',
                'account_name' => 'مصروفات إدارية وعمومية',
                'parent_id' => 4,
                'account_type' => 'expense',
                'account_category' => 'Administrative Expenses',
                'is_control_account' => true,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 511,
                'account_code' => '1321',
                'account_name' => 'إيجار',
                'parent_id' => 510,
                'account_type' => 'expense',
                'account_category' => 'Administrative Expenses',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 512,
                'account_code' => '1322',
                'account_name' => 'كهرباء',
                'parent_id' => 510,
                'account_type' => 'expense',
                'account_category' => 'Administrative Expenses',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 513,
                'account_code' => '1323',
                'account_name' => 'هاتف وانترنت',
                'parent_id' => 510,
                'account_type' => 'expense',
                'account_category' => 'Administrative Expenses',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
            [
                'id' => 514,
                'account_code' => '1324',
                'account_name' => 'صيانة',
                'parent_id' => 510,
                'account_type' => 'expense',
                'account_category' => 'Administrative Expenses',
                'is_control_account' => false,
                'is_bank_account' => false,
                'is_active' => true,
            ],
        ];

        // Insert accounts first
        DB::table('chart_of_accounts')->insert($accounts);

        // Calculate and update path and depth for all accounts
        $this->calculatePathsAndDepths();

        // Re-enable foreign key constraints
        Schema::enableForeignKeyConstraints();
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
                $path = $parent->path . ',' . $accountId;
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