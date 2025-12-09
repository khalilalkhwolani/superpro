<?php

namespace App\Domains\Accounting\Queries;

use App\Domains\Accounting\Models\ChartOfAccount;
use App\Domains\Accounting\Models\JournalEntryLine;
use Illuminate\Support\Collection;

class IncomeStatementQuery
{
    public function getIncomeStatement(string $startDate, string $endDate): array
    {
        $start = \Carbon\Carbon::parse($startDate)->startOfDay();
        $end = \Carbon\Carbon::parse($endDate)->endOfDay();

        $revenues = $this->getAccountBalances('revenue', $start, $end);
        $expenses = $this->getAccountBalances('expense', $start, $end);

        $totalRevenues = $revenues->sum('balance');
        $totalExpenses = $expenses->sum('balance');
        $netIncome = $totalRevenues - $totalExpenses;

        return [
            'period' => [
                'start_date' => $start->format('Y-m-d'),
                'end_date' => $end->format('Y-m-d'),
            ],
            'revenues' => [
                'accounts' => $revenues,
                'total' => $totalRevenues,
            ],
            'expenses' => [
                'accounts' => $expenses,
                'total' => $totalExpenses,
            ],
            'net_income' => $netIncome,
        ];
    }

    public function getProfitAndLossComparison(array $periods): array
    {
        $results = [];

        foreach ($periods as $period) {
            $results[] = [
                'period' => $period,
                'data' => $this->getIncomeStatement($period['start_date'], $period['end_date']),
            ];
        }

        return $results;
    }

    private function getAccountBalances(string $accountType, \Carbon\Carbon $startDate, \Carbon\Carbon $endDate): Collection
    {
        return ChartOfAccount::where('type', $accountType)
            ->with(['journalEntryLines' => function ($query) use ($startDate, $endDate) {
                $query->whereHas('journalEntry', function ($jeQuery) use ($startDate, $endDate) {
                    $jeQuery->whereBetween('entry_date', [$startDate, $endDate])
                           ->where('status', 'approved');
                });
            }])
            ->get()
            ->map(function ($account) {
                $debitTotal = $account->journalEntryLines->sum('debit_amount');
                $creditTotal = $account->journalEntryLines->sum('credit_amount');

                $balance = 0;
                if ($account->type === 'revenue') {
                    $balance = $creditTotal - $debitTotal; // Revenues are credits
                } elseif ($account->type === 'expense') {
                    $balance = $debitTotal - $creditTotal; // Expenses are debits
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