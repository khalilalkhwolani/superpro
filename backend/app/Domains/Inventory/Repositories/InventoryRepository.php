<?php

namespace App\Domains\Inventory\Repositories;

use App\Shared\Infrastructure\BaseRepository;
use App\Shared\Caching\CacheableRepository;
use App\Domains\Inventory\DTOs\InventoryData;
use App\Domains\Inventory\DTOs\StockAdjustmentData;
use App\Domains\Inventory\Models\Inventory;
use App\Domains\Inventory\Models\StockAdjustment;

class InventoryRepository extends BaseRepository implements InventoryRepositoryInterface
{
    use CacheableRepository;

    public function __construct(Inventory $model)
    {
        parent::__construct($model);
        $this->cachePrefix = 'inventory';
    }

    public function findInventory(int $productId, int $warehouseId): ?Inventory
    {
        $cacheKey = $this->getCacheKey('find_inventory', $productId, $warehouseId);
        return $this->remember($cacheKey, function () use ($productId, $warehouseId) {
            return $this->model->where('product_id', $productId)
                              ->where('warehouse_id', $warehouseId)
                              ->first();
        });
    }

    public function findByProductIdsAndWarehouse(array $productIds, int $warehouseId)
    {
        $cacheKey = $this->getCacheKey('batch_inventory', md5(implode(',', $productIds)), $warehouseId);
        return $this->remember($cacheKey, function () use ($productIds, $warehouseId) {
            return $this->model->whereIn('product_id', $productIds)
                              ->where('warehouse_id', $warehouseId)
                              ->get();
        });
    }

    public function updateInventory(int $productId, int $warehouseId, InventoryData $data): Inventory
    {
        $inventory = $this->findInventory($productId, $warehouseId);
        if (!$inventory) {
            $inventory = $this->model->create([
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
                'quantity' => $data->quantity,
                'reserved_quantity' => $data->reserved_quantity,
                'last_updated' => now(),
            ]);
        } else {
            $inventory->update([
                'quantity' => $data->quantity,
                'reserved_quantity' => $data->reserved_quantity,
                'last_updated' => now(),
            ]);
        }

        // Invalidate cache
        $this->invalidateOnModelChange($inventory, ['inventory_levels']);

        return $inventory;
    }

    public function createStockAdjustment(StockAdjustmentData $data): StockAdjustment
    {
        $adjustment = StockAdjustment::create([
            'reference_number' => $data->reference_number,
            'warehouse_id' => $data->warehouse_id,
            'adjustment_date' => $data->adjustment_date,
            'reason' => $data->reason,
            'status' => $data->status,
            'created_by' => $data->created_by,
            'approved_by' => $data->approved_by,
        ]);

        // Invalidate cache
        $this->invalidateOnModelChange($adjustment, ['inventory_levels']);

        return $adjustment;
    }

    public function getInventoryLevels(int $warehouseId): array
    {
        $cacheKey = $this->getCacheKey('inventory_levels', $warehouseId);
        return $this->remember($cacheKey, function () use ($warehouseId) {
            return $this->model->with('product:id,name,sku')
                              ->where('warehouse_id', $warehouseId)
                              ->get()
                              ->toArray();
        });
    }

    /**
     * Get low stock items with caching
     */
    public function getLowStockItems(int $warehouseId, int $threshold = 10): array
    {
        return $this->cacheQuery('low_stock_items', function () use ($warehouseId, $threshold) {
            return $this->model->with('product:id,name,sku')
                              ->where('warehouse_id', $warehouseId)
                              ->where('quantity', '<=', $threshold)
                              ->where('quantity', '>', 0)
                              ->get()
                              ->toArray();
        }, [$warehouseId, $threshold]);
    }

    /**
     * Get out of stock items with caching
     */
    public function getOutOfStockItems(int $warehouseId): array
    {
        return $this->cacheQuery('out_of_stock_items', function () use ($warehouseId) {
            return $this->model->with('product:id,name,sku')
                              ->where('warehouse_id', $warehouseId)
                              ->where('quantity', '=', 0)
                              ->get()
                              ->toArray();
        }, [$warehouseId]);
    }

    /**
     * Check product availability across warehouses
     */
    public function getProductAvailability(int $productId): array
    {
        return $this->cacheQuery('product_availability', function () use ($productId) {
            return $this->model->with('warehouse:id,name')
                              ->where('product_id', $productId)
                              ->where('quantity', '>', 0)
                              ->get()
                              ->toArray();
        }, [$productId]);
    }

    /**
     * Get total inventory value for a warehouse
     */
    public function getInventoryValue(int $warehouseId): float
    {
        return $this->cacheQuery('inventory_value', function () use ($warehouseId) {
            return $this->model->where('warehouse_id', $warehouseId)
                              ->join('products', 'inventory.product_id', '=', 'products.id')
                              ->selectRaw('SUM(inventory.quantity * products.cost_price) as total_value')
                              ->first()
                              ->total_value ?? 0;
        }, [$warehouseId]);
    }

    /**
     * Get inventory summary for dashboard
     */
    public function getInventorySummary(int $warehouseId): array
    {
        return $this->cacheQuery('inventory_summary', function () use ($warehouseId) {
            $summary = $this->model->where('warehouse_id', $warehouseId)
                                  ->selectRaw('
                                      COUNT(*) as total_products,
                                      SUM(quantity) as total_quantity,
                                      SUM(CASE WHEN quantity = 0 THEN 1 ELSE 0 END) as out_of_stock_count,
                                      SUM(CASE WHEN quantity <= 10 THEN 1 ELSE 0 END) as low_stock_count
                                  ')
                                  ->first();

            return [
                'total_products' => $summary->total_products ?? 0,
                'total_quantity' => $summary->total_quantity ?? 0,
                'out_of_stock_count' => $summary->out_of_stock_count ?? 0,
                'low_stock_count' => $summary->low_stock_count ?? 0,
            ];
        }, [$warehouseId]);
    }
}