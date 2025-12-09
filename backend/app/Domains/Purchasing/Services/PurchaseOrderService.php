<?php

namespace App\Domains\Purchasing\Services;

use App\Domains\Purchasing\Models\PurchaseOrder;
use App\Domains\Purchasing\DTOs\PurchaseOrderData;
use App\Domains\Purchasing\Repositories\PurchaseOrderRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseOrderService
{
    protected $purchaseOrderRepository;

    public function __construct(PurchaseOrderRepositoryInterface $purchaseOrderRepository)
    {
        $this->purchaseOrderRepository = $purchaseOrderRepository;
    }

    /**
     * Get all purchase orders with filtering, sorting, and search.
     */
    public function getAllPurchaseOrders(Request $request): LengthAwarePaginator
    {
        // Implement pagination and filtering logic
        // For now, return a simple paginated result
        return PurchaseOrder::with(['supplier', 'creator'])->paginate(15);
    }

    /**
     * Create a new purchase order.
     */
    public function createPurchaseOrder(array $data, int $userId): PurchaseOrder
    {
        return DB::transaction(function () use ($data, $userId) {
            // Validate data and create DTO
            $orderData = new PurchaseOrderData(
                $data['order_number'] ?? '',
                $data['branch_id'] ?? 0,
                $data['supplier_id'] ?? 0,
                $data['warehouse_id'] ?? 0,
                $userId,
                $data['order_date'] ?? now()->toDateString(),
                $data['expected_date'] ?? null,
                $data['status'] ?? 'draft',
                $data['subtotal'] ?? 0,
                $data['tax_amount'] ?? 0,
                $data['discount_amount'] ?? 0,
                $data['shipping_amount'] ?? 0,
                $data['grand_total'] ?? 0,
                $data['notes'] ?? null
            );

            return $this->purchaseOrderRepository->create($orderData);
        });
    }

    /**
     * Update an existing purchase order.
     */
    public function updatePurchaseOrder(PurchaseOrder $order, array $data): PurchaseOrder
    {
        // Implement update logic
        $orderData = new PurchaseOrderData(
            $data['order_number'] ?? $order->order_number,
            $data['branch_id'] ?? $order->branch_id,
            $data['supplier_id'] ?? $order->supplier_id,
            $data['warehouse_id'] ?? $order->warehouse_id,
            $order->user_id,
            $data['order_date'] ?? $order->order_date,
            $data['expected_date'] ?? $order->expected_date,
            $data['status'] ?? $order->status,
            $data['subtotal'] ?? $order->subtotal,
            $data['tax_amount'] ?? $order->tax_amount,
            $data['discount_amount'] ?? $order->discount_amount,
            $data['shipping_amount'] ?? $order->shipping_amount,
            $data['grand_total'] ?? $order->grand_total,
            $data['notes'] ?? $order->notes
        );

        return $this->purchaseOrderRepository->update($order->id, $orderData);
    }

    /**
     * Delete a purchase order.
     */
    public function deletePurchaseOrder(PurchaseOrder $order): bool
    {
        // Implement delete logic with checks
        return $this->purchaseOrderRepository->delete($order->id);
    }
}