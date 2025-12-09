<?php

namespace App\Domains\Accounting\Listeners;

use App\Domains\Sales\Events\SalesInvoiceCreated;
use App\Domains\Accounting\Services\JournalEntryService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CreateJournalEntryOnSalesInvoiceCreation implements ShouldQueue
{
    use InteractsWithQueue;

    public $queue = 'accounting'; // Assign to accounting queue

    private JournalEntryService $journalEntryService;

    public function __construct(JournalEntryService $journalEntryService)
    {
        $this->journalEntryService = $journalEntryService;
    }

    public function handle(SalesInvoiceCreated $event): void
    {
        $salesInvoice = $event->invoiceData;

        // Skip if already processed by another listener
        if ($salesInvoice->journal_entry_id) {
            return;
        }

        // Create journal entry for the sales invoice
        $this->journalEntryService->createSalesJournalEntry($event->getAggregateId());
    }
}