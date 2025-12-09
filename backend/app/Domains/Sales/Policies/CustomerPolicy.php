<?php

namespace App\Domains\Sales\Policies;

use App\Domains\Sales\Models\Customer;
use App\Domains\HumanResources\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CustomerPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any customers.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-customers');
    }

    /**
     * Determine whether the user can view the customer.
     */
    public function view(User $user, Customer $customer): bool
    {
        return $user->hasPermissionTo('view-customers');
    }

    /**
     * Determine whether the user can create customers.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create-customers');
    }

    /**
     * Determine whether the user can update the customer.
     */
    public function update(User $user, Customer $customer): bool
    {
        return $user->hasPermissionTo('update-customers');
    }

    /**
     * Determine whether the user can delete the customer.
     */
    public function delete(User $user, Customer $customer): bool
    {
        return $user->hasPermissionTo('delete-customers') &&
               !$customer->salesInvoices()->exists(); // Can't delete if has invoices
    }

    /**
     * Determine whether the user can restore the customer.
     */
    public function restore(User $user, Customer $customer): bool
    {
        return $user->hasPermissionTo('manage-customers');
    }

    /**
     * Determine whether the user can permanently delete the customer.
     */
    public function forceDelete(User $user, Customer $customer): bool
    {
        return $user->hasPermissionTo('manage-customers');
    }

    /**
     * Determine whether the user can view customer statistics.
     */
    public function viewStatistics(User $user): bool
    {
        return $user->hasPermissionTo('view-customer-reports');
    }

    /**
     * Determine whether the user can manage customer segments.
     */
    public function manageSegments(User $user): bool
    {
        return $user->hasPermissionTo('manage-customer-segments');
    }
}