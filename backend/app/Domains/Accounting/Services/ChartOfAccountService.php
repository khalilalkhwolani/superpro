<?php

namespace App\Domains\Accounting\Services;

use App\Domains\Accounting\Models\ChartOfAccount;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;

class ChartOfAccountService
{
    /**
     * Get the complete chart of accounts tree with caching.
     */
    public function getTree(): array
    {
        return Cache::remember('coa_tree', 3600, function () {
            return $this->buildTree();
        });
    }

    /**
     * Build the hierarchical tree structure from database.
     */
    private function buildTree(): array
    {
        $accounts = ChartOfAccount::orderBy('path')->get();

        $tree = [];
        $map = [];

        foreach ($accounts as $account) {
            $accountArray = $account->toArray();
            $accountArray['children'] = [];

            if ($account->parent_id === null) {
                // Root level
                $tree[] = &$accountArray;
            } else {
                // Child level - attach to parent
                if (isset($map[$account->parent_id])) {
                    $map[$account->parent_id]['children'][] = &$accountArray;
                }
            }

            $map[$account->id] = &$accountArray;
        }

        return $tree;
    }

    /**
     * Create a new account with path and depth calculation.
     */
    public function createAccount(array $data): ChartOfAccount
    {
        return DB::transaction(function () use ($data) {
            // Validate parent exists if provided
            if (isset($data['parent_id']) && $data['parent_id']) {
                $parent = ChartOfAccount::find($data['parent_id']);
                if (!$parent) {
                    throw new \Exception('Parent account not found.');
                }
            }

            // Create the account
            $account = ChartOfAccount::create($data);

            // Calculate and update path and depth
            $this->updatePathAndDepth($account);

            // Clear cache
            Cache::forget('coa_tree');

            return $account->fresh();
        });
    }

    /**
     * Update an existing account.
     */
    public function updateAccount(int $id, array $data): ChartOfAccount
    {
        return DB::transaction(function () use ($id, $data) {
            $account = ChartOfAccount::findOrFail($id);

            // Check for circular reference
            if (isset($data['parent_id']) && $data['parent_id']) {
                if ($this->wouldCreateCircularReference($id, $data['parent_id'])) {
                    throw new \Exception('Cannot create circular reference in account hierarchy.');
                }
            }

            $account->update($data);

            // If parent changed, recalculate paths and depths for this account and all descendants
            if (array_key_exists('parent_id', $data)) {
                $this->updatePathAndDepth($account);
                $this->updateDescendantsPathsAndDepths($account->id);
            }

            // Clear cache
            Cache::forget('coa_tree');

            return $account->fresh();
        });
    }

    /**
     * Delete an account.
     */
    public function deleteAccount(int $id): bool
    {
        $account = ChartOfAccount::findOrFail($id);

        // Check for children
        if ($account->children()->exists()) {
            throw new \Exception('Cannot delete account with child accounts.');
        }

        // Check for journal entries
        if ($account->journalEntryLines()->exists()) {
            throw new \Exception('Cannot delete account with existing journal entries.');
        }

        $account->delete();

        // Clear cache
        Cache::forget('coa_tree');

        return true;
    }

    /**
     * Update path and depth for a single account.
     */
    private function updatePathAndDepth(ChartOfAccount $account): void
    {
        if ($account->parent_id === null) {
            $account->update([
                'path' => (string) $account->id,
                'depth' => 0
            ]);
        } else {
            $parent = ChartOfAccount::find($account->parent_id);
            if ($parent) {
                $account->update([
                    'path' => $parent->path . ',' . $account->id,
                    'depth' => $parent->depth + 1
                ]);
            }
        }
    }

    /**
     * Update paths and depths for all descendants of an account.
     */
    private function updateDescendantsPathsAndDepths(int $accountId): void
    {
        $descendants = ChartOfAccount::where('path', 'like', "%{$accountId}%")
            ->where('id', '!=', $accountId)
            ->orderBy('depth')
            ->get();

        foreach ($descendants as $descendant) {
            $this->updatePathAndDepth($descendant);
        }
    }

    /**
     * Check if moving an account would create a circular reference.
     */
    private function wouldCreateCircularReference(int $accountId, int $newParentId): bool
    {
        // Check if the new parent is a descendant of the account
        $descendantPaths = ChartOfAccount::where('path', 'like', "{$accountId},%")
            ->orWhere('path', 'like', "%,{$accountId},%")
            ->pluck('id')
            ->toArray();

        return in_array($newParentId, $descendantPaths);
    }

    /**
     * Get accounts by type.
     */
    public function getAccountsByType(string $type): Collection
    {
        return Cache::remember("coa_by_type_{$type}", 3600, function () use ($type) {
            return ChartOfAccount::where('account_type', $type)
                ->where('is_active', true)
                ->orderBy('account_name')
                ->get();
        });
    }

    /**
     * Get active accounts for dropdowns.
     */
    public function getActiveAccounts(): Collection
    {
        return Cache::remember('coa_active', 3600, function () {
            return ChartOfAccount::where('is_active', true)
                ->orderBy('account_name')
                ->get();
        });
    }

    /**
     * Clear all COA caches.
     */
    public function clearCache(): void
    {
        Cache::forget('coa_tree');
        Cache::forget('coa_active');

        // Clear type-specific caches
        $types = ['asset', 'liability', 'equity', 'revenue', 'expense'];
        foreach ($types as $type) {
            Cache::forget("coa_by_type_{$type}");
        }
    }
}