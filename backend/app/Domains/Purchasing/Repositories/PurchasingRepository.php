<?php

namespace App\Domains\Purchasing\Repositories;

use App\Shared\Infrastructure\BaseRepository;
use App\Domains\Purchasing\DTOs\PurchaseOrderData;
use App\Domains\Purchasing\DTOs\PurchaseInvoiceData;
use App\Domains\Purchasing\DTOs\SupplierData;

class PurchasingRepository extends BaseRepository implements PurchasingRepositoryInterface
{
    public function __construct(\App\Models\PurchaseOrder $model)
    {
        parent::__construct($model);
    }

    public function createPurchaseOrder(PurchaseOrderData $data): \App\Models\PurchaseOrder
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

    public function findPurchaseOrder(int $id): ?\App\Models\PurchaseOrder
    {
        return \App\Models\PurchaseOrder::find($id);
    }

    public function createPurchaseInvoice(PurchaseInvoiceData $data): \App\Models\PurchaseInvoice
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

    public function findPurchaseInvoice(int $id): ?\App\Models\PurchaseInvoice
    {
        return \App\Models\PurchaseInvoice::find($id);
    }

    public function createSupplier(SupplierData $data): \App\Domains\Purchasing\Models\Supplier
    {
        return \App\Domains\Purchasing\Models\Supplier::create([
            'supplier_code' => $data->supplier_code,
            'name' => $data->name,
            'contact_person' => $data->contact_person,
            'email' => $data->email,
            'phone' => $data->phone,
            'address' => $data->address,
            'tax_id' => $data->tax_id,
            'payment_terms' => $data->payment_terms,
            'chart_of_account_id' => $data->chart_of_account_id,
            'is_active' => $data->is_active,
            'created_by' => $data->created_by,
        ]);
    }

    public function findSupplier(int $id): ?\App\Domains\Purchasing\Models\Supplier
    {
        return \App\Domains\Purchasing\Models\Supplier::find($id);
    }
}