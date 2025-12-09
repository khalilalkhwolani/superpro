<?php

namespace App\Domains\Sales\Listeners;

use App\Domains\Sales\Events\SalesInvoiceCreated;
use App\Domains\Accounting\Services\JournalEntryService;
use App\Shared\Services\AccountMap;
use App\Domains\Sales\Models\SalesInvoice;
use Illuminate\Support\Facades\Log;

class CreateJournalEntryOnSalesInvoiceCreation
{

    protected $journalEntryService;
    protected $accountMap;

    public function __construct(JournalEntryService $journalEntryService, AccountMap $accountMap)
    {
        $this->journalEntryService = $journalEntryService;
        $this->accountMap = $accountMap;
    }

    /**
     * Handle the event.
     */
    public function handle(SalesInvoiceCreated $event): void
    {
        $salesInvoice = $event->invoiceData;

        // Skip if already processed
        if ($salesInvoice->journal_entry_id) {
            return;
        }

        try {
            $journalEntryData = [
                'entry_date' => $salesInvoice->invoice_date,
                'description' => "Sales Invoice {$salesInvoice->invoice_number}",
                'source_type' => 'sales_invoice',
                'source_id' => $salesInvoice->id,
                'lines' => [
                    [
                        'account_id' => $this->accountMap->getAccountId('Sales Revenue'),
                        'debit_amount' => $salesInvoice->grand_total,
                        'description' => 'Sales revenue',
                    ],
                    [
                        'account_id' => $this->accountMap->getAccountId('Cost of Goods Sold'),
                        'credit_amount' => $salesInvoice->grand_total,
                        'description' => 'Cost of goods sold',
                    ],
                ],
            ];


            $journalEntry = $this->journalEntryService->createJournalEntry($journalEntryData);

            // Link the journal entry to the sales invoice
            $invoiceModel = SalesInvoice::find($salesInvoice->id);
            $invoiceModel->update(['journal_entry_id' => $journalEntry->id]);

        } catch (\Exception $e) {
            // Log the error but don't fail the job
            Log::error('Failed to create journal entry for sales invoice: ' . $e->getMessage(), [
                'sales_invoice_id' => $salesInvoice->id,
                'invoice_number' => $salesInvoice->invoice_number,
            ]);
        }
    }

}