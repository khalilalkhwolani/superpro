<?php

namespace App\Domains\Purchasing\Domain\Services;

use App\Domains\Purchasing\DTOs\GoodsReceiptData;
use App\Domains\Purchasing\Repositories\GoodsReceiptRepository;

class GoodsReceiptDomainService
{
    public function __construct(
        private GoodsReceiptRepository $repository
    ) {}

    public function createReceipt(array $data): GoodsReceiptData
    {
        // Create DTO from input data
        $receiptData = new GoodsReceiptData($data);

        // Business logic for receipt creation
        $receipt = $this->repository->create($receiptData);

        // Create receipt items
        if (isset($data['items']) && is_array($data['items'])) {
            foreach ($data['items'] as $itemData) {
                $mappedItemData = [
                    'receipt_id' => $receipt->id,
                    'product_id' => $itemData['product_id'],
                    'quantity' => $itemData['received_quantity'],
                    'unit_cost' => $itemData['unit_price'],
                    'batch_number' => $itemData['batch_number'] ?? null,
                    'expiry_date' => $itemData['expiry_date'] ?? null,
                    'notes' => $itemData['condition'] ?? null,
                ];
                \App\Domains\Purchasing\Models\GoodsReceiptItem::create($mappedItemData);

                // Update purchase order item received quantity
                if (isset($data['purchase_order_id'])) {
                    $poItem = \App\Domains\Purchasing\Models\PurchaseOrderItem::where('order_id', $data['purchase_order_id'])
                        ->where('product_id', $itemData['product_id'])
                        ->first();
                    if ($poItem) {
                        $poItem->increment('received_quantity', $itemData['received_quantity']);
                    }
                }
            }
        }

        // Update purchase order status if needed
        if (isset($data['purchase_order_id'])) {
            $this->updatePurchaseOrderStatus($data['purchase_order_id']);
        }

        // Validate business rules
        $this->validateBusinessRules($receipt->load('goodsReceiptItems'));

        return GoodsReceiptData::fromModel($receipt);
    }

    private function validateBusinessRules($receipt): void
    {
        if ($receipt->goodsReceiptItems->isEmpty()) {
            throw new \InvalidArgumentException('Goods receipt must have at least one item');
        }

        // Additional business rule validations
        foreach ($receipt->goodsReceiptItems as $item) {
            if ($item->quantity <= 0) {
                throw new \InvalidArgumentException('Received quantity must be positive');
            }
        }
    }

    private function updatePurchaseOrderStatus(int $purchaseOrderId): void
    {
        $purchaseOrder = \App\Domains\Purchasing\Models\PurchaseOrder::with('purchaseOrderItems')->find($purchaseOrderId);
        if (!$purchaseOrder) {
            return;
        }

        $totalOrdered = $purchaseOrder->purchaseOrderItems->sum('quantity');
        $totalReceived = $purchaseOrder->purchaseOrderItems->sum('received_quantity');

        if ($totalReceived >= $totalOrdered) {
            $purchaseOrder->update(['status' => 'fully_received']);
        } elseif ($totalReceived > 0) {
            $purchaseOrder->update(['status' => 'partially_received']);
        }
    }
}