<?php

namespace App\Domains\Inventory\Repositories;

use App\Domains\Inventory\Models\Product;
use Illuminate\Support\Collection;

interface ProductRepositoryInterface
{
    /**
     * Create a new product.
     */
    public function create(array $data): Product;

    /**
     * Find a product by ID.
     */
    public function find(int $id): ?Product;

    /**
     * Find a product by ID with relations.
     */
    public function findWithRelations(int $id, array $relations = []): ?Product;

    /**
     * Update a product.
     */
    public function update(Product $product, array $data): Product;

    /**
     * Delete a product.
     */
    public function delete(Product $product): bool;

    /**
     * Get all products with optional filters.
     */
    public function getAllWithFilters(array $filters = []): Collection;

    /**
     * Find product by SKU.
     */
    public function findBySku(string $sku): ?Product;

    /**
     * Get products by category.
     */
    public function getByCategory(int $categoryId): Collection;

    /**
     * Search products by name or SKU.
     */
    public function search(string $term): Collection;

    /**
     * Get active products only.
     */
    public function getActive(): Collection;

    /**
     * Get low stock products.
     */
    public function getLowStock(): Collection;
}