<?php

namespace App\Domains\Accounting\Services;

use App\Domains\Accounting\Models\ChartOfAccount;
use Illuminate\Support\Facades\Cache;

class AccountMap
{
    private static $accountCache = null;

    /**
     * Get system account ID by system name
     *
     * @param string $systemName
     * @return int
     * @throws \Exception
     */
    public function getAccountId(string $systemName): int
    {
        $this->warmCache();

        if (!isset(self::$accountCache[$systemName])) {
            throw new \Exception("System account '{$systemName}' not found. Please ensure the ChartOfAccountsSeeder has been run.");
        }

        return self::$accountCache[$systemName];
    }

    /**
     * Get system account by system name
     *
     * @param string $systemName
     * @return ChartOfAccount|null
     */
    public function getAccount(string $systemName): ?ChartOfAccount
    {
        $accountId = $this->getAccountId($systemName);
        return ChartOfAccount::find($accountId);
    }

    /**
     * Get multiple system accounts by system names
     *
     * @param array $systemNames
     * @return array
     */
    public function getMultipleAccounts(array $systemNames): array
    {
        $accounts = [];
        foreach ($systemNames as $systemName) {
            $accounts[$systemName] = $this->getAccount($systemName);
        }
        return $accounts;
    }

    /**
     * Get multiple system account IDs by system names
     *
     * @param array $systemNames
     * @return array
     */
    public function getMultipleAccountIds(array $systemNames): array
    {
        $accountIds = [];
        foreach ($systemNames as $systemName) {
            $accountIds[$systemName] = $this->getAccountId($systemName);
        }
        return $accountIds;
    }

    /**
     * Warm up the cache with all system accounts
     *
     * @return void
     */
    private function warmCache(): void
    {
        if (self::$accountCache === null) {
            self::$accountCache = Cache::rememberForever('system_accounts_map', function () {
                return ChartOfAccount::whereNotNull('system_name')
                    ->where('is_active', true)
                    ->pluck('id', 'system_name')
                    ->toArray();
            });
        }
    }

    /**
     * Clear the cache (useful for testing or after seeder runs)
     *
     * @return void
     */
    public function clearCache(): void
    {
        self::$accountCache = null;
        Cache::forget('system_accounts_map');
    }

    /**
     * Check if a system account exists
     *
     * @param string $systemName
     * @return bool
     */
    public function accountExists(string $systemName): bool
    {
        try {
            $this->getAccountId($systemName);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}