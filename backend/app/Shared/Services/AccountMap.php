<?php

namespace App\Shared\Services;

use App\Models\ChartOfAccount;
use Illuminate\Support\Facades\Cache;

class AccountMap
{
    /**
     * Get system account by system name
     *
     * @param string $systemName
     * @return ChartOfAccount|null
     */
    public function getBySystemName(string $systemName): ?ChartOfAccount
    {
        return Cache::rememberForever("account_{$systemName}", function () use ($systemName) {
            return ChartOfAccount::where('system_name', $systemName)->first();
        });
    }

    /**
     * Get multiple system accounts by system names
     *
     * @param array $systemNames
     * @return array
     */
    public function getMultipleBySystemNames(array $systemNames): array
    {
        $accounts = [];
        foreach ($systemNames as $systemName) {
            $accounts[$systemName] = $this->getBySystemName($systemName);
        }
        return $accounts;
    }

    /**
     * Get multiple account IDs by system names
     *
     * @param array $systemNames
     * @return array
     */
    public function getMultipleAccountIds(array $systemNames): array
    {
        $accounts = $this->getMultipleBySystemNames($systemNames);
        $accountIds = [];

        foreach ($accounts as $systemName => $account) {
            if ($account) {
                $accountIds[$systemName] = $account->id;
            } else {
                throw new \Exception("System account '{$systemName}' not found. Please ensure the ChartOfAccountsSeeder has been run.");
            }
        }

        return $accountIds;
    }

    /**
     * Clear cache for all accounts
     *
     * @return void
     */
    public function clearCache(): void
    {
        $systemNames = [
            'Cash on Hand',
            'Accounts Receivable',
            'Inventory',
            'Sales Revenue',
            'Cost of Goods Sold',
            'VAT Payable',
            'Sales Discounts',
        ];

        foreach ($systemNames as $systemName) {
            Cache::forget("account_{$systemName}");
        }
    }
}