<?php

namespace Tests\Traits;

trait CreatesChartOfAccounts
{
    protected function createChartOfAccounts(): void
    {
        // firstOrCreate required chart of accounts for testing with specific IDs
        \App\Domains\Accounting\Models\ChartOfAccount::firstOrCreate([
            'id' => 1,
            'account_code' => '1000',
            'account_name' => 'Accounts Receivable',
            'system_name' => 'Accounts Receivable',
            'account_type' => 'asset',
            'account_category' => 'Current Assets',
            'is_active' => true,
        ]);

        \App\Domains\Accounting\Models\ChartOfAccount::firstOrCreate([
            'id' => 2,
            'account_code' => '4001',
            'account_name' => 'Sales Revenue',
            'system_name' => 'Sales Revenue',
            'account_type' => 'revenue',
            'account_category' => 'Revenue',
            'is_active' => true,
        ]);

        \App\Domains\Accounting\Models\ChartOfAccount::firstOrCreate([
            'id' => 3,
            'account_code' => '2000',
            'account_name' => 'Inventory',
            'system_name' => 'Inventory',
            'account_type' => 'asset',
            'account_category' => 'Current Assets',
            'is_active' => true,
        ]);

        \App\Domains\Accounting\Models\ChartOfAccount::firstOrCreate([
            'id' => 4,
            'account_code' => '5001',
            'account_name' => 'Cost of Goods Sold',
            'system_name' => 'Cost of Goods Sold',
            'account_type' => 'expense',
            'account_category' => 'Cost of Goods Sold',
            'is_active' => true,
        ]);

        // Clear AccountMap cache to ensure fresh data
        app(\App\Domains\Accounting\Services\AccountMap::class)->clearCache();
        app(\App\Shared\Services\AccountMap::class)->clearCache();
    }
}
