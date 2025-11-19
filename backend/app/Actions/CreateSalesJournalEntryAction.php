<?php

namespace App\Actions;

use App\Models\SalesInvoice;
use App\Models\JournalEntry;
use App\Repositories\JournalEntryRepository;
use App\Services\Accounting\AccountMap;
use Illuminate\Support\Facades\DB;

class CreateSalesJournalEntryAction
{
    protected $journalEntryRepository;
    protected $accountMap;

    public function __construct(
        JournalEntryRepository $journalEntryRepository,
        AccountMap $accountMap
    ) {
        $this->journalEntryRepository = $journalEntryRepository;
        $this->accountMap = $accountMap;
    }

    public function execute(SalesInvoice $invoice, array $items): JournalEntry
    {
        $totalCogs = $this->calculateTotalCogs($items);

        $accountIds = $this->accountMap->getMultipleAccountIds([
            'Accounts Receivable',
            'Cash on Hand',
            'Sales Revenue',
            'Cost of Goods Sold',
            'Inventory',
            'VAT Payable',
            'Sales Discounts',
        ]);

        $journalLines = $this->buildJournalLines($invoice, $accountIds, $totalCogs);

        return $this->journalEntryRepository->create([
            'entry_number' => 'SALE-' . $invoice->id,
            'entry_date' => $invoice->invoice_date,
            'description' => "Sales Invoice {$invoice->invoice_number} - {$invoice->customer->name}",
            'source_type' => 'sales_invoice',
            'source_id' => $invoice->id,
            'total_debit' => $invoice->grand_total,
            'total_credit' => $invoice->grand_total,
            'status' => 'posted',
            'lines' => $journalLines,
        ]);
    }

    private function calculateTotalCogs(array $items): float
    {
        $totalCogs = 0;
        foreach ($items as $item) {
            $totalCogs += ($item['quantity'] * $item['cost_price']);
        }
        return $totalCogs;
    }

    private function buildJournalLines(SalesInvoice $invoice, array $accountIds, float $totalCogs): array
    {
        $lines = [];

        // Standardized debit account selection
        if ($invoice->paid_amount >= $invoice->grand_total) {
            // Cash sale: debit cash account
            $debitAccountId = $accountIds['Cash on Hand'];
            $debitDescription = "Cash sale - Invoice {$invoice->invoice_number}";
        } else {
            // Credit sale: debit customer's specific A/R account or fallback to system A/R
            $debitAccountId = $invoice->customer->chart_of_account_id ?? $accountIds['Accounts Receivable'];
            $debitDescription = "Credit sale - Invoice {$invoice->invoice_number}";
        }

        // Debit: Cash or A/R Account
        $lines[] = [
            'account_id' => $debitAccountId,
            'debit_amount' => $invoice->grand_total,
            'credit_amount' => 0,
            'branch_id' => $invoice->branch_id,
            'description' => $debitDescription,
        ];

        // Credit: Sales Revenue
        $lines[] = [
            'account_id' => $accountIds['Sales Revenue'],
            'debit_amount' => 0,
            'credit_amount' => $invoice->subtotal,
            'branch_id' => $invoice->branch_id,
            'description' => "Sales revenue - Invoice {$invoice->invoice_number}",
        ];

        // Credit: VAT Payable (if applicable)
        if ($invoice->tax_amount > 0) {
            $lines[] = [
                'account_id' => $accountIds['VAT Payable'],
                'debit_amount' => 0,
                'credit_amount' => $invoice->tax_amount,
                'branch_id' => $invoice->branch_id,
                'description' => "VAT collected - Invoice {$invoice->invoice_number}",
            ];
        }

        // Debit: Sales Discounts (if applicable)
        if ($invoice->discount_amount > 0) {
            $lines[] = [
                'account_id' => $accountIds['Sales Discounts'],
                'debit_amount' => $invoice->discount_amount,
                'credit_amount' => 0,
                'branch_id' => $invoice->branch_id,
                'description' => "Sales discount - Invoice {$invoice->invoice_number}",
            ];
        }

        // COGS and Inventory entries
        if ($totalCogs > 0) {
            $lines[] = [
                'account_id' => $accountIds['Cost of Goods Sold'],
                'debit_amount' => $totalCogs,
                'credit_amount' => 0,
                'branch_id' => $invoice->branch_id,
                'description' => "Cost of goods sold - Invoice {$invoice->invoice_number}",
            ];

            $lines[] = [
                'account_id' => $accountIds['Inventory'],
                'debit_amount' => 0,
                'credit_amount' => $totalCogs,
                'branch_id' => $invoice->branch_id,
                'description' => "Inventory reduction - Invoice {$invoice->invoice_number}",
            ];
        }

        return $lines;
    }
}