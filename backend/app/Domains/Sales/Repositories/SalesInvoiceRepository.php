<?php

namespace App\Domains\Sales\Repositories;

use App\Shared\Infrastructure\BaseRepository;
use App\Shared\Caching\CacheableRepository;
use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Domains\Sales\Models\SalesInvoice;

class SalesInvoiceRepository extends BaseRepository implements SalesInvoiceRepositoryInterface
{
    use CacheableRepository;

    public function __construct(SalesInvoice $model)
    {
        parent::__construct($model);
        $this->cachePrefix = 'sales_invoice';
    }

    public function create(SalesInvoiceData $data): SalesInvoice
    {
        $invoice = $this->model->newInstance([
            'invoice_number' => $data->invoice_number,
            'branch_id' => $data->branch_id,
            'warehouse_id' => $data->warehouse_id,
            'customer_id' => $data->customer_id,
            'user_id' => $data->user_id,
            'cash_register_id' => $data->cash_register_id,
            'cash_register_session_id' => $data->cash_register_session_id,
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

        $invoice->save();

        // Invalidate cache
        $this->invalidateOnModelChange($invoice, ['sales_invoices']);

        return $invoice;
    }

    public function find($id): ?SalesInvoice
    {
        $cacheKey = $this->getCacheKey('find', $id);
        return $this->remember($cacheKey, function () use ($id) {
            return parent::find($id);
        });
    }

    public function update(int $id, SalesInvoiceData $data): SalesInvoice
    {
        $invoice = $this->find($id);
        $invoice->update([
            'invoice_number' => $data->invoice_number,
            'branch_id' => $data->branch_id,
            'warehouse_id' => $data->warehouse_id,
            'customer_id' => $data->customer_id,
            'user_id' => $data->user_id,
            'cash_register_id' => $data->cash_register_id,
            'cash_register_session_id' => $data->cash_register_session_id,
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

        // Invalidate cache
        $this->invalidateOnModelChange($invoice, ['sales_invoices']);

        return $invoice;
    }

    public function delete(int $id): bool
    {
        $invoice = $this->find($id);
        $result = $invoice->delete();

        if ($result) {
            // Invalidate cache
            $this->invalidateOnModelChange($invoice, ['sales_invoices']);
        }

        return $result;
    }
}