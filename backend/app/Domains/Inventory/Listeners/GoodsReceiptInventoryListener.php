<?php

namespace App\Domains\Inventory\Listeners;

use App\Domains\Purchasing\Events\GoodsReceiptCreated;
use App\Domains\Inventory\Application\InventoryApplicationService;
use Illuminate\Contracts\Queue\ShouldQueue;

class GoodsReceiptInventoryListener implements ShouldQueue
{
    public $queue = 'inventory';

    public function __construct(
        private InventoryApplicationService $inventoryAppService
    ) {}

    public function handle(GoodsReceiptCreated $event): void
    {
        $this->inventoryAppService->processGoodsReceipt($event->receiptData);
    }
}