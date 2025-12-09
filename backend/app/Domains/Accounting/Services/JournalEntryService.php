<?php

namespace App\Domains\Accounting\Services;

use App\Domains\Accounting\Models\JournalEntry;
use App\Domains\Accounting\Models\JournalEntryLine;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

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

            // Clear account balance caches for affected accounts
            $accountIds = array_column($data['lines'], 'account_id');
            foreach ($accountIds as $accountId) {
                Cache::forget("account_balance_{$accountId}");
            }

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
        $cacheKey = "account_balance_{$accountId}";

        return Cache::remember($cacheKey, 1800, function () use ($accountId) { // Cache for 30 minutes
            $debitSum = JournalEntryLine::where('account_id', $accountId)
                ->sum('debit_amount');

            $creditSum = JournalEntryLine::where('account_id', $accountId)
                ->sum('credit_amount');

            // For asset/liability accounts: Debit - Credit
            // For equity/revenue accounts: Credit - Debit
            // This is a simplified calculation - in practice, you'd need to know the account type
            return $debitSum - $creditSum;
        });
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

    /**
     * Create journal entry for sales invoice
     *
     * @param int $salesInvoiceId
     * @return JournalEntry
     */
    public function createSalesJournalEntry(int $salesInvoiceId): JournalEntry
    {
        $salesInvoice = \App\Models\SalesInvoice::with('salesInvoiceItems.product')->findOrFail($salesInvoiceId);

        // Get account mappings
        $accountMap = app(\App\Domains\Accounting\Services\AccountMap::class);
        $receivablesAccount = $accountMap->getAccountId('Accounts Receivable');
        $salesRevenueAccount = $accountMap->getAccountId('Sales Revenue');
        $inventoryAccount = $accountMap->getAccountId('Inventory');
        $cogsAccount = $accountMap->getAccountId('Cost of Goods Sold');

        $lines = [];

        // 1. Debit: Accounts Receivable
        $lines[] = [
            'account_id' => $receivablesAccount,
            'debit_amount' => $salesInvoice->grand_total,
            'credit_amount' => 0,
            'description' => "Sales - Invoice {$salesInvoice->invoice_number}"
        ];

        // 2. Credit: Sales Revenue
        $lines[] = [
            'account_id' => $salesRevenueAccount,
            'debit_amount' => 0,
            'credit_amount' => $salesInvoice->subtotal,
            'description' => "Sales Revenue - Invoice {$salesInvoice->invoice_number}"
        ];

        // 3. Credit: Inventory (COGS)
        $totalCogs = 0;
        foreach ($salesInvoice->salesInvoiceItems as $item) {
            $totalCogs += ($item->quantity * $item->product->average_cost);
        }

        if ($totalCogs > 0) {
            $lines[] = [
                'account_id' => $cogsAccount,
                'debit_amount' => $totalCogs,
                'credit_amount' => 0,
                'description' => "Cost of Goods Sold - Invoice {$salesInvoice->invoice_number}"
            ];

            $lines[] = [
                'account_id' => $inventoryAccount,
                'debit_amount' => 0,
                'credit_amount' => $totalCogs,
                'description' => "Inventory Reduction - Invoice {$salesInvoice->invoice_number}"
            ];
        }

        return $this->createJournalEntry([
            'entry_date' => $salesInvoice->invoice_date,
            'description' => "Sales Invoice {$salesInvoice->invoice_number}",
            'source_type' => 'sales_invoice',
            'source_id' => $salesInvoice->id,
            'lines' => $lines
        ]);
    }

    /**
     * Get all journal entries with pagination
     *
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getJournalEntries(int $perPage = 15)
    {
        return JournalEntry::with(['journalEntryLines.account', 'accountingPeriod'])
            ->orderBy('entry_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get a specific journal entry by ID
     *
     * @param int $id
     * @return JournalEntry
     * @throws \Exception
     */
    public function getJournalEntry(int $id): JournalEntry
    {
        $entry = JournalEntry::with(['journalEntryLines.account', 'accountingPeriod'])->find($id);

        if (!$entry) {
            throw new \Exception('Journal entry not found');
        }

        return $entry;
    }

    /**
     * Update a journal entry
     *
     * @param int $id
     * @param array $data
     * @return JournalEntry
     * @throws \Exception
     */
    public function updateJournalEntry(int $id, array $data): JournalEntry
    {
        $entry = $this->getJournalEntry($id);

        // Only allow updates for draft entries
        if ($entry->status !== 'draft') {
            throw new \Exception('Only draft journal entries can be updated');
        }

        $entry->update([
            'entry_date' => $data['entry_date'] ?? $entry->entry_date,
            'description' => $data['description'] ?? $entry->description,
            'currency_id' => $data['currency_id'] ?? $entry->currency_id,
            'exchange_rate' => $data['exchange_rate'] ?? $entry->exchange_rate,
            'status' => $data['status'] ?? $entry->status,
        ]);

        return $entry->load(['journalEntryLines.account', 'accountingPeriod']);
    }

    /**
     * Delete a journal entry
     *
     * @param int $id
     * @throws \Exception
     */
    public function deleteJournalEntry(int $id): void
    {
        $entry = $this->getJournalEntry($id);

        // Only allow deletion for draft entries
        if ($entry->status !== 'draft') {
            throw new \Exception('Only draft journal entries can be deleted');
        }

        // Delete associated lines first
        $entry->journalEntryLines()->delete();

        // Delete the entry
        $entry->delete();

        // Clear account balance caches
        $accountIds = $entry->journalEntryLines->pluck('account_id')->unique();
        foreach ($accountIds as $accountId) {
            Cache::forget("account_balance_{$accountId}");
        }
    }

    /**
     * Create journal entry for purchase invoice
     *
     * @param int $purchaseInvoiceId
     * @return JournalEntry
     */
    public function createPurchaseJournalEntry(int $purchaseInvoiceId): JournalEntry
    {
        $purchaseInvoice = \App\Models\PurchaseInvoice::with('purchaseInvoiceItems.product')->findOrFail($purchaseInvoiceId);

        // Get account mappings
        $accountMap = app(\App\Domains\Accounting\Services\AccountMap::class);
        $inventoryAccount = $accountMap->getAccountId('Inventory');
        $accountsPayableAccount = $accountMap->getAccountId('Accounts Payable');
        $purchaseTaxAccount = $accountMap->getAccountId('Purchase Tax');

        $lines = [];

        // 1. Debit: Inventory (increase inventory)
        $lines[] = [
            'account_id' => $inventoryAccount,
            'debit_amount' => $purchaseInvoice->subtotal,
            'credit_amount' => 0,
            'description' => "Purchase Invoice {$purchaseInvoice->invoice_number}"
        ];

        // 2. Credit: Accounts Payable (increase liability)
        $lines[] = [
            'account_id' => $accountsPayableAccount,
            'debit_amount' => 0,
            'credit_amount' => $purchaseInvoice->grand_total,
            'description' => "Purchase Invoice {$purchaseInvoice->invoice_number}"
        ];

        // 3. If there's tax, add tax account
        if ($purchaseInvoice->tax_amount > 0 && $purchaseTaxAccount) {
            $lines[] = [
                'account_id' => $purchaseTaxAccount,
                'debit_amount' => 0,
                'credit_amount' => $purchaseInvoice->tax_amount,
                'description' => "Purchase Tax for Invoice {$purchaseInvoice->invoice_number}"
            ];
        }

        return $this->createJournalEntry([
            'entry_date' => $purchaseInvoice->invoice_date,
            'description' => "Purchase Invoice {$purchaseInvoice->invoice_number}",
            'source_type' => 'purchase_invoice',
            'source_id' => $purchaseInvoice->id,
            'lines' => $lines
        ]);
    }
}