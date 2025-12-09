<?php

namespace App\Domains\Purchasing\DTOs;

class PurchaseInvoiceData
{
    public ?int $id;
    public string $invoice_number;
    public ?int $purchase_order_id;
    public int $branch_id;
    public int $supplier_id;
    public ?int $warehouse_id;
    public int $user_id;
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
    public array $items; // array of PurchaseInvoiceItemData

    public function __construct(array $data)
    {
        $this->id = $data['id'] ?? null;
        $this->invoice_number = $data['invoice_number'];
        $this->purchase_order_id = $data['purchase_order_id'] ?? null;
        $this->branch_id = $data['branch_id'];
        $this->supplier_id = $data['supplier_id'];
        $this->warehouse_id = $data['warehouse_id'] ?? null;
        $this->user_id = $data['user_id'];
        $this->invoice_date = $data['invoice_date'];
        $this->due_date = $data['due_date'] ?? null;
        $this->subtotal = $data['subtotal'];
        $this->tax_amount = $data['tax_amount'] ?? 0;
        $this->discount_amount = $data['discount_amount'] ?? 0;
        $this->shipping_amount = $data['shipping_amount'] ?? 0;
        $this->grand_total = $data['grand_total'];
        $this->paid_amount = $data['paid_amount'] ?? 0;
        $this->status = $data['status'] ?? 'draft';
        $this->source = $data['source'] ?? 'api';
        $this->notes = $data['notes'] ?? null;
        $this->journal_entry_id = $data['journal_entry_id'] ?? null;
        $this->items = $data['items'] ?? [];
    }
}