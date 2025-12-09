<?php

namespace App\Domains\Purchasing\Listeners;

use App\Domains\Purchasing\Events\GoodsReceiptCreated;
use App\Domains\Inventory\Application\InventoryApplicationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class GoodsReceiptCreatedListener implements ShouldQueue
{
    use InteractsWithQueue;

    public $queue = 'inventory'; // Assign to inventory queue

    public $tries = 3; // Retry up to 3 times
    public $backoff = [10, 30, 60]; // Exponential backoff: 10s, 30s, 60s
    public $maxExceptions = 3; // Allow up to 3 exceptions before failing

    public function __construct(
        private InventoryApplicationService $inventoryAppService
    ) {}

    public function handle(GoodsReceiptCreated $event): void
    {
        $this->inventoryAppService->processGoodsReceipt($event->receiptData);
    }
}