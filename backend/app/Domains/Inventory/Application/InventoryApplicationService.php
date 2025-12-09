<?php

namespace App\Domains\Inventory\Application;

use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Domains\Purchasing\DTOs\GoodsReceiptData;
use App\Domains\Inventory\Domain\Services\InventoryDomainService;
use Illuminate\Support\Facades\DB;

class InventoryApplicationService
{
    public function __construct(
        private InventoryDomainService $domainService
    ) {}

    public function processSalesInvoice(SalesInvoiceData $invoiceData): void
    {
        DB::transaction(function () use ($invoiceData) {
            // Batch process all items to prevent N+1 queries
            $this->domainService->adjustStockForSalesInvoice($invoiceData);
        });
    }

    public function processGoodsReceipt(GoodsReceiptData $receiptData): void
    {
        DB::transaction(function () use ($receiptData) {
            // Batch process all items to prevent N+1 queries
            $this->domainService->adjustStockForGoodsReceipt($receiptData);
        });
    }
}