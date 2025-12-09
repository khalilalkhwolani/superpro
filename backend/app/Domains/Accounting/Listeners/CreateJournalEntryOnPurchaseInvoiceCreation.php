<?php

namespace App\Domains\Accounting\Listeners;

use App\Domains\Purchasing\Events\PurchaseInvoiceCreated;
use App\Domains\Accounting\Commands\CreateJournalEntryCommand;
use App\Shared\Contracts\ICommandBus;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CreateJournalEntryOnPurchaseInvoiceCreation implements ShouldQueue
{
    use InteractsWithQueue;

    public $queue = 'accounting'; // Assign to accounting queue

    public $tries = 5; // More retries for critical accounting operations
    public $backoff = [5, 15, 45, 135, 300]; // Exponential backoff
    public $maxExceptions = 5;

    private JournalEntryService $journalEntryService;

    public function __construct(JournalEntryService $journalEntryService)
    {
        $this->journalEntryService = $journalEntryService;
    }

    public function handle(PurchaseInvoiceCreated $event): void
    {
        try {
            // Create journal entry for the purchase invoice using the service
            $journalEntry = $this->journalEntryService->createPurchaseJournalEntry($event->getAggregateId());

            // Update the purchase invoice with journal entry ID
            \App\Models\PurchaseInvoice::where('id', $event->getAggregateId())
                ->update(['journal_entry_id' => $journalEntry->id]);

        } catch (\Exception $e) {
            // Log the error but don't stop the purchase invoice creation
            \Log::error('Failed to create journal entry for purchase invoice: ' . $e->getMessage(), [
                'purchase_sales_invoice_id' => $event->getAggregateId()
            ]);
        }
    }
}