<?php

namespace App\Domains\Sales\Policies;

use App\Domains\Sales\Models\Coupon;
use App\Domains\HumanResources\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CouponPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any coupons.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-coupons');
    }

    /**
     * Determine whether the user can view the coupon.
     */
    public function view(User $user, Coupon $coupon): bool
    {
        return $user->hasPermissionTo('view-coupons');
    }

    /**
     * Determine whether the user can create coupons.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create-coupons');
    }

    /**
     * Determine whether the user can update the coupon.
     */
    public function update(User $user, Coupon $coupon): bool
    {
        return $user->hasPermissionTo('update-coupons');
    }

    /**
     * Determine whether the user can delete the coupon.
     */
    public function delete(User $user, Coupon $coupon): bool
    {
        return $user->hasPermissionTo('delete-coupons') &&
               $coupon->couponUsages()->doesntExist();
    }

    /**
     * Determine whether the user can activate/deactivate the coupon.
     */
    public function toggle(User $user, Coupon $coupon): bool
    {
        return $user->hasPermissionTo('manage-coupons');
    }

    /**
     * Determine whether the user can view coupon statistics.
     */
    public function viewStatistics(User $user): bool
    {
        return $user->hasPermissionTo('view-coupon-reports');
    }

    /**
     * Determine whether the user can redeem the coupon.
     */
    public function redeem(User $user, Coupon $coupon): bool
    {
        return $coupon->is_active &&
               (!$coupon->expires_at || $coupon->expires_at->isFuture()) &&
               (!$coupon->usage_limit || $coupon->used_count < $coupon->usage_limit);
    }
}