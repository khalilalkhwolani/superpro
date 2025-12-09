<?php

namespace App\Domains\Purchasing\Repositories;

use App\Shared\Infrastructure\BaseRepository;
use App\Domains\Purchasing\DTOs\SupplierData;

class SupplierRepository extends BaseRepository implements SupplierRepositoryInterface
{
    public function __construct(\App\Domains\Purchasing\Models\Supplier $model)
    {
        parent::__construct($model);
    }

    public function create(SupplierData $data): \App\Domains\Purchasing\Models\Supplier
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

    public function find(int $id): ?\App\Domains\Purchasing\Models\Supplier
    {
        return \App\Domains\Purchasing\Models\Supplier::find($id);
    }

    public function update(int $id, SupplierData $data): \App\Domains\Purchasing\Models\Supplier
    {
        $supplier = \App\Domains\Purchasing\Models\Supplier::findOrFail($id);
        $supplier->update([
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
        return $supplier;
    }

    public function delete(int $id): bool
    {
        return \App\Domains\Purchasing\Models\Supplier::destroy($id) > 0;
    }
}