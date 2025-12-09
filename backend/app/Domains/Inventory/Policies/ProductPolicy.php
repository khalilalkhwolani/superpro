<?php

namespace App\Domains\Inventory\Policies;

use App\Domains\Inventory\Models\Product;
use App\Domains\HumanResources\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProductPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any products.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-products');
    }

    /**
     * Determine whether the user can view the product.
     */
    public function view(User $user, Product $product): bool
    {
        return $user->hasPermissionTo('view-products');
    }

    /**
     * Determine whether the user can create products.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create-products');
    }

    /**
     * Determine whether the user can update the product.
     */
    public function update(User $user, Product $product): bool
    {
        return $user->hasPermissionTo('update-products');
    }

    /**
     * Determine whether the user can delete the product.
     */
    public function delete(User $user, Product $product): bool
    {
        return $user->hasPermissionTo('delete-products') &&
               !$product->inventory()->exists() && // No inventory records
               !$product->salesInvoiceItems()->exists(); // No sales history
    }

    /**
     * Determine whether the user can manage product variants.
     */
    public function manageVariants(User $user, Product $product): bool
    {
        return $user->hasPermissionTo('manage-product-variants');
    }

    /**
     * Determine whether the user can manage product prices.
     */
    public function managePrices(User $user, Product $product): bool
    {
        return $user->hasPermissionTo('manage-product-prices');
    }

    /**
     * Determine whether the user can manage product images.
     */
    public function manageImages(User $user, Product $product): bool
    {
        return $user->hasPermissionTo('manage-product-images');
    }

    /**
     * Determine whether the user can activate/deactivate the product.
     */
    public function toggleStatus(User $user, Product $product): bool
    {
        return $user->hasPermissionTo('manage-products');
    }

    /**
     * Determine whether the user can view product reports.
     */
    public function viewReports(User $user): bool
    {
        return $user->hasPermissionTo('view-product-reports');
    }

    /**
     * Determine whether the user can import products.
     */
    public function import(User $user): bool
    {
        return $user->hasPermissionTo('import-products');
    }

    /**
     * Determine whether the user can export products.
     */
    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export-products');
    }
}