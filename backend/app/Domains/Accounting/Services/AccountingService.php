<?php

namespace App\Domains\Accounting\Services;

use App\Domains\Accounting\DTOs\JournalEntryData;
use App\Domains\Accounting\Exceptions\AccountingException;

class AccountingService
{
    public function validateJournalEntryData(JournalEntryData $data): void
    {
        if (empty($data->description)) {
            throw new AccountingException('Journal entry description is required');
        }

        if (empty($data->lines)) {
            throw new AccountingException('Journal entry must have at least one line');
        }

        $totalDebit = 0;
        $totalCredit = 0;

        foreach ($data->lines as $line) {
            if (!isset($line['account_id'])) {
                throw new AccountingException('Each line must have an account_id');
            }

            $debit = $line['debit_amount'] ?? 0;
            $credit = $line['credit_amount'] ?? 0;

            if ($debit > 0 && $credit > 0) {
                throw new AccountingException('A line cannot have both debit and credit amounts');
            }

            $totalDebit += $debit;
            $totalCredit += $credit;
        }

        if (abs($totalDebit - $totalCredit) > 0.01) {
            throw new AccountingException('Journal entry must be balanced (debits = credits)');
        }
    }

    public function validateChartOfAccountData(\App\Domains\Accounting\DTOs\ChartOfAccountData $data): void
    {
        if (empty($data->account_code)) {
            throw new AccountingException('Account code is required');
        }

        if (empty($data->account_name)) {
            throw new AccountingException('Account name is required');
        }

        if (!in_array($data->account_type, ['asset', 'liability', 'equity', 'revenue', 'expense'])) {
            throw new AccountingException('Invalid account type');
        }
    }

    public function generateAccountCode(string $accountType, ?int $parentId = null): string
    {
        // Generate hierarchical account codes
        if ($parentId) {
            $parent = \App\Domains\Accounting\Models\ChartOfAccount::find($parentId);
            if ($parent) {
                return $parent->account_code . '.001'; // Simple increment
            }
        }

        // Base codes for account types
        $baseCodes = [
            'asset' => '1',
            'liability' => '2',
            'equity' => '3',
            'revenue' => '4',
            'expense' => '5',
        ];

        return $baseCodes[$accountType] . '000';
    }

    public function getAccountHierarchy(): array
    {
        $accounts = \App\Domains\Accounting\Models\ChartOfAccount::active()
            ->orderBy('account_code')
            ->get();

        return $this->buildHierarchy($accounts);
    }

    private function buildHierarchy($accounts, $parentId = null): array
    {
        $hierarchy = [];

        foreach ($accounts as $account) {
            if ($account->parent_id == $parentId) {
                $children = $this->buildHierarchy($accounts, $account->id);
                $hierarchy[] = [
                    'id' => $account->id,
                    'account_code' => $account->account_code,
                    'account_name' => $account->account_name,
                    'account_type' => $account->account_type,
                    'balance' => $account->balance,
                    'children' => $children,
                ];
            }
        }

        return $hierarchy;
    }
}