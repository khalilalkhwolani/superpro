<?php

namespace App\Domains\Purchasing\Listeners;

use App\Domains\Purchasing\Events\PurchaseInvoiceCreated;
use App\Domains\Purchasing\Events\PurchaseOrderCreated;
use App\Services\JournalEntryService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CreateAccountingEntriesForPurchasing implements ShouldQueue
{
    use InteractsWithQueue;

    public $queue = 'accounting'; // Assign to accounting queue

    protected $journalEntryService;

    public function __construct(JournalEntryService $journalEntryService)
    {
        $this->journalEntryService = $journalEntryService;
    }

    /**
     * Handle purchase invoice created event.
     */
    public function handlePurchaseInvoiceCreated(PurchaseInvoiceCreated $event): void
    {
        // Note: Accounting entries for purchase invoices are created
        // directly in PurchaseInvoiceService. This listener could be
        // used for additional processing or decoupling.

        \Log::info('Purchase invoice created - accounting integration handled', [
            'purchase_sales_invoice_id' => $event->getAggregateId(),
            'data' => $event->data,
        ]);
    }

    /**
     * Handle purchase order created event.
     */
    public function handlePurchaseOrderCreated(PurchaseOrderCreated $event): void
    {
        // Purchase orders don't typically create accounting entries immediately
        // They create entries when goods are received or invoices are created

        \Log::info('Purchase order created - no immediate accounting entry needed', [
            'purchase_order_id' => $event->getAggregateId(),
            'data' => $event->data,
        ]);
    }

    /**
     * Get the events this listener should subscribe to.
     */
    public function subscribe(): array
    {
        return [
            PurchaseOrderCreated::class => 'handlePurchaseOrderCreated',
            PurchaseInvoiceCreated::class => 'handlePurchaseInvoiceCreated',
        ];
    }
}