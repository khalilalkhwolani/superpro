<?php

namespace App\Domains\Purchasing\Application;

use App\Domains\Purchasing\DTOs\GoodsReceiptData;
use App\Domains\Purchasing\Domain\Services\GoodsReceiptDomainService;
use App\Domains\Purchasing\Events\GoodsReceiptCreated;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GoodsReceiptApplicationService
{
    public function __construct(
        private GoodsReceiptDomainService $domainService
    ) {}

    public function createGoodsReceipt(array $data): GoodsReceiptData
    {
        return DB::transaction(function () use ($data) {
            $receiptData = $this->domainService->createReceipt($data);

            // Process inventory synchronously for integration testing
            $this->processInventory($receiptData);

            event(new GoodsReceiptCreated($receiptData));

            return $receiptData;
        });
    }

    private function processInventory(GoodsReceiptData $receiptData): void
    {
        // Import the inventory application service
        $inventoryAppService = app(\App\Domains\Inventory\Application\InventoryApplicationService::class);
        $inventoryAppService->processGoodsReceipt($receiptData);
    }
}