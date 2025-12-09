<?php

namespace App\Domains\Purchasing\Repositories;

use App\Domains\Purchasing\DTOs\PurchaseOrderData;

interface PurchaseOrderRepositoryInterface
{
    public function create(PurchaseOrderData $data): \App\Models\PurchaseOrder;
    public function find(int $id): ?\App\Models\PurchaseOrder;
    public function update(int $id, PurchaseOrderData $data): \App\Models\PurchaseOrder;
    public function delete(int $id): bool;
}