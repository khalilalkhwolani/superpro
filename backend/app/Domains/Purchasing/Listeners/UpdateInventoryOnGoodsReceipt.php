<?php

namespace App\Domains\Purchasing\Listeners;

use App\Domains\Purchasing\Events\PurchaseInvoiceCreated;
use App\Domains\Purchasing\Events\PurchaseOrderCreated;
use App\Domains\Inventory\Services\InventoryService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class UpdateInventoryOnGoodsReceipt implements ShouldQueue
{
    use InteractsWithQueue;

    public $queue = 'inventory'; // Assign to inventory queue

    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    /**
     * Handle the event - this would be triggered when goods are received
     * Note: This is a conceptual listener. In the current implementation,
     * inventory updates are handled directly in GoodsReceiptService.
     * This listener could be used for additional processing or decoupling.
     */
    public function handle($event): void
    {
        // This listener is conceptual since inventory updates are
        // currently handled directly in GoodsReceiptService.
        // It could be used for additional side effects or decoupling.

        // Log the event for auditing
        \Log::info('Goods receipt processed', [
            'event_type' => get_class($event),
            'event_data' => $event->getEventName(),
            'aggregate_id' => $event->getAggregateId(),
            'occurred_on' => $event->getOccurredOn()->format('Y-m-d H:i:s'),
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

    /**
     * Handle purchase order created event.
     */
    public function handlePurchaseOrderCreated(PurchaseOrderCreated $event): void
    {
        // Log PO creation for inventory planning
        \Log::info('Purchase order created for inventory planning', [
            'purchase_order_id' => $event->getAggregateId(),
            'data' => $event->data,
        ]);
    }

    /**
     * Handle purchase invoice created event.
     */
    public function handlePurchaseInvoiceCreated(PurchaseInvoiceCreated $event): void
    {
        // Log invoice creation for financial tracking
        \Log::info('Purchase invoice created for financial tracking', [
            'purchase_sales_invoice_id' => $event->getAggregateId(),
            'data' => $event->data,
        ]);
    }
}