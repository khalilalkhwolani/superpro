<?php

namespace App\Domains\Accounting\Queries;

use App\Domains\Accounting\Models\ChartOfAccount;
use Illuminate\Support\Collection;

class AgingReportQuery
{
    public function getReceivablesAgingReport(string $asOfDate = null): array
    {
        $date = $asOfDate ? \Carbon\Carbon::parse($asOfDate) : now();

        $receivableAccounts = ChartOfAccount::where('type', 'receivable')
            ->with(['journalEntryLines' => function ($query) use ($date) {
                $query->whereHas('journalEntry', function ($jeQuery) use ($date) {
                    $jeQuery->where('entry_date', '<=', $date)
                           ->where('status', 'approved');
                })->orderBy('created_at');
            }])
            ->get();

        $agingBuckets = [
            'current' => ['label' => 'Current (0-30 days)', 'min_days' => 0, 'max_days' => 30, 'total' => 0],
            '31_60' => ['label' => '31-60 days', 'min_days' => 31, 'max_days' => 60, 'total' => 0],
            '61_90' => ['label' => '61-90 days', 'min_days' => 61, 'max_days' => 90, 'total' => 0],
            '91_120' => ['label' => '91-120 days', 'min_days' => 91, 'max_days' => 120, 'total' => 0],
            'over_120' => ['label' => 'Over 120 days', 'min_days' => 121, 'max_days' => null, 'total' => 0],
        ];

        $detailedReceivables = [];

        foreach ($receivableAccounts as $account) {
            $balance = $this->calculateAccountBalance($account);

            if ($balance > 0) {
                $agingDays = $this->calculateAgingDays($account, $date);

                $detailedReceivables[] = [
                    'account_id' => $account->id,
                    'account_number' => $account->account_number,
                    'account_name' => $account->name,
                    'balance' => $balance,
                    'aging_days' => $agingDays,
                    'aging_bucket' => $this->getAgingBucket($agingDays),
                ];

                // Add to aging bucket totals
                $bucket = $this->getAgingBucket($agingDays);
                $agingBuckets[$bucket]['total'] += $balance;
            }
        }

        return [
            'as_of_date' => $date->format('Y-m-d'),
            'aging_buckets' => $agingBuckets,
            'detailed_receivables' => collect($detailedReceivables)->sortBy('aging_days'),
            'summary' => [
                'total_receivables' => collect($detailedReceivables)->sum('balance'),
                'count_over_30_days' => collect($detailedReceivables)->where('aging_days', '>', 30)->count(),
                'amount_over_30_days' => collect($detailedReceivables)->where('aging_days', '>', 30)->sum('balance'),
                'count_over_90_days' => collect($detailedReceivables)->where('aging_days', '>', 90)->count(),
                'amount_over_90_days' => collect($detailedReceivables)->where('aging_days', '>', 90)->sum('balance'),
            ],
        ];
    }

    public function getPayablesAgingReport(string $asOfDate = null): array
    {
        $date = $asOfDate ? \Carbon\Carbon::parse($asOfDate) : now();

        $payableAccounts = ChartOfAccount::where('type', 'payable')
            ->with(['journalEntryLines' => function ($query) use ($date) {
                $query->whereHas('journalEntry', function ($jeQuery) use ($date) {
                    $jeQuery->where('entry_date', '<=', $date)
                           ->where('status', 'approved');
                })->orderBy('created_at');
            }])
            ->get();

        $agingBuckets = [
            'current' => ['label' => 'Current (0-30 days)', 'min_days' => 0, 'max_days' => 30, 'total' => 0],
            '31_60' => ['label' => '31-60 days', 'min_days' => 31, 'max_days' => 60, 'total' => 0],
            '61_90' => ['label' => '61-90 days', 'min_days' => 61, 'max_days' => 90, 'total' => 0],
            '91_120' => ['label' => '91-120 days', 'min_days' => 91, 'max_days' => 120, 'total' => 0],
            'over_120' => ['label' => 'Over 120 days', 'min_days' => 121, 'max_days' => null, 'total' => 0],
        ];

        $detailedPayables = [];

        foreach ($payableAccounts as $account) {
            $balance = $this->calculateAccountBalance($account);

            if ($balance > 0) {
                $agingDays = $this->calculateAgingDays($account, $date);

                $detailedPayables[] = [
                    'account_id' => $account->id,
                    'account_number' => $account->account_number,
                    'account_name' => $account->name,
                    'balance' => $balance,
                    'aging_days' => $agingDays,
                    'aging_bucket' => $this->getAgingBucket($agingDays),
                ];

                // Add to aging bucket totals
                $bucket = $this->getAgingBucket($agingDays);
                $agingBuckets[$bucket]['total'] += $balance;
            }
        }

        return [
            'as_of_date' => $date->format('Y-m-d'),
            'aging_buckets' => $agingBuckets,
            'detailed_payables' => collect($detailedPayables)->sortBy('aging_days'),
            'summary' => [
                'total_payables' => collect($detailedPayables)->sum('balance'),
                'count_over_30_days' => collect($detailedPayables)->where('aging_days', '>', 30)->count(),
                'amount_over_30_days' => collect($detailedPayables)->where('aging_days', '>', 30)->sum('balance'),
                'count_over_90_days' => collect($detailedPayables)->where('aging_days', '>', 90)->count(),
                'amount_over_90_days' => collect($detailedPayables)->where('aging_days', '>', 90)->sum('balance'),
            ],
        ];
    }

    private function calculateAccountBalance($account): float
    {
        $debitTotal = $account->journalEntryLines->sum('debit_amount');
        $creditTotal = $account->journalEntryLines->sum('credit_amount');

        // For receivables and payables, balance is credit - debit (normal balance is credit)
        return $creditTotal - $debitTotal;
    }

    private function calculateAgingDays($account, \Carbon\Carbon $asOfDate): int
    {
        // Find the earliest journal entry line for this account
        $earliestEntry = $account->journalEntryLines->first();

        if (!$earliestEntry || !$earliestEntry->journalEntry) {
            return 0;
        }

        $entryDate = \Carbon\Carbon::parse($earliestEntry->journalEntry->entry_date);
        return $entryDate->diffInDays($asOfDate);
    }

    private function getAgingBucket(int $days): string
    {
        if ($days <= 30) return 'current';
        if ($days <= 60) return '31_60';
        if ($days <= 90) return '61_90';
        if ($days <= 120) return '91_120';
        return 'over_120';
    }
}