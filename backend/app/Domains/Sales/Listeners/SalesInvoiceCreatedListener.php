<?php

namespace App\Domains\Sales\Listeners;

use App\Domains\Sales\Events\SalesInvoiceCreated;
use App\Domains\Inventory\Application\InventoryApplicationService;

class SalesInvoiceCreatedListener
{

    public function __construct(
        private InventoryApplicationService $inventoryAppService
    ) {}

    public function handle(SalesInvoiceCreated $event): void
    {
        $this->inventoryAppService->processSalesInvoice($event->invoiceData);
    }
}