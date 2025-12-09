<?php

namespace App\Domains\Inventory\Repositories;

use App\Domains\Inventory\Models\Product;
use App\Shared\Infrastructure\BaseRepository;
use Illuminate\Support\Collection;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }

    /**
     * Create a new product.
     */
    public function create(array $data): Product
    {
        return $this->model->create($data);
    }

    /**
     * Find a product by ID.
     */
    public function find(int $id): ?Product
    {
        return $this->model->find($id);
    }

    /**
     * Find a product by ID with relations.
     */
    public function findWithRelations(int $id, array $relations = []): ?Product
    {
        return $this->model->with($relations)->find($id);
    }

    /**
     * Update a product.
     */
    public function update(Product $product, array $data): Product
    {
        $product->update($data);
        return $product->fresh();
    }

    /**
     * Delete a product.
     */
    public function delete(Product $product): bool
    {
        return $product->delete();
    }

    /**
     * Get all products with optional filters.
     */
    public function getAllWithFilters(array $filters = []): Collection
    {
        $query = $this->model->query();

        if (isset($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['search']}%")
                  ->orWhere('sku', 'like', "%{$filters['search']}%");
            });
        }

        return $query->get();
    }

    /**
     * Find product by SKU.
     */
    public function findBySku(string $sku): ?Product
    {
        return $this->model->where('sku', $sku)->first();
    }

    /**
     * Get products by category.
     */
    public function getByCategory(int $categoryId): Collection
    {
        return $this->model->where('category_id', $categoryId)->get();
    }

    /**
     * Search products by name or SKU.
     */
    public function search(string $term): Collection
    {
        return $this->model->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
              ->orWhere('sku', 'like', "%{$term}%");
        })->get();
    }

    /**
     * Get active products only.
     */
    public function getActive(): Collection
    {
        return $this->model->where('is_active', true)->get();
    }

    /**
     * Get low stock products.
     */
    public function getLowStock(): Collection
    {
        return $this->model->whereHas('inventory', function ($q) {
            $q->whereColumn('quantity', '<=', 'reorder_point');
        })->with('inventory')->get();
    }
}