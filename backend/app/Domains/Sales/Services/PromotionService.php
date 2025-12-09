<?php

namespace App\Domains\Sales\Services;

use App\Domains\Sales\Models\Promotion;
use App\Domains\Sales\Models\PromotionProduct;
use App\Domains\Sales\Models\PromotionCustomer;
use App\Domains\Sales\Models\SalesOrder;
use App\Domains\Sales\Events\PromotionApplied;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class PromotionService
{
    /**
     * Get paginated promotions with filters.
     */
    public function getPromotions(array $filters = []): LengthAwarePaginator
    {
        $query = Promotion::with(['promotionProducts.product', 'promotionCustomers.customer']);

        // Apply filters
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('description', 'like', '%' . $filters['search'] . '%');
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Create a new promotion.
     */
    public function createPromotion(array $data): Promotion
    {
        return DB::transaction(function () use ($data) {
            $promotion = Promotion::create($data);

            // Add products if specified
            if (isset($data['product_ids']) && is_array($data['product_ids'])) {
                foreach ($data['product_ids'] as $productId) {
                    PromotionProduct::create([
                        'promotion_id' => $promotion->id,
                        'product_id' => $productId,
                    ]);
                }
            }

            // Add customers if specified
            if (isset($data['customer_ids']) && is_array($data['customer_ids'])) {
                foreach ($data['customer_ids'] as $customerId) {
                    PromotionCustomer::create([
                        'promotion_id' => $promotion->id,
                        'customer_id' => $customerId,
                    ]);
                }
            }

            return $promotion;
        });
    }

    /**
     * Update an existing promotion.
     */
    public function updatePromotion(Promotion $promotion, array $data): Promotion
    {
        return DB::transaction(function () use ($promotion, $data) {
            $promotion->update($data);

            // Update products if specified
            if (isset($data['product_ids']) && is_array($data['product_ids'])) {
                $promotion->promotionProducts()->delete();
                foreach ($data['product_ids'] as $productId) {
                    PromotionProduct::create([
                        'promotion_id' => $promotion->id,
                        'product_id' => $productId,
                    ]);
                }
            }

            // Update customers if specified
            if (isset($data['customer_ids']) && is_array($data['customer_ids'])) {
                $promotion->promotionCustomers()->delete();
                foreach ($data['customer_ids'] as $customerId) {
                    PromotionCustomer::create([
                        'promotion_id' => $promotion->id,
                        'customer_id' => $customerId,
                    ]);
                }
            }

            return $promotion;
        });
    }

    /**
     * Delete a promotion.
     */
    public function deletePromotion(Promotion $promotion): bool
    {
        // Check if promotion has been used
        if ($promotion->couponUsages()->exists()) {
            throw new \Exception('Cannot delete promotion that has been used.');
        }

        return $promotion->delete();
    }

    /**
     * Deactivate a promotion.
     */
    public function deactivatePromotion(Promotion $promotion): Promotion
    {
        $promotion->update(['is_active' => false]);
        return $promotion;
    }

    /**
     * Apply promotion to order.
     */
    public function applyPromotionToOrder(int $promotionId, int $orderId): array
    {
        $promotion = Promotion::findOrFail($promotionId);
        $order = SalesOrder::findOrFail($orderId);

        if (!$promotion->is_active) {
            throw new \Exception('Promotion is not active.');
        }

        if ($promotion->start_date && now()->isBefore($promotion->start_date)) {
            throw new \Exception('Promotion has not started yet.');
        }

        if ($promotion->end_date && now()->isAfter($promotion->end_date)) {
            throw new \Exception('Promotion has expired.');
        }

        // Check if promotion applies to this order
        if (!$this->validatePromotionForOrder($promotion, $order)) {
            throw new \Exception('Promotion does not apply to this order.');
        }

        $discount = $this->calculatePromotionDiscount($promotion, $order);

        // Apply discount to order
        $order->update([
            'discount_rate' => ($discount / $order->subtotal) * 100,
            'discount_amount' => $discount,
            'total_amount' => $order->subtotal + $order->tax_amount - $discount + ($order->shipping_cost ?? 0),
        ]);

        // Fire event
        event(new PromotionApplied($promotion, $order, $discount));

        return [
            'promotion' => $promotion,
            'order' => $order,
            'discount_amount' => $discount,
        ];
    }

    /**
     * Get promotion usage statistics.
     */
    public function getPromotionUsage(Promotion $promotion): array
    {
        $usageCount = $promotion->couponUsages()->count();
        $totalDiscount = $promotion->couponUsages()->sum('discount_amount');

        return [
            'promotion_id' => $promotion->id,
            'usage_count' => $usageCount,
            'total_discount' => $totalDiscount,
            'average_discount' => $usageCount > 0 ? $totalDiscount / $usageCount : 0,
        ];
    }

    /**
     * Validate if promotion applies to order.
     */
    private function validatePromotionForOrder(Promotion $promotion, SalesOrder $order): bool
    {
        // Check minimum order amount
        if ($promotion->minimum_order_amount && $order->subtotal < $promotion->minimum_order_amount) {
            return false;
        }

        // Check customer eligibility
        if ($promotion->promotionCustomers()->exists()) {
            return $promotion->promotionCustomers()->where('customer_id', $order->customer_id)->exists();
        }

        // Check product eligibility
        if ($promotion->promotionProducts()->exists()) {
            $orderProductIds = $order->salesOrderItems->pluck('product_id');
            $promotionProductIds = $promotion->promotionProducts->pluck('product_id');
            return $orderProductIds->intersect($promotionProductIds)->isNotEmpty();
        }

        return true;
    }

    /**
     * Calculate promotion discount.
     */
    private function calculatePromotionDiscount(Promotion $promotion, SalesOrder $order): float
    {
        $subtotal = $order->subtotal;

        if ($promotion->discount_type === 'percentage') {
            return $subtotal * ($promotion->discount_value / 100);
        } elseif ($promotion->discount_type === 'fixed') {
            return min($promotion->discount_value, $subtotal);
        }

        return 0;
    }
}