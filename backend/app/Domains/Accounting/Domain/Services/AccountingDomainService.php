<?php

namespace App\Domains\Accounting\Domain\Services;

use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Domains\Accounting\DTOs\JournalEntryData;
use App\Domains\Accounting\Repositories\AccountingRepository;
use App\Domains\Accounting\Repositories\ChartOfAccountRepository;
use Illuminate\Support\Facades\Cache;

class AccountingDomainService
{
    public function __construct(
        private AccountingRepository $accountingRepository,
        private ChartOfAccountRepository $accountRepository
    ) {}

    public function createJournalEntryForSales(SalesInvoiceData $invoiceData): int
    {
        // Get account mappings (cached to prevent N+1)
        $accounts = $this->getAccountMappings();

        $lines = [
            [
                'account_id' => $accounts['accounts_receivable'],
                'debit_amount' => $invoiceData->grand_total,
                'description' => "Accounts receivable from sales",
            ],
            [
                'account_id' => $accounts['sales_revenue'],
                'credit_amount' => $invoiceData->subtotal,
                'description' => 'Sales revenue',
            ],
        ];

        // Add tax entry if applicable
        if ($invoiceData->tax_amount > 0) {
            $lines[] = [
                'account_id' => $accounts['sales_tax_payable'],
                'credit_amount' => $invoiceData->tax_amount,
                'description' => 'Sales tax payable',
            ];
        }

        // Add discount entry if applicable
        if ($invoiceData->discount_amount > 0) {
            $lines[] = [
                'account_id' => $accounts['sales_discount'],
                'debit_amount' => $invoiceData->discount_amount,
                'description' => 'Sales discount allowed',
            ];
        }

        $journalEntryData = new JournalEntryData([
            'entry_date' => $invoiceData->invoice_date,
            'description' => "Sales invoice {$invoiceData->invoice_number}",
            'source_type' => 'sales_invoice',
            'source_id' => $invoiceData->id,
            'created_by' => $invoiceData->user_id,
            'lines' => $lines,
        ]);

        $journalEntry = $this->accountingRepository->createJournalEntry($journalEntryData);

        return $journalEntry->id;
    }

    private function getAccountMappings(): array
    {
        // Cached account mappings to prevent repeated queries
        return Cache::remember('accounting_mappings', 3600, function () {
            return [
                'accounts_receivable' => $this->accountRepository->findByCode('1100')->id ?? 3,
                'sales_revenue' => $this->accountRepository->findByCode('4000')->id ?? 4,
                'sales_tax_payable' => $this->accountRepository->findByCode('2500')->id ?? 5,
                'sales_discount' => $this->accountRepository->findByCode('4050')->id ?? 6,
            ];
        });
    }
}