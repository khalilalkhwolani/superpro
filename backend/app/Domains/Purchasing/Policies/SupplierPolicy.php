<?php

namespace App\Domains\Purchasing\Policies;

use App\Models\User;
use App\Domains\Purchasing\Models\Supplier;
use Illuminate\Auth\Access\HandlesAuthorization;

class SupplierPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any suppliers.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view_suppliers');
    }

    /**
     * Determine whether the user can view the supplier.
     */
    public function view(User $user, Supplier $supplier): bool
    {
        return $user->hasPermissionTo('view_suppliers');
    }

    /**
     * Determine whether the user can create suppliers.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create_suppliers');
    }

    /**
     * Determine whether the user can update the supplier.
     */
    public function update(User $user, Supplier $supplier): bool
    {
        return $user->hasPermissionTo('update_suppliers');
    }

    /**
     * Determine whether the user can delete the supplier.
     */
    public function delete(User $user, Supplier $supplier): bool
    {
        return $user->hasPermissionTo('delete_suppliers') &&
               $supplier->purchaseOrders()->count() === 0; // Can't delete if has orders
    }

    /**
     * Determine whether the user can restore the supplier.
     */
    public function restore(User $user, Supplier $supplier): bool
    {
        return $user->hasPermissionTo('restore_suppliers');
    }

    /**
     * Determine whether the user can permanently delete the supplier.
     */
    public function forceDelete(User $user, Supplier $supplier): bool
    {
        return $user->hasPermissionTo('force_delete_suppliers');
    }

    /**
     * Determine whether the user can manage supplier contacts.
     */
    public function manageContacts(User $user, Supplier $supplier): bool
    {
        return $user->hasPermissionTo('manage_supplier_contacts');
    }

    /**
     * Determine whether the user can manage supplier products.
     */
    public function manageProducts(User $user, Supplier $supplier): bool
    {
        return $user->hasPermissionTo('manage_supplier_products');
    }

    /**
     * Determine whether the user can view supplier reports.
     */
    public function viewReports(User $user): bool
    {
        return $user->hasPermissionTo('view_supplier_reports');
    }

    /**
     * Determine whether the user can export supplier data.
     */
    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export_suppliers');
    }
}