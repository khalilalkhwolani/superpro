<?php

namespace App\Domains\Purchasing\Repositories;

use App\Domains\Purchasing\DTOs\PurchaseInvoiceData;

interface PurchaseInvoiceRepositoryInterface
{
    public function create(PurchaseInvoiceData $data): \App\Models\PurchaseInvoice;
    public function find(int $id): ?\App\Models\PurchaseInvoice;
    public function update(int $id, PurchaseInvoiceData $data): \App\Models\PurchaseInvoice;
    public function delete(int $id): bool;
}