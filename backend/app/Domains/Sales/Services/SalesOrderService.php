<?php

namespace App\Domains\Sales\Services;

use App\Domains\Sales\Models\SalesOrder;
use App\Domains\Sales\Models\SalesOrderItem;
use App\Domains\Sales\Models\SalesInvoice;
use App\Domains\Sales\Models\SalesInvoiceItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class SalesOrderService
{
    /**
     * Get paginated sales orders with filters.
     */
    public function getSalesOrders(array $filters = []): LengthAwarePaginator
    {
        $query = SalesOrder::with(['customer', 'salesOrderItems', 'salesperson']);

        // Apply filters
        if (isset($filters['customer_id'])) {
            $query->where('customer_id', $filters['customer_id']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['salesperson_id'])) {
            $query->where('salesperson_id', $filters['salesperson_id']);
        }

        if (isset($filters['date_from'])) {
            $query->where('order_date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('order_date', '<=', $filters['date_to']);
        }

        if (isset($filters['branch_id'])) {
            $query->where('branch_id', $filters['branch_id']);
        }

        return $query->orderBy('order_date', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Create a new sales order.
     */
    public function createSalesOrder(array $data): SalesOrder
    {
        return DB::transaction(function () use ($data) {
            $orderData = collect($data)->except('items')->toArray();
            $orderData['created_by'] = auth()->id();

            $salesOrder = SalesOrder::create($orderData);

            // Create order items
            if (isset($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $itemData) {
                    $itemData['sales_order_id'] = $salesOrder->id;
                    SalesOrderItem::create($itemData);
                }
            }

            // Recalculate totals
            $this->recalculateTotals($salesOrder);

            return $salesOrder;
        });
    }

    /**
     * Update an existing sales order.
     */
    public function updateSalesOrder(SalesOrder $salesOrder, array $data): SalesOrder
    {
        return DB::transaction(function () use ($salesOrder, $data) {
            $orderData = collect($data)->except('items')->toArray();
            $salesOrder->update($orderData);

            // Update order items if provided
            if (isset($data['items']) && is_array($data['items'])) {
                // Delete existing items
                $salesOrder->salesOrderItems()->delete();

                // Create new items
                foreach ($data['items'] as $itemData) {
                    $itemData['sales_order_id'] = $salesOrder->id;
                    SalesOrderItem::create($itemData);
                }
            }

            // Recalculate totals
            $this->recalculateTotals($salesOrder);

            return $salesOrder;
        });
    }

    /**
     * Delete a sales order.
     */
    public function deleteSalesOrder(SalesOrder $salesOrder): bool
    {
        // Check if order has invoices
        if ($salesOrder->salesInvoices()->exists()) {
            throw new \Exception('Cannot delete sales order that has associated invoices.');
        }

        return $salesOrder->delete();
    }

    /**
     * Approve a sales order.
     */
    public function approveSalesOrder(SalesOrder $salesOrder): SalesOrder
    {
        if ($salesOrder->status !== 'pending') {
            throw new \Exception('Only pending orders can be approved.');
        }

        $salesOrder->update([
            'status' => 'confirmed',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return $salesOrder;
    }

    /**
     * Update sales order status.
     */
    public function updateStatus(SalesOrder $salesOrder, string $status): SalesOrder
    {
        $validStatuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];

        if (!in_array($status, $validStatuses)) {
            throw new \Exception('Invalid status provided.');
        }

        $salesOrder->update(['status' => $status]);

        return $salesOrder;
    }

    /**
     * Convert sales order to invoice.
     */
    public function convertToInvoice(SalesOrder $salesOrder): SalesInvoice
    {
        if ($salesOrder->status !== 'confirmed') {
            throw new \Exception('Only confirmed orders can be converted to invoices.');
        }

        return DB::transaction(function () use ($salesOrder) {
            $invoiceData = [
                'customer_id' => $salesOrder->customer_id,
                'sales_order_id' => $salesOrder->id,
                'invoice_date' => now(),
                'due_date' => now()->addDays(30), // Default 30 days
                'status' => 'pending',
                'subtotal' => $salesOrder->subtotal,
                'tax_rate' => $salesOrder->tax_rate,
                'tax_amount' => $salesOrder->tax_amount,
                'discount_rate' => $salesOrder->discount_rate,
                'discount_amount' => $salesOrder->discount_amount,
                'total_amount' => $salesOrder->total_amount,
                'branch_id' => $salesOrder->branch_id,
                'notes' => 'Generated from sales order ' . $salesOrder->order_number,
            ];

            $invoice = SalesInvoice::create($invoiceData);

            // Create invoice items from order items
            foreach ($salesOrder->salesOrderItems as $orderItem) {
                SalesInvoiceItem::create([
                    'sales_invoice_id' => $invoice->id,
                    'product_id' => $orderItem->product_id,
                    'product_name' => $orderItem->product_name,
                    'product_sku' => $orderItem->product_sku,
                    'quantity' => $orderItem->quantity,
                    'unit_price' => $orderItem->unit_price,
                    'discount_rate' => $orderItem->discount_rate,
                    'discount_amount' => $orderItem->discount_amount,
                    'tax_rate' => $orderItem->tax_rate,
                    'tax_amount' => $orderItem->tax_amount,
                    'total_amount' => $orderItem->total_amount,
                ]);
            }

            // Update order status
            $salesOrder->update(['status' => 'processing']);

            return $invoice;
        });
    }

    /**
     * Recalculate order totals.
     */
    private function recalculateTotals(SalesOrder $salesOrder): void
    {
        $subtotal = $salesOrder->salesOrderItems->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });

        $taxAmount = $subtotal * ($salesOrder->tax_rate / 100);
        $discountAmount = $subtotal * ($salesOrder->discount_rate / 100);

        $salesOrder->update([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'discount_amount' => $discountAmount,
            'total_amount' => $subtotal + $taxAmount - $discountAmount + ($salesOrder->shipping_cost ?? 0),
        ]);
    }
}