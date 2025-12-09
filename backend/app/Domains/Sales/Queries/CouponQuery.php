<?php

namespace App\Domains\Sales\Queries;

use App\Domains\Sales\Models\Coupon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class CouponQuery
{
    private Builder $query;

    public function __construct()
    {
        $this->query = Coupon::query();
    }

    /**
     * Filter by valid (not expired, not used up) coupons.
     */
    public function valid(): self
    {
        $this->query->where('is_active', true)
                   ->where(function ($q) {
                       $q->whereNull('expires_at')
                         ->orWhere('expires_at', '>', now());
                   })
                   ->where(function ($q) {
                       $q->where('usage_limit', 0)
                         ->orWhereColumn('used_count', '<', 'usage_limit');
                   });
        return $this;
    }

    /**
     * Filter by campaign.
     */
    public function forCampaign(int $campaignId): self
    {
        $this->query->where('campaign_id', $campaignId);
        return $this;
    }

    /**
     * Filter by discount type.
     */
    public function ofType(string $type): self
    {
        $this->query->where('discount_type', $type);
        return $this;
    }

    /**
     * Find by code.
     */
    public function byCode(string $code): self
    {
        $this->query->where('code', $code);
        return $this;
    }

    /**
     * Check if coupon is applicable to order.
     */
    public function applicableToOrder(float $orderTotal, int $customerId = null): self
    {
        $this->valid()->where(function ($q) use ($orderTotal) {
            $q->whereNull('minimum_purchase')
              ->orWhere('minimum_purchase', '<=', $orderTotal);
        });

        if ($customerId) {
            $this->query->where(function ($q) use ($customerId) {
                $q->where('usage_limit_per_customer', 0)
                  ->orWhereDoesntHave('couponUsages', function ($subQ) use ($customerId) {
                      $subQ->where('customer_id', $customerId);
                  });
            });
        }

        return $this;
    }

    /**
     * Include usage statistics.
     */
    public function withUsageStats(): self
    {
        $this->query->withCount('couponUsages')
                   ->withSum('couponUsages', 'discount_amount');
        return $this;
    }

    /**
     * Order by usage.
     */
    public function orderByUsage(string $direction = 'desc'): self
    {
        $this->query->orderBy('used_count', $direction);
        return $this;
    }

    /**
     * Search by code or description.
     */
    public function search(string $term): self
    {
        $this->query->where(function ($q) use ($term) {
            $q->where('code', 'like', "%{$term}%")
              ->orWhere('description', 'like', "%{$term}%");
        });
        return $this;
    }

    /**
     * Get expired coupons.
     */
    public function expired(): self
    {
        $this->query->where('expires_at', '<', now());
        return $this;
    }

    /**
     * Get used up coupons.
     */
    public function usedUp(): self
    {
        $this->query->whereColumn('used_count', '>=', 'usage_limit')
                   ->where('usage_limit', '>', 0);
        return $this;
    }

    /**
     * Execute the query.
     */
    public function get(): Collection
    {
        return $this->query->get();
    }

    /**
     * Get first result.
     */
    public function first()
    {
        return $this->query->first();
    }

    /**
     * Paginate results.
     */
    public function paginate(int $perPage = 15)
    {
        return $this->query->paginate($perPage);
    }

    /**
     * Get the query builder.
     */
    public function getQuery(): Builder
    {
        return $this->query;
    }
}