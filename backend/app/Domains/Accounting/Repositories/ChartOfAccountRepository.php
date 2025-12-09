<?php

namespace App\Domains\Accounting\Repositories;

use App\Domains\Accounting\Models\ChartOfAccount;
use Illuminate\Database\Eloquent\Collection;

class ChartOfAccountRepository
{
    /**
     * Get all accounts with optional filters
     */
    public function getAll(array $filters = []): Collection
    {
        $query = ChartOfAccount::query();

        if (isset($filters['type'])) {
            $query->where('account_type', $filters['type']);
        }

        if (isset($filters['active'])) {
            $query->where('is_active', $filters['active']);
        }

        return $query->orderBy('account_code')->get();
    }

    /**
     * Find account by ID
     */
    public function findById(int $id): ?ChartOfAccount
    {
        return ChartOfAccount::find($id);
    }

    /**
     * Find account by code
     */
    public function findByCode(string $code): ?ChartOfAccount
    {
        return ChartOfAccount::where('account_code', $code)->first();
    }

    /**
     * Find account by system name
     */
    public function findBySystemName(string $systemName): ?ChartOfAccount
    {
        return ChartOfAccount::where('system_name', $systemName)->first();
    }

    /**
     * Create new account
     */
    public function create(array $data): ChartOfAccount
    {
        return ChartOfAccount::create($data);
    }

    /**
     * Update existing account
     */
    public function update(int $id, array $data): ChartOfAccount
    {
        $account = $this->findById($id);
        $account->update($data);
        return $account->fresh();
    }

    /**
     * Delete account
     */
    public function delete(int $id): bool
    {
        $account = $this->findById($id);
        return $account->delete();
    }

    /**
     * Get account tree structure
     */
    public function getTree(): array
    {
        return ChartOfAccount::orderBy('path')->get()->toArray();
    }

    /**
     * Get active accounts for dropdowns
     */
    public function getActiveAccounts(): Collection
    {
        return ChartOfAccount::where('is_active', true)
            ->orderBy('account_name')
            ->get();
    }

    /**
     * Get accounts by type
     */
    public function getAccountsByType(string $type): Collection
    {
        return ChartOfAccount::where('account_type', $type)
            ->where('is_active', true)
            ->orderBy('account_name')
            ->get();
    }
}