<?php

namespace App\Domains\Inventory\Repositories;

use App\Domains\Inventory\DTOs\InventoryData;
use App\Domains\Inventory\DTOs\StockAdjustmentData;
use App\Domains\Inventory\Models\Inventory;
use App\Domains\Inventory\Models\StockAdjustment;

interface InventoryRepositoryInterface
{
    public function findInventory(int $productId, int $warehouseId): ?Inventory;
    public function updateInventory(int $productId, int $warehouseId, InventoryData $data): Inventory;
    public function createStockAdjustment(StockAdjustmentData $data): StockAdjustment;
    public function getInventoryLevels(int $warehouseId): array;
}