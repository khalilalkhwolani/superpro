<?php

namespace App\Domains\Sales\Listeners;

use App\Domains\Sales\Events\SalesInvoiceCreated;
use App\Domains\Inventory\Services\InventoryService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class UpdateInventoryOnSalesInvoiceCreation implements ShouldQueue
{
    use InteractsWithQueue;

    public $queue = 'inventory'; // Assign to inventory queue

    public $tries = 3; // Retry up to 3 times
    public $backoff = [10, 30, 60]; // Exponential backoff: 10s, 30s, 60s
    public $maxExceptions = 3; // Allow up to 3 exceptions before failing

    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    /**
     * Handle the event.
     */
    public function handle(SalesInvoiceCreated $event): void
    {
        $salesInvoice = $event->salesInvoice;

        try {
            foreach ($salesInvoice->salesInvoiceItems as $item) {
                // Reduce inventory for each sold item
                $this->inventoryService->adjustInventory(
                    $item->product_id,
                    $salesInvoice->branch_id, // Assuming branch_id represents warehouse
                    -$item->quantity, // Negative quantity for sales
                    'sale',
                    $item->unit_price,
                    $salesInvoice->id,
                    'sales_invoice',
                    auth()->id() ?? 1
                );
            }

            \Log::info('Inventory updated for sales invoice', [
                'sales_invoice_id' => $salesInvoice->id,
                'invoice_number' => $salesInvoice->invoice_number,
                'items_count' => $salesInvoice->salesInvoiceItems->count(),
            ]);

        } catch (\Exception $e) {
            // Log the error but don't fail the job
            \Log::error('Failed to update inventory for sales invoice: ' . $e->getMessage(), [
                'sales_invoice_id' => $salesInvoice->id,
                'invoice_number' => $salesInvoice->invoice_number,
            ]);

            // Re-throw the exception to mark the job as failed
            throw $e;
        }
    }
}