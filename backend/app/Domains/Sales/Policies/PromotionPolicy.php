<?php

namespace App\Domains\Sales\Policies;

use App\Domains\Sales\Models\Promotion;
use App\Domains\HumanResources\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PromotionPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any promotions.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-promotions');
    }

    /**
     * Determine whether the user can view the promotion.
     */
    public function view(User $user, Promotion $promotion): bool
    {
        return $user->hasPermissionTo('view-promotions');
    }

    /**
     * Determine whether the user can create promotions.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create-promotions');
    }

    /**
     * Determine whether the user can update the promotion.
     */
    public function update(User $user, Promotion $promotion): bool
    {
        return $user->hasPermissionTo('update-promotions');
    }

    /**
     * Determine whether the user can delete the promotion.
     */
    public function delete(User $user, Promotion $promotion): bool
    {
        return $user->hasPermissionTo('delete-promotions') &&
               !$promotion->promotionCustomers()->exists();
    }

    /**
     * Determine whether the user can activate/deactivate the promotion.
     */
    public function toggle(User $user, Promotion $promotion): bool
    {
        return $user->hasPermissionTo('manage-promotions');
    }

    /**
     * Determine whether the user can view promotion statistics.
     */
    public function viewStatistics(User $user): bool
    {
        return $user->hasPermissionTo('view-promotion-reports');
    }
}