<?php

namespace App\Domains\Purchasing\Repositories;

use App\Domains\Purchasing\DTOs\GoodsReceiptData;

interface GoodsReceiptRepositoryInterface
{
    public function create(GoodsReceiptData $data): \App\Domains\Purchasing\Models\GoodsReceipt;
    public function find(int $id): ?\App\Domains\Purchasing\Models\GoodsReceipt;
    public function update(int $id, GoodsReceiptData $data): \App\Domains\Purchasing\Models\GoodsReceipt;
    public function delete(int $id): bool;
}