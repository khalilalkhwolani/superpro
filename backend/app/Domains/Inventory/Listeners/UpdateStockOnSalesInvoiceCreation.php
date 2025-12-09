<?php

namespace App\Domains\Inventory\Listeners;

use App\Domains\Sales\Events\SalesInvoiceCreated;
use App\Domains\Inventory\Services\InventoryService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class UpdateStockOnSalesInvoiceCreation implements ShouldQueue
{
    use InteractsWithQueue;

    public $queue = 'inventory'; // Assign to inventory queue

    private InventoryService $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    public function handle(SalesInvoiceCreated $event): void
    {
        // Reduce stock for each item in the invoice
        foreach ($event->data->items as $item) {
            $this->inventoryService->adjustInventory(
                $item['product_id'],
                $event->data->warehouse_id ?? 1, // Default warehouse if not specified
                -$item['quantity'], // Negative for sale
                'sale',
                $item['cost_price'] ?? 0,
                $event->getAggregateId(),
                'sales_invoice',
                $event->data->user_id
            );
        }
    }
}