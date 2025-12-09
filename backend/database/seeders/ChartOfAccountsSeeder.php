<?php

namespace Database\Seeders;

use App\Domains\Accounting\Models\ChartOfAccount;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChartOfAccountsSeeder extends Seeder
{
    public function run(): void
    {
        if (ChartOfAccount::count() > 0) {
            $this->command->info('Chart of Accounts already seeded. Skipping.');
            return;
        }

        DB::transaction(function () {
            $this->command->info('Seeding Chart of Accounts...');

            // Assets
            $assets = ChartOfAccount::create([
                'account_code' => '1000', 
                'account_name' => 'Assets', 
                'account_type' => 'asset', 
                'account_category' => 'Assets',
                'is_control_account' => true
            ]);
            
            $currentAssets = ChartOfAccount::create([
                'account_code' => '1100', 
                'account_name' => 'Current Assets', 
                'account_type' => 'asset', 
                'account_category' => 'Current Assets',
                'parent_id' => $assets->id, 
                'is_control_account' => true
            ]);
            
            ChartOfAccount::create([
                'account_code' => '1110', 
                'account_name' => 'Cash and Cash Equivalents', 
                'account_type' => 'asset', 
                'account_category' => 'Cash',
                'parent_id' => $currentAssets->id
            ]);
            
            ChartOfAccount::create([
                'account_code' => '1120', 
                'account_name' => 'Accounts Receivable', 
                'account_type' => 'asset', 
                'account_category' => 'Receivables',
                'parent_id' => $currentAssets->id, 
                'system_name' => 'accounts_receivable'
            ]);
            
            ChartOfAccount::create([
                'account_code' => '1130', 
                'account_name' => 'Inventory', 
                'account_type' => 'asset', 
                'account_category' => 'Inventory',
                'parent_id' => $currentAssets->id, 
                'system_name' => 'inventory'
            ]);
            
            $fixedAssets = ChartOfAccount::create([
                'account_code' => '1200', 
                'account_name' => 'Fixed Assets', 
                'account_type' => 'asset', 
                'account_category' => 'Fixed Assets',
                'parent_id' => $assets->id, 
                'is_control_account' => true
            ]);
            
            ChartOfAccount::create([
                'account_code' => '1210', 
                'account_name' => 'Property, Plant and Equipment', 
                'account_type' => 'asset', 
                'account_category' => 'Property & Equipment',
                'parent_id' => $fixedAssets->id
            ]);

            // Liabilities
            $liabilities = ChartOfAccount::create([
                'account_code' => '2000', 
                'account_name' => 'Liabilities', 
                'account_type' => 'liability', 
                'account_category' => 'Liabilities',
                'is_control_account' => true
            ]);
            
            $currentLiabilities = ChartOfAccount::create([
                'account_code' => '2100', 
                'account_name' => 'Current Liabilities', 
                'account_type' => 'liability', 
                'account_category' => 'Current Liabilities',
                'parent_id' => $liabilities->id, 
                'is_control_account' => true
            ]);
            
            ChartOfAccount::create([
                'account_code' => '2110', 
                'account_name' => 'Accounts Payable', 
                'account_type' => 'liability', 
                'account_category' => 'Payables',
                'parent_id' => $currentLiabilities->id, 
                'system_name' => 'accounts_payable'
            ]);

            // Equity
            $equity = ChartOfAccount::create([
                'account_code' => '3000', 
                'account_name' => 'Equity', 
                'account_type' => 'equity', 
                'account_category' => 'Equity',
                'is_control_account' => true
            ]);
            
            ChartOfAccount::create([
                'account_code' => '3100', 
                'account_name' => 'Retained Earnings', 
                'account_type' => 'equity', 
                'account_category' => 'Retained Earnings',
                'parent_id' => $equity->id, 
                'system_name' => 'retained_earnings'
            ]);

            // Revenue
            $revenue = ChartOfAccount::create([
                'account_code' => '4000', 
                'account_name' => 'Revenue', 
                'account_type' => 'revenue', 
                'account_category' => 'Revenue',
                'is_control_account' => true
            ]);
            
            ChartOfAccount::create([
                'account_code' => '4100', 
                'account_name' => 'Sales Revenue', 
                'account_type' => 'revenue', 
                'account_category' => 'Sales Revenue',
                'parent_id' => $revenue->id, 
                'system_name' => 'sales_revenue'
            ]);

            // Expenses
            $expenses = ChartOfAccount::create([
                'account_code' => '5000', 
                'account_name' => 'Expenses', 
                'account_type' => 'expense', 
                'account_category' => 'Expenses',
                'is_control_account' => true
            ]);
            
            $operatingExpenses = ChartOfAccount::create([
                'account_code' => '5100', 
                'account_name' => 'Operating Expenses', 
                'account_type' => 'expense', 
                'account_category' => 'Operating Expenses',
                'parent_id' => $expenses->id, 
                'is_control_account' => true
            ]);
            
            ChartOfAccount::create([
                'account_code' => '5110', 
                'account_name' => 'Cost of Goods Sold', 
                'account_type' => 'expense', 
                'account_category' => 'Cost of Sales',
                'parent_id' => $operatingExpenses->id, 
                'system_name' => 'cost_of_goods_sold'
            ]);

            $this->command->info('Chart of Accounts seeded successfully.');
        });
    }
}