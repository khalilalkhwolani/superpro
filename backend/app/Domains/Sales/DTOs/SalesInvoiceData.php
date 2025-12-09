<?php

namespace App\Domains\Sales\DTOs;

class SalesInvoiceData
{
    public ?int $id;
    public string $invoice_number;
    public int $branch_id;
    public ?int $warehouse_id;
    public ?int $customer_id;
    public int $user_id;
    public ?int $cash_register_id;
    public ?int $cash_register_session_id;
    public string $invoice_date;
    public ?string $due_date;
    public float $subtotal;
    public float $tax_amount;
    public float $discount_amount;
    public float $shipping_amount;
    public float $grand_total;
    public float $paid_amount;
    public string $status;
    public string $source;
    public ?string $notes;
    public ?int $journal_entry_id;
    public array $items; // array of SalesInvoiceItemData

    public function __construct(array $data)
    {
        $this->id = $data['id'] ?? null;
        $this->invoice_number = $data['invoice_number'];
        $this->branch_id = $data['branch_id'];
        $this->warehouse_id = $data['warehouse_id'] ?? null;
        $this->customer_id = $data['customer_id'] ?? null;
        $this->user_id = $data['user_id'];
        $this->cash_register_id = $data['cash_register_id'] ?? null;
        $this->cash_register_session_id = $data['cash_register_session_id'] ?? null;
        $this->invoice_date = $data['invoice_date'] ?? now()->toDateString();
        $this->due_date = $data['due_date'] ?? null;
        $this->subtotal = $data['subtotal'] ?? 0.0;
        $this->tax_amount = $data['tax_amount'] ?? 0.0;
        $this->discount_amount = $data['discount_amount'] ?? 0.0;
        $this->shipping_amount = $data['shipping_amount'] ?? 0.0;
        $this->grand_total = $data['grand_total'];
        $this->paid_amount = $data['paid_amount'] ?? 0;
        $this->status = $data['status'] ?? 'draft';
        $this->source = $data['source'] ?? 'api';
        $this->notes = $data['notes'] ?? null;
        $this->journal_entry_id = $data['journal_entry_id'] ?? null;
        $this->items = $data['items'] ?? [];
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'invoice_number' => $this->invoice_number,
            'branch_id' => $this->branch_id,
            'warehouse_id' => $this->warehouse_id,
            'customer_id' => $this->customer_id,
            'user_id' => $this->user_id,
            'cash_register_id' => $this->cash_register_id,
            'cash_register_session_id' => $this->cash_register_session_id,
            'invoice_date' => $this->invoice_date,
            'due_date' => $this->due_date,
            'subtotal' => $this->subtotal,
            'tax_amount' => $this->tax_amount,
            'discount_amount' => $this->discount_amount,
            'shipping_amount' => $this->shipping_amount,
            'grand_total' => $this->grand_total,
            'paid_amount' => $this->paid_amount,
            'status' => $this->status,
            'source' => $this->source,
            'notes' => $this->notes,
            'journal_entry_id' => $this->journal_entry_id,
            'items' => $this->items,
        ];
    }

    public static function fromModel($model): self
    {
        return new self([
            'id' => $model->id,
            'invoice_number' => $model->invoice_number,
            'branch_id' => $model->branch_id,
            'warehouse_id' => $model->warehouse_id,
            'customer_id' => $model->customer_id,
            'user_id' => $model->user_id,
            'cash_register_id' => $model->cash_register_id,
            'cash_register_session_id' => $model->cash_register_session_id,
            'invoice_date' => $model->invoice_date?->format('Y-m-d'),
            'due_date' => $model->due_date?->format('Y-m-d'),
            'subtotal' => $model->subtotal,
            'tax_amount' => $model->tax_amount,
            'discount_amount' => $model->discount_amount,
            'shipping_amount' => $model->shipping_amount,
            'grand_total' => $model->grand_total,
            'paid_amount' => $model->paid_amount,
            'status' => $model->status,
            'source' => $model->source,
            'notes' => $model->notes,
            'journal_entry_id' => $model->journal_entry_id,
            'items' => $model->salesInvoiceItems->map(fn($item) => [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'discount_amount' => $item->discount_amount ?? 0,
            ])->toArray(),
        ]);
    }
}