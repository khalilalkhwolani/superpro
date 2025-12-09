<?php

namespace App\Domains\Inventory\Policies;

use App\Domains\Inventory\Models\Inventory;
use App\Domains\HumanResources\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class InventoryPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any inventory items.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-inventory');
    }

    /**
     * Determine whether the user can view the inventory item.
     */
    public function view(User $user, Inventory $inventory): bool
    {
        return $user->hasPermissionTo('view-inventory');
    }

    /**
     * Determine whether the user can create inventory items.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('manage-inventory');
    }

    /**
     * Determine whether the user can update the inventory item.
     */
    public function update(User $user, Inventory $inventory): bool
    {
        return $user->hasPermissionTo('manage-inventory');
    }

    /**
     * Determine whether the user can delete the inventory item.
     */
    public function delete(User $user, Inventory $inventory): bool
    {
        return $user->hasPermissionTo('manage-inventory') &&
               $inventory->quantity == 0; // Only allow deletion if no stock
    }

    /**
     * Determine whether the user can adjust inventory.
     */
    public function adjust(User $user, Inventory $inventory): bool
    {
        return $user->hasPermissionTo('adjust-inventory');
    }

    /**
     * Determine whether the user can transfer inventory.
     */
    public function transfer(User $user, Inventory $inventory): bool
    {
        return $user->hasPermissionTo('transfer-inventory');
    }

    /**
     * Determine whether the user can view inventory reports.
     */
    public function viewReports(User $user): bool
    {
        return $user->hasPermissionTo('view-inventory-reports');
    }

    /**
     * Determine whether the user can perform stocktake.
     */
    public function stocktake(User $user): bool
    {
        return $user->hasPermissionTo('perform-stocktake');
    }

    /**
     * Determine whether the user can manage inventory settings.
     */
    public function manageSettings(User $user): bool
    {
        return $user->hasPermissionTo('manage-inventory-settings');
    }
}