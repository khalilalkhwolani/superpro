<?php

namespace App\Domains\Inventory\Queries;

use App\Domains\Inventory\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ProductQuery
{
    private Builder $query;

    public function __construct()
    {
        $this->query = Product::query();
    }

    /**
     * Filter by active products.
     */
    public function active(): self
    {
        $this->query->where('is_active', true);
        return $this;
    }

    /**
     * Filter by category.
     */
    public function inCategory(int $categoryId): self
    {
        $this->query->where('category_id', $categoryId);
        return $this;
    }

    /**
     * Filter by low stock products.
     */
    public function lowStock(): self
    {
        $this->query->whereHas('inventory', function ($q) {
            $q->whereColumn('quantity', '<=', 'reorder_point');
        });
        return $this;
    }

    /**
     * Filter by out of stock products.
     */
    public function outOfStock(): self
    {
        $this->query->whereDoesntHave('inventory', function ($q) {
            $q->where('quantity', '>', 0);
        });
        return $this;
    }

    /**
     * Include inventory information.
     */
    public function withInventory(): self
    {
        $this->query->with(['inventory' => function ($q) {
            $q->select(['product_id', 'warehouse_id', 'quantity', 'reorder_point'])
              ->with('warehouse:id,name');
        }]);
        return $this;
    }

    /**
     * Include category and variants.
     */
    public function withDetails(): self
    {
        $this->query->with(['category', 'productVariants', 'productPrices']);
        return $this;
    }

    /**
     * Search by name, SKU, or description.
     */
    public function search(string $term): self
    {
        $this->query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
              ->orWhere('sku', 'like', "%{$term}%")
              ->orWhere('description', 'like', "%{$term}%");
        });
        return $this;
    }

    /**
     * Filter by price range.
     */
    public function priceBetween(float $min, float $max): self
    {
        $this->query->whereHas('productPrices', function ($q) use ($min, $max) {
            $q->whereBetween('price', [$min, $max]);
        });
        return $this;
    }

    /**
     * Order by total inventory quantity.
     */
    public function orderByStock(string $direction = 'desc'): self
    {
        $this->query->leftJoin('inventory', 'products.id', '=', 'inventory.product_id')
                   ->selectRaw('products.*, COALESCE(SUM(inventory.quantity), 0) as total_stock')
                   ->groupBy('products.id')
                   ->orderBy('total_stock', $direction);
        return $this;
    }

    /**
     * Get products with stock summary.
     */
    public function withStockSummary(): self
    {
        $this->query->withSum('inventory', 'quantity')
                   ->withMin('inventory', 'reorder_point')
                   ->withCount(['inventory as warehouses_count' => function ($q) {
                       $q->where('quantity', '>', 0);
                   }]);
        return $this;
    }

    /**
     * Get products by category with counts.
     */
    public function groupByCategory(): self
    {
        $this->query
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->selectRaw('categories.name as category_name, COUNT(products.id) as product_count')
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('product_count', 'desc');
        return $this;
    }

    /**
     * Filter by recently added products.
     */
    public function recentlyAdded(int $days = 30): self
    {
        $this->query->where('created_at', '>=', now()->subDays($days));
        return $this;
    }

    /**
     * Filter by products with variants.
     */
    public function hasVariants(): self
    {
        $this->query->has('productVariants');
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
     * Get first result.
     */
    public function first()
    {
        return $this->query->first();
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