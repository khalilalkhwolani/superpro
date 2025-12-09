<?php

namespace App\Domains\Sales\Queries;

use App\Domains\Sales\Models\Promotion;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class PromotionQuery
{
    private Builder $query;

    public function __construct()
    {
        $this->query = Promotion::query();
    }

    /**
     * Filter by active promotions.
     */
    public function active(): self
    {
        $this->query->where('is_active', true)
                   ->where(function ($q) {
                       $q->whereNull('expires_at')
                         ->orWhere('expires_at', '>', now());
                   });
        return $this;
    }

    /**
     * Filter by promotion type.
     */
    public function ofType(string $type): self
    {
        $this->query->where('type', $type);
        return $this;
    }

    /**
     * Filter by minimum order amount.
     */
    public function forMinOrder(float $amount): self
    {
        $this->query->where('minimum_order_amount', '<=', $amount);
        return $this;
    }

    /**
     * Include usage statistics.
     */
    public function withUsageStats(): self
    {
        $this->query->withCount('promotionCustomers')
                   ->withSum('promotionCustomers', 'discount_amount');
        return $this;
    }

    /**
     * Order by usage.
     */
    public function orderByUsage(string $direction = 'desc'): self
    {
        $this->query->orderBy('usage_count', $direction);
        return $this;
    }

    /**
     * Search by name or code.
     */
    public function search(string $term): self
    {
        $this->query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
              ->orWhere('code', 'like', "%{$term}%")
              ->orWhere('description', 'like', "%{$term}%");
        });
        return $this;
    }

    /**
     * Get promotions applicable to a customer.
     */
    public function applicableToCustomer(int $customerId, float $orderTotal = 0): self
    {
        $this->active()->where(function ($q) use ($orderTotal) {
            $q->whereNull('minimum_order_amount')
              ->orWhere('minimum_order_amount', '<=', $orderTotal);
        });

        // Exclude promotions already used by this customer if usage is limited
        $this->query->where(function ($q) use ($customerId) {
            $q->where('usage_limit_per_customer', 0)
              ->orWhereDoesntHave('promotionCustomers', function ($subQ) use ($customerId) {
                  $subQ->where('customer_id', $customerId);
              });
        });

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