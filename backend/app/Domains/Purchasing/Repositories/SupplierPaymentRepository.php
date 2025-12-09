<?php

namespace App\Domains\Purchasing\Repositories;

use App\Shared\Infrastructure\BaseRepository;
use App\Domains\Purchasing\DTOs\SupplierPaymentData;

class SupplierPaymentRepository extends BaseRepository implements SupplierPaymentRepositoryInterface
{
    public function __construct(\App\Domains\Purchasing\Models\SupplierPayment $model)
    {
        parent::__construct($model);
    }

    public function create(SupplierPaymentData $data): \App\Domains\Purchasing\Models\SupplierPayment
    {
        return \App\Domains\Purchasing\Models\SupplierPayment::create([
            'reference_number' => $data->reference_number,
            'supplier_id' => $data->supplier_id,
            'user_id' => $data->user_id,
            'payment_method_account_id' => $data->payment_method_account_id,
            'journal_entry_id' => $data->journal_entry_id,
            'amount' => $data->amount,
            'payment_date' => $data->payment_date,
            'notes' => $data->notes,
        ]);
    }

    public function find(int $id): ?\App\Domains\Purchasing\Models\SupplierPayment
    {
        return \App\Domains\Purchasing\Models\SupplierPayment::find($id);
    }

    public function update(int $id, SupplierPaymentData $data): \App\Domains\Purchasing\Models\SupplierPayment
    {
        $payment = \App\Domains\Purchasing\Models\SupplierPayment::findOrFail($id);
        $payment->update([
            'reference_number' => $data->reference_number,
            'supplier_id' => $data->supplier_id,
            'user_id' => $data->user_id,
            'payment_method_account_id' => $data->payment_method_account_id,
            'journal_entry_id' => $data->journal_entry_id,
            'amount' => $data->amount,
            'payment_date' => $data->payment_date,
            'notes' => $data->notes,
        ]);
        return $payment;
    }

    public function delete(int $id): bool
    {
        return \App\Domains\Purchasing\Models\SupplierPayment::destroy($id) > 0;
    }
}