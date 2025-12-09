<?php

namespace App\Domains\Purchasing\Repositories;

use App\Shared\Infrastructure\BaseRepository;
use App\Domains\Purchasing\DTOs\PurchaseInvoiceData;

class PurchaseInvoiceRepository extends BaseRepository implements PurchaseInvoiceRepositoryInterface
{
    public function __construct(\App\Models\PurchaseInvoice $model)
    {
        parent::__construct($model);
    }

    public function create(PurchaseInvoiceData $data): \App\Models\PurchaseInvoice
    {
        return \App\Models\PurchaseInvoice::create([
            'invoice_number' => $data->invoice_number,
            'purchase_order_id' => $data->purchase_order_id,
            'branch_id' => $data->branch_id,
            'supplier_id' => $data->supplier_id,
            'warehouse_id' => $data->warehouse_id,
            'user_id' => $data->user_id,
            'invoice_date' => $data->invoice_date,
            'due_date' => $data->due_date,
            'subtotal' => $data->subtotal,
            'tax_amount' => $data->tax_amount,
            'discount_amount' => $data->discount_amount,
            'shipping_amount' => $data->shipping_amount,
            'grand_total' => $data->grand_total,
            'paid_amount' => $data->paid_amount,
            'status' => $data->status,
            'source' => $data->source,
            'notes' => $data->notes,
            'journal_entry_id' => $data->journal_entry_id,
        ]);
    }

    public function find(int $id): ?\App\Models\PurchaseInvoice
    {
        return \App\Models\PurchaseInvoice::find($id);
    }

    public function update(int $id, PurchaseInvoiceData $data): \App\Models\PurchaseInvoice
    {
        $invoice = \App\Models\PurchaseInvoice::findOrFail($id);
        $invoice->update([
            'invoice_number' => $data->invoice_number,
            'purchase_order_id' => $data->purchase_order_id,
            'branch_id' => $data->branch_id,
            'supplier_id' => $data->supplier_id,
            'warehouse_id' => $data->warehouse_id,
            'user_id' => $data->user_id,
            'invoice_date' => $data->invoice_date,
            'due_date' => $data->due_date,
            'subtotal' => $data->subtotal,
            'tax_amount' => $data->tax_amount,
            'discount_amount' => $data->discount_amount,
            'shipping_amount' => $data->shipping_amount,
            'grand_total' => $data->grand_total,
            'paid_amount' => $data->paid_amount,
            'status' => $data->status,
            'source' => $data->source,
            'notes' => $data->notes,
            'journal_entry_id' => $data->journal_entry_id,
        ]);
        return $invoice;
    }

    public function delete(int $id): bool
    {
        return \App\Models\PurchaseInvoice::destroy($id) > 0;
    }
}