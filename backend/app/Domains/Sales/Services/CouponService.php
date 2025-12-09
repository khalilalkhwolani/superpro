<?php

namespace App\Domains\Sales\Services;

use App\Domains\Sales\Models\Coupon;
use App\Domains\Sales\Models\CouponUsage;
use App\Domains\Sales\Events\CouponRedeemed;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CouponService
{
    /**
     * Get paginated coupons with filters.
     */
    public function getCoupons(array $filters = []): LengthAwarePaginator
    {
        $query = Coupon::with(['couponUsages']);

        // Apply filters
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('code', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('description', 'like', '%' . $filters['search'] . '%');
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Create a new coupon.
     */
    public function createCoupon(array $data): Coupon
    {
        // Generate unique code if not provided
        if (!isset($data['code']) || empty($data['code'])) {
            $data['code'] = $this->generateUniqueCode();
        }

        return Coupon::create($data);
    }

    /**
     * Update an existing coupon.
     */
    public function updateCoupon(Coupon $coupon, array $data): Coupon
    {
        $coupon->update($data);
        return $coupon;
    }

    /**
     * Delete a coupon.
     */
    public function deleteCoupon(Coupon $coupon): bool
    {
        // Check if coupon has been used
        if ($coupon->couponUsages()->exists()) {
            throw new \Exception('Cannot delete coupon that has been used.');
        }

        return $coupon->delete();
    }

    /**
     * Validate a coupon.
     */
    public function validateCoupon(string $code, int $customerId, float $orderAmount): array
    {
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            return [
                'valid' => false,
                'message' => 'Coupon not found.'
            ];
        }

        if (!$coupon->is_active) {
            return [
                'valid' => false,
                'message' => 'Coupon is not active.'
            ];
        }

        if ($coupon->expiry_date && now()->isAfter($coupon->expiry_date)) {
            return [
                'valid' => false,
                'message' => 'Coupon has expired.'
            ];
        }

        if ($coupon->usage_limit && $coupon->usage_count >= $coupon->usage_limit) {
            return [
                'valid' => false,
                'message' => 'Coupon usage limit exceeded.'
            ];
        }

        if ($coupon->minimum_order_amount && $orderAmount < $coupon->minimum_order_amount) {
            return [
                'valid' => false,
                'message' => 'Order amount does not meet minimum requirement.'
            ];
        }

        // Check if customer has already used this coupon
        if ($coupon->usage_per_customer && $coupon->usage_per_customer > 0) {
            $customerUsage = $coupon->couponUsages()->where('customer_id', $customerId)->count();
            if ($customerUsage >= $coupon->usage_per_customer) {
                return [
                    'valid' => false,
                    'message' => 'You have already used this coupon the maximum allowed times.'
                ];
            }
        }

        $discount = $this->calculateDiscount($coupon, $orderAmount);

        return [
            'valid' => true,
            'message' => 'Coupon is valid.',
            'discount' => $discount,
            'coupon' => $coupon
        ];
    }

    /**
     * Redeem a coupon.
     */
    public function redeemCoupon(array $data): array
    {
        $validation = $this->validateCoupon($data['code'], $data['customer_id'], $data['order_amount']);

        if (!$validation['valid']) {
            throw new \Exception($validation['message']);
        }

        $coupon = $validation['coupon'];

        return DB::transaction(function () use ($coupon, $data, $validation) {
            // Create coupon usage record
            $usage = CouponUsage::create([
                'coupon_id' => $coupon->id,
                'customer_id' => $data['customer_id'],
                'order_id' => $data['order_id'] ?? null,
                'discount_amount' => $validation['discount'],
                'used_at' => now(),
            ]);

            // Update coupon usage count
            $coupon->increment('usage_count');

            // Fire event
            event(new CouponRedeemed($coupon, $usage, $data['customer_id']));

            return [
                'coupon' => $coupon,
                'usage' => $usage,
                'discount' => $validation['discount']
            ];
        });
    }

    /**
     * Get coupon usage statistics.
     */
    public function getCouponUsage(Coupon $coupon): array
    {
        $usageCount = $coupon->couponUsages()->count();
        $totalDiscount = $coupon->couponUsages()->sum('discount_amount');

        return [
            'coupon_id' => $coupon->id,
            'usage_count' => $usageCount,
            'total_discount' => $totalDiscount,
            'average_discount' => $usageCount > 0 ? $totalDiscount / $usageCount : 0,
            'unique_customers' => $coupon->couponUsages()->distinct('customer_id')->count(),
        ];
    }

    /**
     * Generate unique coupon code.
     */
    private function generateUniqueCode(int $length = 8): string
    {
        do {
            $code = strtoupper(Str::random($length));
        } while (Coupon::where('code', $code)->exists());

        return $code;
    }

    /**
     * Calculate discount amount.
     */
    private function calculateDiscount(Coupon $coupon, float $orderAmount): float
    {
        if ($coupon->discount_type === 'percentage') {
            $discount = $orderAmount * ($coupon->discount_value / 100);
        } elseif ($coupon->discount_type === 'fixed') {
            $discount = min($coupon->discount_value, $orderAmount);
        } else {
            $discount = 0;
        }

        // Apply maximum discount limit if set
        if ($coupon->maximum_discount_amount && $discount > $coupon->maximum_discount_amount) {
            $discount = $coupon->maximum_discount_amount;
        }

        return $discount;
    }
}