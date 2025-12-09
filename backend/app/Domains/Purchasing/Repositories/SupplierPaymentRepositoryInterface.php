<?php

namespace App\Domains\Purchasing\Repositories;

use App\Domains\Purchasing\DTOs\SupplierPaymentData;

interface SupplierPaymentRepositoryInterface
{
    public function create(SupplierPaymentData $data): \App\Domains\Purchasing\Models\SupplierPayment;
    public function find(int $id): ?\App\Domains\Purchasing\Models\SupplierPayment;
    public function update(int $id, SupplierPaymentData $data): \App\Domains\Purchasing\Models\SupplierPayment;
    public function delete(int $id): bool;
}