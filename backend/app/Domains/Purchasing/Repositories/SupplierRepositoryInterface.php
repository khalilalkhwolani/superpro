<?php

namespace App\Domains\Purchasing\Repositories;

use App\Domains\Purchasing\DTOs\SupplierData;

interface SupplierRepositoryInterface
{
    public function create(SupplierData $data): \App\Domains\Purchasing\Models\Supplier;
    public function find(int $id): ?\App\Domains\Purchasing\Models\Supplier;
    public function update(int $id, SupplierData $data): \App\Domains\Purchasing\Models\Supplier;
    public function delete(int $id): bool;
}