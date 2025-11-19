<?php

namespace App\Services;

use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class JournalEntryService
{
    /**
     * Create a new journal entry with lines
     *
     * @param array $data
     * @return JournalEntry
     * @throws \Exception
     */
    public function createJournalEntry(array $data): JournalEntry
    {
        // Validate input data
        $this->validateJournalEntryData($data);

        // Calculate totals and validate balance
        $totals = $this->calculateTotals($data['lines']);

        return DB::transaction(function () use ($data, $totals) {
            // Create the journal entry header
            $journalEntry = JournalEntry::create([
                'entry_number' => $this->generateEntryNumber(),
                'entry_date' => $data['entry_date'],
                'description' => $data['description'],
                'currency_id' => $data['currency_id'] ?? 1, // Default to currency ID 1
                'exchange_rate' => $data['exchange_rate'] ?? 1.0,
                'total_debit' => $totals['total_debit'],
                'total_credit' => $totals['total_credit'],
                'status' => $data['status'] ?? 'draft',
                'created_by' => Auth::id(),
                'source_type' => $data['source_type'] ?? null,
                'source_id' => $data['source_id'] ?? null,
            ]);

            // Create the journal entry lines
            $this->createJournalEntryLines($journalEntry, $data['lines']);

            return $journalEntry->load('journalEntryLines.account');
        });
    }

    /**
     * Validate the journal entry data
     *
     * @param array $data
     * @throws \Exception
     */
    private function validateJournalEntryData(array $data): void
    {
        if (!isset($data['entry_date'])) {
            throw new \Exception('Entry date is required');
        }

        if (!isset($data['description']) || empty($data['description'])) {
            throw new \Exception('Description is required');
        }

        if (!isset($data['lines']) || !is_array($data['lines']) || empty($data['lines'])) {
            throw new \Exception('At least one journal entry line is required');
        }

        foreach ($data['lines'] as $line) {
            if (!isset($line['account_id'])) {
                throw new \Exception('Account ID is required for each line');
            }

            if (!isset($line['debit_amount']) && !isset($line['credit_amount'])) {
                throw new \Exception('Each line must have either a debit or credit amount');
            }

            if ((isset($line['debit_amount']) && $line['debit_amount'] > 0) &&
                (isset($line['credit_amount']) && $line['credit_amount'] > 0)) {
                throw new \Exception('A line cannot have both debit and credit amounts');
            }
        }
    }

    /**
     * Calculate total debit and credit amounts and validate balance
     *
     * @param array $lines
     * @return array
     * @throws \Exception
     */
    private function calculateTotals(array $lines): array
    {
        $totalDebit = 0;
        $totalCredit = 0;

        foreach ($lines as $line) {
            $debit = $line['debit_amount'] ?? 0;
            $credit = $line['credit_amount'] ?? 0;

            $totalDebit += $debit;
            $totalCredit += $credit;
        }

        // Check if debits equal credits (fundamental accounting rule)
        if (abs($totalDebit - $totalCredit) > 0.01) { // Allow for small floating point differences

            throw new \Exception('Journal entry is not balanced. Debits must equal credits.');
        }

        return [
            'total_debit' => $totalDebit,
            'total_credit' => $totalCredit,
        ];
    }

    /**
     * Create journal entry lines
     *
     * @param JournalEntry $journalEntry
     * @param array $lines
     */
    private function createJournalEntryLines(JournalEntry $journalEntry, array $lines): void
    {
        $lineNumber = 1;

        foreach ($lines as $line) {
            JournalEntryLine::create([
                'entry_id' => $journalEntry->id,
                'account_id' => $line['account_id'],
                'line_no' => $lineNumber++,
                'description' => $line['description'] ?? $journalEntry->description,
                'debit_amount' => $line['debit_amount'] ?? 0,
                'credit_amount' => $line['credit_amount'] ?? 0,
                'branch_id' => $line['branch_id'] ?? null,
            ]);
        }
    }

    /**
     * Generate a unique entry number
     *
     * @return string
     */
    private function generateEntryNumber(): string
    {
        $date = now()->format('Y-m-d');
        $count = JournalEntry::whereDate('created_at', today())->count() + 1;

        return 'JE-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get the balance for a specific account from journal entries
     *
     * @param int $accountId
     * @return float
     */
    public function getAccountBalance(int $accountId): float
    {
        $debitSum = JournalEntryLine::where('account_id', $accountId)
            ->sum('debit_amount');

        $creditSum = JournalEntryLine::where('account_id', $accountId)
            ->sum('credit_amount');

        // For asset/liability accounts: Debit - Credit
        // For equity/revenue accounts: Credit - Debit
        // This is a simplified calculation - in practice, you'd need to know the account type
        return $debitSum - $creditSum;
    }

    /**
     * Get customer balance (accounts receivable)
     *
     * @param int $customerId
     * @return float
     */
    public function getCustomerBalance(int $customerId): float
    {
        $customer = \App\Models\Customer::findOrFail($customerId);

        if (!$customer->chartOfAccount) {
            return 0;
        }

        return $this->getAccountBalance($customer->chart_of_account_id);
    }
}