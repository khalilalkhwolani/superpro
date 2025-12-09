<?php

namespace App\Domains\Accounting\Queries;

use App\Domains\Accounting\Models\ChartOfAccount;
use App\Domains\Accounting\Models\JournalEntryLine;
use Illuminate\Support\Collection;

class BalanceSheetQuery
{
    public function getBalanceSheet(string $asOfDate = null): array
    {
        $date = $asOfDate ? \Carbon\Carbon::parse($asOfDate) : now();

        $assets = $this->getAccountBalances('asset', $date);
        $liabilities = $this->getAccountBalances('liability', $date);
        $equity = $this->getAccountBalances('equity', $date);

        $totalAssets = $assets->sum('balance');
        $totalLiabilities = $liabilities->sum('balance');
        $totalEquity = $equity->sum('balance');

        return [
            'as_of_date' => $date->format('Y-m-d'),
            'assets' => [
                'accounts' => $assets,
                'total' => $totalAssets,
            ],
            'liabilities' => [
                'accounts' => $liabilities,
                'total' => $totalLiabilities,
            ],
            'equity' => [
                'accounts' => $equity,
                'total' => $totalEquity,
            ],
            'liabilities_and_equity_total' => $totalLiabilities + $totalEquity,
            'is_balanced' => abs($totalAssets - ($totalLiabilities + $totalEquity)) < 0.01,
        ];
    }

    private function getAccountBalances(string $accountType, \Carbon\Carbon $date): Collection
    {
        return ChartOfAccount::where('type', $accountType)
            ->with(['journalEntryLines' => function ($query) use ($date) {
                $query->whereHas('journalEntry', function ($jeQuery) use ($date) {
                    $jeQuery->where('entry_date', '<=', $date)
                           ->where('status', 'approved');
                });
            }])
            ->get()
            ->map(function ($account) {
                $debitTotal = $account->journalEntryLines->sum('debit_amount');
                $creditTotal = $account->journalEntryLines->sum('credit_amount');

                $balance = 0;
                if (in_array($account->type, ['asset', 'expense'])) {
                    $balance = $debitTotal - $creditTotal;
                } else {
                    $balance = $creditTotal - $debitTotal;
                }

                return [
                    'id' => $account->id,
                    'account_number' => $account->account_number,
                    'name' => $account->name,
                    'type' => $account->type,
                    'balance' => $balance,
                ];
            })
            ->filter(function ($account) {
                return abs($account['balance']) > 0.01;
            })
            ->sortBy('account_number');
    }
}