<?php

namespace App\Domains\Inventory\DTOs;

class InventoryData
{
    public int $product_id;
    public ?int $variant_id;
    public int $warehouse_id;
    public float $quantity;
    public float $reserved_quantity;
    public ?string $last_updated;

    public function __construct(array $data)
    {
        $this->product_id = $data['product_id'];
        $this->variant_id = $data['variant_id'] ?? null;
        $this->warehouse_id = $data['warehouse_id'];
        $this->quantity = $data['quantity'];
        $this->reserved_quantity = $data['reserved_quantity'] ?? 0;
        $this->last_updated = $data['last_updated'] ?? null;
    }
}