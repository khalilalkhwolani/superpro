<?php

namespace App\Domains\Sales\Repositories;

use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Domains\Sales\Models\SalesInvoice;

interface SalesInvoiceRepositoryInterface
{
    public function create(SalesInvoiceData $data): SalesInvoice;
    public function find(int $id): ?SalesInvoice;
    public function update(int $id, SalesInvoiceData $data): SalesInvoice;
    public function delete(int $id): bool;
}