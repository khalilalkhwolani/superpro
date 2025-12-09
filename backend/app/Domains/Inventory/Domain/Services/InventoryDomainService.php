<?php

namespace App\Domains\Inventory\Domain\Services;

use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Domains\Inventory\Repositories\InventoryRepository;
use App\Domains\Inventory\Services\InventoryService;

class InventoryDomainService
{
    public function __construct(
        private InventoryRepository $repository,
        private InventoryService $inventoryService
    ) {}

    public function adjustStockForSalesInvoice(SalesInvoiceData $invoiceData): void
    {
        // Batch load inventory records to prevent N+1
        $productIds = collect($invoiceData->items)->pluck('product_id')->unique();
        $inventories = $this->repository->findByProductIdsAndWarehouse(
            $productIds->toArray(),
            $invoiceData->warehouse_id
        );

        foreach ($invoiceData->items as $item) {
            $inventory = $inventories->first(fn($inv) => $inv->product_id === $item['product_id']);

            // Use existing inventory service for adjustment
            $this->inventoryService->adjustInventory(
                $item['product_id'],
                $invoiceData->warehouse_id,
                -$item['quantity'], // Negative for sales
                'sale',
                $item['unit_price'] ?? 0,
                $invoiceData->id,
                'sales_invoice',
                $invoiceData->user_id
            );
        }
    }

    public function adjustStockForGoodsReceipt(\App\Domains\Purchasing\DTOs\GoodsReceiptData $receiptData): void
    {
        // For goods receipt, we need to get the items from the receipt
        // This assumes the receipt has items loaded or we need to load them
        $receipt = \App\Domains\Purchasing\Models\GoodsReceipt::with('goodsReceiptItems')
            ->findByReceiptNumber($receiptData->receipt_number)
            ->first();

        if (!$receipt) {
            throw new \Exception('Goods receipt not found');
        }

        foreach ($receipt->goodsReceiptItems as $item) {
            // Use existing inventory service for adjustment
            $this->inventoryService->adjustInventory(
                $item->product_id,
                $receiptData->warehouse_id,
                $item->quantity, // Positive for receipts
                'receipt',
                $item->unit_cost ?? 0,
                $receipt->id,
                'goods_receipt',
                $receiptData->user_id
            );
        }
    }

    // Add method to repository for batch loading
    private function findByProductIdsAndWarehouse(array $productIds, int $warehouseId)
    {
        return $this->repository->findByProductIdsAndWarehouse($productIds, $warehouseId);
    }
}