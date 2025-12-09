<?php

namespace App\Domains\Accounting\Queries;

use App\Domains\Accounting\Models\ChartOfAccount;
use App\Domains\Accounting\Models\JournalEntryLine;
use Illuminate\Support\Collection;

class CashFlowQuery
{
    public function getCashFlowStatement(string $startDate, string $endDate): array
    {
        $start = \Carbon\Carbon::parse($startDate)->startOfDay();
        $end = \Carbon\Carbon::parse($endDate)->endOfDay();

        $operatingActivities = $this->getOperatingCashFlows($start, $end);
        $investingActivities = $this->getInvestingCashFlows($start, $end);
        $financingActivities = $this->getFinancingCashFlows($start, $end);

        $netCashFromOperating = $operatingActivities->sum('amount');
        $netCashFromInvesting = $investingActivities->sum('amount');
        $netCashFromFinancing = $financingActivities->sum('amount');
        $netCashFlow = $netCashFromOperating + $netCashFromInvesting + $netCashFromFinancing;

        // Get beginning and ending cash balances
        $beginningCash = $this->getCashBalance($start->copy()->subDay());
        $endingCash = $this->getCashBalance($end);

        return [
            'period' => [
                'start_date' => $start->format('Y-m-d'),
                'end_date' => $end->format('Y-m-d'),
            ],
            'cash_flows_from_operating_activities' => [
                'activities' => $operatingActivities,
                'net_cash' => $netCashFromOperating,
            ],
            'cash_flows_from_investing_activities' => [
                'activities' => $investingActivities,
                'net_cash' => $netCashFromInvesting,
            ],
            'cash_flows_from_financing_activities' => [
                'activities' => $financingActivities,
                'net_cash' => $netCashFromFinancing,
            ],
            'net_cash_flow' => $netCashFlow,
            'beginning_cash_balance' => $beginningCash,
            'ending_cash_balance' => $endingCash,
            'reconciliation' => ($beginningCash + $netCashFlow) === $endingCash,
        ];
    }

    private function getOperatingCashFlows(\Carbon\Carbon $start, \Carbon\Carbon $end): Collection
    {
        // Operating activities typically include revenues, expenses, and changes in working capital
        $operatingAccounts = ['revenue', 'expense', 'receivable', 'payable'];

        return $this->getCashFlowsByAccountTypes($operatingAccounts, $start, $end);
    }

    private function getInvestingCashFlows(\Carbon\Carbon $start, \Carbon\Carbon $end): Collection
    {
        // Investing activities typically include purchases/sales of fixed assets
        $investingAccounts = ['fixed_asset'];

        return $this->getCashFlowsByAccountTypes($investingAccounts, $start, $end);
    }

    private function getFinancingCashFlows(\Carbon\Carbon $start, \Carbon\Carbon $end): Collection
    {
        // Financing activities typically include debt and equity transactions
        $financingAccounts = ['equity', 'liability'];

        return $this->getCashFlowsByAccountTypes($financingAccounts, $start, $end);
    }

    private function getCashFlowsByAccountTypes(array $accountTypes, \Carbon\Carbon $start, \Carbon\Carbon $end): Collection
    {
        return ChartOfAccount::whereIn('type', $accountTypes)
            ->with(['journalEntryLines' => function ($query) use ($start, $end) {
                $query->whereHas('journalEntry', function ($jeQuery) use ($start, $end) {
                    $jeQuery->whereBetween('entry_date', [$start, $end])
                           ->where('status', 'approved');
                });
            }])
            ->get()
            ->map(function ($account) {
                $debitTotal = $account->journalEntryLines->sum('debit_amount');
                $creditTotal = $account->journalEntryLines->sum('credit_amount');

                // Cash flow impact depends on account type and normal balance
                $amount = $this->calculateCashFlowImpact($account, $debitTotal, $creditTotal);

                return [
                    'account_id' => $account->id,
                    'account_number' => $account->account_number,
                    'account_name' => $account->name,
                    'account_type' => $account->type,
                    'amount' => $amount,
                ];
            })
            ->filter(function ($activity) {
                return abs($activity['amount']) > 0.01;
            });
    }

    private function calculateCashFlowImpact($account, $debitTotal, $creditTotal): float
    {
        // This is a simplified calculation - in practice, this would be more complex
        // based on the specific accounting rules for each type of transaction
        switch ($account->type) {
            case 'revenue':
                return $creditTotal - $debitTotal; // Cash receipts from revenues
            case 'expense':
                return $debitTotal - $creditTotal; // Cash payments for expenses
            case 'receivable':
                return $debitTotal - $creditTotal; // Changes in receivables affect cash
            case 'payable':
                return $creditTotal - $debitTotal; // Changes in payables affect cash
            case 'fixed_asset':
                return $debitTotal - $creditTotal; // Purchases of assets reduce cash
            case 'equity':
                return $creditTotal - $debitTotal; // Equity infusions increase cash
            case 'liability':
                return $creditTotal - $debitTotal; // Borrowing increases cash
            default:
                return 0;
        }
    }

    private function getCashBalance(\Carbon\Carbon $date): float
    {
        // Get cash and cash equivalents balance as of the given date
        return ChartOfAccount::where('type', 'asset')
            ->where('name', 'like', '%cash%')
            ->with(['journalEntryLines' => function ($query) use ($date) {
                $query->whereHas('journalEntry', function ($jeQuery) use ($date) {
                    $jeQuery->where('entry_date', '<=', $date)
                           ->where('status', 'approved');
                });
            }])
            ->get()
            ->sum(function ($account) {
                $debitTotal = $account->journalEntryLines->sum('debit_amount');
                $creditTotal = $account->journalEntryLines->sum('credit_amount');
                return $debitTotal - $creditTotal;
            });
    }
}