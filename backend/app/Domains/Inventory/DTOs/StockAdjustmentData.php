<?php

namespace App\Domains\Inventory\DTOs;

class StockAdjustmentData
{
    public string $reference_number;
    public int $warehouse_id;
    public string $adjustment_date;
    public string $reason;
    public string $status;
    public int $created_by;
    public ?int $approved_by;
    public array $items; // array of adjustment items

    public function __construct(array $data)
    {
        $this->reference_number = $data['reference_number'];
        $this->warehouse_id = $data['warehouse_id'];
        $this->adjustment_date = $data['adjustment_date'];
        $this->reason = $data['reason'];
        $this->status = $data['status'] ?? 'draft';
        $this->created_by = $data['created_by'];
        $this->approved_by = $data['approved_by'] ?? null;
        $this->items = $data['items'] ?? [];
    }
}