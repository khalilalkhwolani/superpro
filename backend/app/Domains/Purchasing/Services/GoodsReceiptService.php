<?php

namespace App\Domains\Purchasing\Services;

use App\Domains\Purchasing\Models\GoodsReceipt;
use App\Domains\Purchasing\Models\GoodsReceiptItem;
use App\Domains\Purchasing\Models\PurchaseOrder;
use App\Domains\Purchasing\Models\PurchaseOrderItem;
use App\Domains\Inventory\Models\Inventory;
use App\Domains\Inventory\Models\InventoryMovement;
use App\Domains\Inventory\Models\Product;
use App\Domains\Inventory\Services\InventoryService;
use App\Services\JournalEntryService;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Facades\Activity;

class GoodsReceiptService
{
    protected $inventoryService;
    protected $journalEntryService;

    public function __construct(InventoryService $inventoryService, JournalEntryService $journalEntryService)
    {
        $this->inventoryService = $inventoryService;
        $this->journalEntryService = $journalEntryService;
    }

    public function processGoodsReceipt(array $data, int $userId): GoodsReceipt
    {
        return DB::transaction(function () use ($data, $userId) {
            // Find the purchase order
            $purchaseOrder = PurchaseOrder::findOrFail($data['purchase_order_id']);

            // Ensure PO is not cancelled or fully received
            if (in_array($purchaseOrder->status, ['cancelled', 'fully_received'])) {
                abort(422, 'Cannot receive goods for this purchase order.');
            }

            // Calculate total cost and validate items
            $totalCost = 0;
            $validatedItems = [];

            foreach ($data['items'] as $item) {
                // Find the corresponding PO item
                $poItem = PurchaseOrderItem::where('order_id', $purchaseOrder->id)
                    ->where('product_id', $item['product_id'])
                    ->firstOrFail();

                // Check if we can receive this quantity
                $remainingQuantity = $poItem->quantity - $poItem->received_quantity;
                if ($item['received_quantity'] > $remainingQuantity) {
                    abort(422, "Cannot receive more than ordered quantity for product ID {$item['product_id']}. Ordered: {$poItem->quantity}, Already received: {$poItem->received_quantity}, Remaining: {$remainingQuantity}");
                }

                $itemCost = $item['received_quantity'] * $poItem->unit_price;
                $totalCost += $itemCost;

                $validatedItems[] = [
                    'product_id' => $item['product_id'],
                    'received_quantity' => $item['received_quantity'],
                    'unit_price' => $poItem->unit_price,
                    'total_cost' => $itemCost,
                    'po_item' => $poItem,
                ];
            }

            // Create Goods Receipt record
            $receiptNumber = 'GR-' . date('Y') . '-' . str_pad(GoodsReceipt::count() + 1, 4, '0', STR_PAD_LEFT);

            $goodsReceipt = GoodsReceipt::create([
                'receipt_number' => $receiptNumber,
                'purchase_order_id' => $purchaseOrder->id,
                'branch_id' => $purchaseOrder->branch_id,
                'warehouse_id' => $data['warehouse_id'],
                'supplier_id' => $purchaseOrder->supplier_id,
                'user_id' => $userId,
                'receipt_date' => now(),
                'status' => 'completed',
                'notes' => $data['notes'] ?? null,
            ]);

            // Create Goods Receipt Items and update inventory
            foreach ($validatedItems as $item) {
                // Create goods receipt item
                GoodsReceiptItem::create([
                    'receipt_id' => $goodsReceipt->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['received_quantity'],
                    'unit_cost' => $item['unit_price'],
                ]);

                // Update inventory (stock-in)
                $this->inventoryService->adjustInventory(
                    $item['product_id'],
                    $data['warehouse_id'],
                    $item['received_quantity'],
                    'receipt',
                    $item['unit_price'],
                    $goodsReceipt->id,
                    'goods_receipt',
                    $userId
                );

                // Update PO item received quantity
                $item['po_item']->increment('received_quantity', $item['received_quantity']);
            }

            // Create Journal Entry for accounting integration
            try {
                $supplierName = $purchaseOrder->supplier ? $purchaseOrder->supplier->name : 'Unknown';
                $journalEntryData = [
                    'entry_date' => $goodsReceipt->receipt_date,
                    'description' => "Goods receipt from supplier {$supplierName} - PO {$purchaseOrder->order_number}",
                    'lines' => [
                        [
                            'account_id' => $this->getInventoryAccountId(),
                            'debit_amount' => $totalCost,
                            'description' => 'Increase in inventory value',
                        ],
                        [
                            'account_id' => $this->getAccountsPayableAccountId(),
                            'credit_amount' => $totalCost,
                            'description' => 'Liability to supplier',
                        ],
                    ],
                ];

                $journalEntry = $this->journalEntryService->createJournalEntry($journalEntryData);

                // Link the journal entry to the goods receipt
                $goodsReceipt->update(['journal_entry_id' => $journalEntry->id]);

            } catch (\Exception $e) {
                // If journal entry creation fails, we should rollback the entire transaction
                throw new \Exception('Failed to create accounting entry: ' . $e->getMessage());
            }

            // Update PO status
            $this->updatePurchaseOrderStatus($purchaseOrder);

            // Log activity
            Activity::performedOn($goodsReceipt)
                ->causedBy(\App\Models\User::find($userId))
                ->log("Goods receipt {$receiptNumber} processed for PO {$purchaseOrder->order_number}");

            return $goodsReceipt->load(['goodsReceiptItems.product', 'journalEntry']);
        });
    }

    private function getInventoryAccountId(): int
    {
        // In a real application, this would be configurable
        // For now, assume inventory account ID is 1 (Asset account)
        return 1;
    }

    private function getAccountsPayableAccountId(): int
    {
        // In a real application, this would be configurable
        // For now, assume accounts payable account ID is 2 (Liability account)
        return 2;
    }

    private function updatePurchaseOrderStatus(PurchaseOrder $purchaseOrder): void
    {
        $totalOrdered = $purchaseOrder->purchaseOrderItems->sum('quantity');
        $totalReceived = $purchaseOrder->purchaseOrderItems->sum('received_quantity');

        if ($totalReceived >= $totalOrdered) {
            $purchaseOrder->update(['status' => 'fully_received']);
        } elseif ($totalReceived > 0) {
            $purchaseOrder->update(['status' => 'partially_received']);
        }
    }
}