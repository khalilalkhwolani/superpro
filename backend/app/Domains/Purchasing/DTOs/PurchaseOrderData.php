<?php

namespace App\Domains\Purchasing\DTOs;

class PurchaseOrderData
{
    public ?int $id;
    public string $order_number;
    public int $branch_id;
    public int $supplier_id;
    public ?int $warehouse_id;
    public int $user_id;
    public string $order_date;
    public ?string $expected_date;
    public string $status;
    public float $subtotal;
    public float $tax_amount;
    public float $discount_amount;
    public float $shipping_amount;
    public float $grand_total;
    public ?string $notes;
    public array $items; // array of PurchaseOrderItemData

    public function __construct(array $data)
    {
        $this->id = $data['id'] ?? null;
        $this->order_number = $data['order_number'];
        $this->branch_id = $data['branch_id'];
        $this->supplier_id = $data['supplier_id'];
        $this->warehouse_id = $data['warehouse_id'] ?? null;
        $this->user_id = $data['user_id'];
        $this->order_date = $data['order_date'];
        $this->expected_date = $data['expected_date'] ?? null;
        $this->status = $data['status'] ?? 'draft';
        $this->subtotal = $data['subtotal'] ?? 0;
        $this->tax_amount = $data['tax_amount'] ?? 0;
        $this->discount_amount = $data['discount_amount'] ?? 0;
        $this->shipping_amount = $data['shipping_amount'] ?? 0;
        $this->grand_total = $data['grand_total'] ?? 0;
        $this->notes = $data['notes'] ?? null;
        $this->items = $data['items'] ?? [];
    }
}