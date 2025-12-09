<?php

namespace App\Domains\Purchasing\Repositories;

use App\Shared\Infrastructure\BaseRepository;
use App\Domains\Purchasing\DTOs\GoodsReceiptData;

class GoodsReceiptRepository extends BaseRepository implements GoodsReceiptRepositoryInterface
{
    public function __construct(\App\Domains\Purchasing\Models\GoodsReceipt $model)
    {
        parent::__construct($model);
    }

    public function create(GoodsReceiptData $data): \App\Domains\Purchasing\Models\GoodsReceipt
    {
        return \App\Domains\Purchasing\Models\GoodsReceipt::create([
            'receipt_number' => $data->receipt_number,
            'purchase_order_id' => $data->purchase_order_id,
            'branch_id' => $data->branch_id,
            'warehouse_id' => $data->warehouse_id,
            'supplier_id' => $data->supplier_id,
            'user_id' => $data->user_id,
            'receipt_date' => $data->receipt_date,
            'total_amount' => $data->total_amount,
            'status' => $data->status,
            'notes' => $data->notes,
            'journal_entry_id' => $data->journal_entry_id,
        ]);
    }

    public function find($id): ?\App\Domains\Purchasing\Models\GoodsReceipt
    {
        return \App\Domains\Purchasing\Models\GoodsReceipt::find($id);
    }

    public function update(int $id, GoodsReceiptData $data): \App\Domains\Purchasing\Models\GoodsReceipt
    {
        $receipt = \App\Domains\Purchasing\Models\GoodsReceipt::findOrFail($id);
        $receipt->update([
            'receipt_number' => $data->receipt_number,
            'purchase_order_id' => $data->purchase_order_id,
            'branch_id' => $data->branch_id,
            'warehouse_id' => $data->warehouse_id,
            'supplier_id' => $data->supplier_id,
            'user_id' => $data->user_id,
            'receipt_date' => $data->receipt_date,
            'total_amount' => $data->total_amount,
            'status' => $data->status,
            'notes' => $data->notes,
            'journal_entry_id' => $data->journal_entry_id,
        ]);
        return $receipt;
    }

    public function delete(int $id): bool
    {
        return \App\Domains\Purchasing\Models\GoodsReceipt::destroy($id) > 0;
    }
}