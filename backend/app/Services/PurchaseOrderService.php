<?php

namespace App\Services;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class PurchaseOrderService
{
    public function createOrder(array $data, int $userId): PurchaseOrder
    {
        return DB::transaction(function () use ($data, $userId) {
            // Generate unique order number
            $orderNumber = 'PO-' . date('Y') . '-' . str_pad(PurchaseOrder::count() + 1, 4, '0', STR_PAD_LEFT);

            return PurchaseOrder::create([
                'order_number' => $orderNumber,
                'branch_id' => $data['branch_id'] ?? null,
                'supplier_id' => $data['supplier_id'],
                'warehouse_id' => $data['warehouse_id'],
                'user_id' => $userId,
                'order_date' => $data['order_date'],
                'expected_date' => $data['expected_date'] ?? null,
                'status' => 'draft',
                'subtotal' => 0,
                'tax_amount' => 0,
                'discount_amount' => 0,
                'shipping_amount' => 0,
                'grand_total' => 0,
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }

    public function addItemsToOrder(PurchaseOrder $purchaseOrder, array $items): void
    {
        DB::transaction(function () use ($purchaseOrder, $items) {
            foreach ($items as $item) {
                $product = Product::findOrFail($item['product_id']);

                PurchaseOrderItem::create([
                    'order_id' => $purchaseOrder->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'discount_percent' => $item['discount_percent'] ?? 0,
                    'discount_amount' => $item['discount_amount'] ?? 0,
                    'tax_percent' => $item['tax_percent'] ?? 0,
                    'tax_amount' => $item['tax_amount'] ?? 0,
                    'total' => $item['total'],
                    'received_quantity' => 0,
                ]);
            }

            $this->updateOrderTotals($purchaseOrder);
        });
    }

    public function updateOrderStatus(PurchaseOrder $purchaseOrder): void
    {
        $totalOrdered = $purchaseOrder->purchaseOrderItems->sum('quantity');
        $totalReceived = $purchaseOrder->purchaseOrderItems->sum('received_quantity');

        if ($totalReceived >= $totalOrdered) {
            $purchaseOrder->update(['status' => 'fully_received']);
        } elseif ($totalReceived > 0) {
            $purchaseOrder->update(['status' => 'partially_received']);
        } else {
            $purchaseOrder->update(['status' => 'sent']);
        }
    }

    private function updateOrderTotals(PurchaseOrder $purchaseOrder): void
    {
        $subtotal = $purchaseOrder->purchaseOrderItems->sum('total');
        $taxAmount = $purchaseOrder->purchaseOrderItems->sum('tax_amount');
        $discountAmount = $purchaseOrder->purchaseOrderItems->sum('discount_amount');
        $grandTotal = $subtotal + $taxAmount - $discountAmount;

        $purchaseOrder->update([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'discount_amount' => $discountAmount,
            'grand_total' => $grandTotal,
        ]);
    }
}