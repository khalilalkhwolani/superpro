<?php

namespace App\Domains\Purchasing\DTOs;

class GoodsReceiptData
{
    public string $receipt_number;
    public ?int $purchase_order_id;
    public int $branch_id;
    public int $warehouse_id;
    public int $supplier_id;
    public int $user_id;
    public string $receipt_date;
    public float $total_amount;
    public string $status;
    public ?string $notes;
    public ?int $journal_entry_id;

    public function __construct(array $data = [])
    {
        $this->receipt_number = $data['receipt_number'] ?? '';
        $this->purchase_order_id = $data['purchase_order_id'] ?? null;
        $this->branch_id = $data['branch_id'] ?? 0;
        $this->warehouse_id = $data['warehouse_id'] ?? 0;
        $this->supplier_id = $data['supplier_id'] ?? 0;
        $this->user_id = $data['user_id'] ?? 0;
        $this->receipt_date = $data['receipt_date'] ?? '';
        $this->total_amount = $data['total_amount'] ?? 0.0;
        $this->status = $data['status'] ?? 'draft';
        $this->notes = $data['notes'] ?? null;
        $this->journal_entry_id = $data['journal_entry_id'] ?? null;
    }

    public function toArray(): array
    {
        return [
            'receipt_number' => $this->receipt_number,
            'purchase_order_id' => $this->purchase_order_id,
            'branch_id' => $this->branch_id,
            'warehouse_id' => $this->warehouse_id,
            'supplier_id' => $this->supplier_id,
            'user_id' => $this->user_id,
            'receipt_date' => $this->receipt_date,
            'total_amount' => $this->total_amount,
            'status' => $this->status,
            'notes' => $this->notes,
            'journal_entry_id' => $this->journal_entry_id,
        ];
    }

    public static function fromModel($model): self
    {
        return new self([
            'receipt_number' => $model->receipt_number,
            'purchase_order_id' => $model->purchase_order_id,
            'branch_id' => $model->branch_id,
            'warehouse_id' => $model->warehouse_id,
            'supplier_id' => $model->supplier_id,
            'user_id' => $model->user_id,
            'receipt_date' => $model->receipt_date,
            'total_amount' => $model->total_amount,
            'status' => $model->status,
            'notes' => $model->notes,
            'journal_entry_id' => $model->journal_entry_id,
        ]);
    }
}