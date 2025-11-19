<?php

namespace App\Services;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\SalesInvoice;
use App\Models\SalesInvoiceItem;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\InventoryAdjustment;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\User;
use App\Services\PurchaseOrderService;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Facades\Activity;

class InventoryService
{
    protected $purchaseOrderService;

    public function __construct(PurchaseOrderService $purchaseOrderService)
    {
        $this->purchaseOrderService = $purchaseOrderService;
    }

    public function adjustInventory(int $productId, int $warehouseId, float $quantity, string $movementType, float $costPrice, int $referenceId, string $referenceType, int $userId, ?string $notes = null): void
    {
        // Update inventory quantity
        $inventory = Inventory::updateOrCreate(
            [
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
            ],
            ['last_updated' => now()]
        );

        if ($quantity > 0) {
            $inventory->increment('quantity', $quantity);
        } else {
            $inventory->decrement('quantity', abs($quantity));
        }

        // Log inventory movement
        InventoryMovement::create([
            'product_id' => $productId,
            'warehouse_id' => $warehouseId,
            'movement_type' => $movementType,
            'quantity' => $quantity,
            'cost_price' => $costPrice,
            'reference_id' => $referenceId,
            'reference_type' => $referenceType,
            'notes' => $notes,
            'created_by' => $userId,
        ]);
    }

    public function receivePurchaseOrderItems(PurchaseOrder $purchaseOrder, array $items, int $warehouseId, int $userId): void
    {
        DB::transaction(function () use ($purchaseOrder, $items, $warehouseId, $userId) {
            foreach ($items as $item) {
                // Find the corresponding PO item
                $poItem = PurchaseOrderItem::where('order_id', $purchaseOrder->id)
                    ->where('product_id', $item['product_id'])
                    ->firstOrFail();

                // Adjust inventory (stock-in)
                $this->adjustInventory(
                    $item['product_id'],
                    $warehouseId,
                    $item['received_quantity'],
                    'receipt',
                    $poItem->unit_price,
                    $purchaseOrder->id,
                    'purchase_order',
                    $userId
                );

                // Update PO item received quantity
                $poItem->increment('received_quantity', $item['received_quantity']);

                // Log activity
                Activity::performedOn($purchaseOrder)
                    ->causedBy(User::find($userId))
                    ->log("Received {$item['received_quantity']} units of product ID {$item['product_id']}");
            }

            // Update PO status
            $this->updatePurchaseOrderStatus($purchaseOrder);
        });
    }

    public function returnPurchaseItems(PurchaseOrder $purchaseOrder, array $items, int $warehouseId, int $userId, string $reason): void
    {
        DB::transaction(function () use ($purchaseOrder, $items, $warehouseId, $userId, $reason) {
            foreach ($items as $item) {
                // Find the original purchase order item to check received quantity
                $poItem = PurchaseOrderItem::where('order_id', $purchaseOrder->id)
                    ->where('product_id', $item['product_id'])
                    ->firstOrFail();

                // Check if return quantity is valid (cannot return more than received)
                if ($poItem->received_quantity < $item['return_quantity']) {
                    abort(422, 'Cannot return more than received quantity for product ID ' . $item['product_id'] . '. Received: ' . $poItem->received_quantity . ', Requested return: ' . $item['return_quantity']);
                }

                // Check current inventory availability (safety check)
                $inventory = Inventory::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $warehouseId)
                    ->first();

                if (!$inventory || $inventory->quantity < $item['return_quantity']) {
                    abort(422, 'Insufficient current stock for product ID ' . $item['product_id'] . '. Available: ' . ($inventory ? $inventory->quantity : 0) . ', Requested return: ' . $item['return_quantity']);
                }

                // Adjust inventory (stock-out)
                $this->adjustInventory(
                    $item['product_id'],
                    $warehouseId,
                    -$item['return_quantity'], // Negative for return
                    'return',
                    $poItem->unit_price,
                    $purchaseOrder->id,
                    'purchase_order',
                    $userId,
                    $reason
                );

                // Update the purchase order item's received quantity
                $poItem->decrement('received_quantity', $item['return_quantity']);
            }

            
            // Update purchase order status after returns
            $this->purchaseOrderService->updateOrderStatus($purchaseOrder);
        });
    }

    public function dispatchSalesInvoiceItems(SalesInvoice $salesInvoice, array $items, int $warehouseId, int $userId): void
    {
        DB::transaction(function () use ($salesInvoice, $items, $warehouseId, $userId) {
            foreach ($items as $item) {
                // Find the sales invoice item to get cost price
                $salesItem = SalesInvoiceItem::where('invoice_id', $salesInvoice->id)
                    ->where('product_id', $item['product_id'])
                    ->firstOrFail();

                // Check stock availability
                $inventory = Inventory::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $warehouseId)
                    ->first();

                if (!$inventory || $inventory->available_quantity < $item['quantity']) {
                    abort(422, 'Insufficient stock for product ID ' . $item['product_id']);
                }

                // Adjust inventory (stock-out)
                $this->adjustInventory(
                    $item['product_id'],
                    $warehouseId,
                    -$item['quantity'], // Negative for sale
                    'sale',
                    $salesItem->cost_price,
                    $salesInvoice->id,
                    'sales_invoice',
                    $userId
                );
            }
        });
    }

    public function receiveSalesReturnItems(SalesInvoice $salesInvoice, array $items, int $warehouseId, int $userId, string $reason): void
    {
        DB::transaction(function () use ($salesInvoice, $items, $warehouseId, $userId, $reason) {
            foreach ($items as $item) {
                // Find the original sales invoice item to get cost price
                $salesItem = SalesInvoiceItem::where('invoice_id', $salesInvoice->id)
                    ->where('product_id', $item['product_id'])
                    ->firstOrFail();

                // Adjust inventory (stock-in)
                $this->adjustInventory(
                    $item['product_id'],
                    $warehouseId,
                    $item['return_quantity'], // Positive for return
                    'sales_return',
                    $salesItem->cost_price,
                    $salesInvoice->id,
                    'sales_invoice',
                    $userId,
                    $reason
                );
            }
        });
    }

    /**
     * Check if sufficient stock is available for the requested items
     *
     * @param array $items Array of items with product_id and quantity
     * @param int $warehouseId
     * @return bool
     */
    public function hasSufficientStock(array $items, int $warehouseId): bool
    {
        foreach ($items as $item) {
            $productId = $item['product_id'];
            $requestedQuantity = $item['quantity'];

            // Get current inventory for this product in the warehouse
            $inventory = Inventory::where('product_id', $productId)
                ->where('warehouse_id', $warehouseId)
                ->first();

            // If no inventory record exists, treat as zero stock
            $availableQuantity = $inventory ? $inventory->available_quantity : 0;

            // Check if we have enough stock
            if ($availableQuantity < $requestedQuantity) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get list of items with insufficient stock
     *
     * @param array $items Array of items with product_id and quantity
     * @param int $warehouseId
     * @return array Array of insufficient items with product_id, available_quantity, and requested_quantity
     */
    public function getInsufficientStockItems(array $items, int $warehouseId): array
    {
        $insufficientItems = [];

        foreach ($items as $item) {
            $productId = $item['product_id'];
            $requestedQuantity = $item['quantity'];

            // Get current inventory for this product in the warehouse
            $inventory = Inventory::where('product_id', $productId)
                ->where('warehouse_id', $warehouseId)
                ->first();

            // If no inventory record exists, treat as zero stock
            $availableQuantity = $inventory ? $inventory->available_quantity : 0;

            // If insufficient stock, add to the list
            if ($availableQuantity < $requestedQuantity) {
                $insufficientItems[] = [
                    'product_id' => $productId,
                    'available_quantity' => $availableQuantity,
                    'requested_quantity' => $requestedQuantity,
                ];
            }
        }

        return $insufficientItems;
    }

    public function processAdjustment(Product $product, Warehouse $warehouse, float $adjustmentQuantity, string $adjustmentType, InventoryAdjustment $adjustment): void
    {
        // For adjustments, we directly adjust the inventory without checking current stock
        // since adjustments are meant to correct discrepancies
        $this->adjustInventory(
            $product->id,
            $warehouse->id,
            $adjustmentQuantity,
            'adjustment',
            0, // No cost price for adjustments
            $adjustment->id,
            'inventory_adjustment',
            $adjustment->created_by,
            "Adjustment: {$adjustmentType} of {$adjustmentQuantity} units"
        );
    }

    private function updatePurchaseOrderStatus(PurchaseOrder $purchaseOrder): void
    {
        $totalOrdered = $purchaseOrder->purchaseOrderItems->sum('quantity');
        $totalReceived = $purchaseOrder->purchaseOrderItems->sum('received_quantity');

        if ($totalReceived >= $totalOrdered) {
            $purchaseOrder->update(['status' => 'fully_received']);
        } else {
            $purchaseOrder->update(['status' => 'partially_received']);
        }
    }
}