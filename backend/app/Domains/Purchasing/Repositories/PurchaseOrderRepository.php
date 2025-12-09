<?php

namespace App\Domains\Purchasing\Repositories;

use App\Shared\Infrastructure\BaseRepository;
use App\Domains\Purchasing\DTOs\PurchaseOrderData;

class PurchaseOrderRepository extends BaseRepository implements PurchaseOrderRepositoryInterface
{
    public function __construct(\App\Models\PurchaseOrder $model)
    {
        parent::__construct($model);
    }

    public function create(PurchaseOrderData $data): \App\Models\PurchaseOrder
    {
        return \App\Models\PurchaseOrder::create([
            'order_number' => $data->order_number,
            'branch_id' => $data->branch_id,
            'supplier_id' => $data->supplier_id,
            'warehouse_id' => $data->warehouse_id,
            'user_id' => $data->user_id,
            'order_date' => $data->order_date,
            'expected_date' => $data->expected_date,
            'status' => $data->status,
            'subtotal' => $data->subtotal,
            'tax_amount' => $data->tax_amount,
            'discount_amount' => $data->discount_amount,
            'shipping_amount' => $data->shipping_amount,
            'grand_total' => $data->grand_total,
            'notes' => $data->notes,
        ]);
    }

    public function find(int $id): ?\App\Models\PurchaseOrder
    {
        return \App\Models\PurchaseOrder::find($id);
    }

    public function update(int $id, PurchaseOrderData $data): \App\Models\PurchaseOrder
    {
        $order = \App\Models\PurchaseOrder::findOrFail($id);
        $order->update([
            'order_number' => $data->order_number,
            'branch_id' => $data->branch_id,
            'supplier_id' => $data->supplier_id,
            'warehouse_id' => $data->warehouse_id,
            'user_id' => $data->user_id,
            'order_date' => $data->order_date,
            'expected_date' => $data->expected_date,
            'status' => $data->status,
            'subtotal' => $data->subtotal,
            'tax_amount' => $data->tax_amount,
            'discount_amount' => $data->discount_amount,
            'shipping_amount' => $data->shipping_amount,
            'grand_total' => $data->grand_total,
            'notes' => $data->notes,
        ]);
        return $order;
    }

    public function delete(int $id): bool
    {
        return \App\Models\PurchaseOrder::destroy($id) > 0;
    }
}