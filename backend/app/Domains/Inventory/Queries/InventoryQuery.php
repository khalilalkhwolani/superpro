<?php

namespace App\Domains\Inventory\Queries;

use App\Domains\Inventory\Models\Inventory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class InventoryQuery
{
    private Builder $query;

    public function __construct()
    {
        $this->query = Inventory::query();
    }

    /**
     * Filter by product.
     */
    public function forProduct(int $productId): self
    {
        $this->query->where('product_id', $productId);
        return $this;
    }

    /**
     * Filter by warehouse.
     */
    public function inWarehouse(int $warehouseId): self
    {
        $this->query->where('warehouse_id', $warehouseId);
        return $this;
    }

    /**
     * Filter by positive stock only.
     */
    public function inStock(): self
    {
        $this->query->where('quantity', '>', 0);
        return $this;
    }

    /**
     * Filter by low stock (below reorder point).
     */
    public function lowStock(): self
    {
        $this->query->whereColumn('quantity', '<=', 'reorder_point');
        return $this;
    }

    /**
     * Filter by out of stock.
     */
    public function outOfStock(): self
    {
        $this->query->where('quantity', '<=', 0);
        return $this;
    }

    /**
     * Include product and warehouse relationships.
     */
    public function withDetails(): self
    {
        $this->query->with(['product', 'warehouse']);
        return $this;
    }

    /**
     * Order by quantity (ascending/descending).
     */
    public function orderByQuantity(string $direction = 'desc'): self
    {
        $this->query->orderBy('quantity', $direction);
        return $this;
    }

    /**
     * Get inventory summary.
     */
    public function getSummary(): array
    {
        $result = $this->query
            ->selectRaw('
                COUNT(*) as total_items,
                SUM(quantity) as total_quantity,
                AVG(quantity) as average_quantity,
                MIN(quantity) as min_quantity,
                MAX(quantity) as max_quantity,
                SUM(quantity * unit_cost) as total_value
            ')
            ->first();

        return [
            'total_items' => $result->total_items ?? 0,
            'total_quantity' => $result->total_quantity ?? 0,
            'average_quantity' => $result->average_quantity ?? 0,
            'min_quantity' => $result->min_quantity ?? 0,
            'max_quantity' => $result->max_quantity ?? 0,
            'total_value' => $result->total_value ?? 0,
        ];
    }

    /**
     * Get inventory by warehouse.
     */
    public function groupByWarehouse(): self
    {
        $this->query
            ->selectRaw('warehouse_id, SUM(quantity) as total_quantity, COUNT(*) as product_count')
            ->groupBy('warehouse_id')
            ->with('warehouse');
        return $this;
    }

    /**
     * Get inventory by category.
     */
    public function groupByCategory(): self
    {
        $this->query
            ->join('products', 'inventory.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->selectRaw('categories.name as category_name, SUM(inventory.quantity) as total_quantity')
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('total_quantity', 'desc');
        return $this;
    }

    /**
     * Search by product name or SKU.
     */
    public function search(string $term): self
    {
        $this->query->whereHas('product', function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
              ->orWhere('sku', 'like', "%{$term}%");
        });
        return $this;
    }

    /**
     * Execute the query.
     */
    public function get(): Collection
    {
        return $this->query->get();
    }

    /**
     * Paginate results.
     */
    public function paginate(int $perPage = 15)
    {
        return $this->query->paginate($perPage);
    }

    /**
     * Get the query builder.
     */
    public function getQuery(): Builder
    {
        return $this->query;
    }
}