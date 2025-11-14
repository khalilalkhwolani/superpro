<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;

class PromotionsAndLoyaltyService
{
    // Award loyalty points to customer
    public function awardLoyaltyPoints(int $customerId, float $amount)
    {
        $customer = Customer::findOrFail($customerId);
        $points = (int) ($amount / 10); // 1 point per 10 currency units, adjust as needed

        $customer->increment('loyalty_points', $points);
    }

    // Redeem loyalty points
    public function redeemPoints(int $customerId, int $points): float
    {
        $customer = Customer::findOrFail($customerId);

        if ($customer->loyalty_points < $points) {
            abort(422, 'Insufficient loyalty points');
        }

        $discount = $points * 1; // 1 currency unit per point, adjust as needed

        $customer->decrement('loyalty_points', $points);

        return $discount;
    }

    // Validate and apply coupon
    public function validateCoupon(string $code, float $total): ?Coupon
    {
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon || !$coupon->isValid($total)) {
            return null;
        }

        return $coupon;
    }

    // Apply coupon discount
    public function applyCoupon(Coupon $coupon, float $total): float
    {
        $discount = $coupon->calculateDiscount($total);

        // Increment used count
        $coupon->increment('used_count');

        return $discount;
    }
}