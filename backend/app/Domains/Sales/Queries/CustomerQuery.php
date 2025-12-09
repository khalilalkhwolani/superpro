<?php

namespace App\Domains\Sales\Queries;

use App\Domains\Sales\Models\Customer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class CustomerQuery
{
    private Builder $query;

    public function __construct()
    {
        $this->query = Customer::query();
    }

    /**
     * Filter by active customers.
     */
    public function active(): self
    {
        $this->query->where('is_active', true);
        return $this;
    }

    /**
     * Filter by customer segment.
     */
    public function inSegment(int $segmentId): self
    {
        $this->query->whereHas('customerSegments', function ($q) use ($segmentId) {
            $q->where('customer_segment_id', $segmentId);
        });
        return $this;
    }

    /**
     * Filter by minimum purchase amount.
     */
    public function withMinPurchase(float $amount): self
    {
        $this->query->whereHas('salesInvoices', function ($q) use ($amount) {
            $q->havingRaw('SUM(grand_total) >= ?', [$amount]);
        }, '>=', 1);
        return $this;
    }

    /**
     * Filter by registration date range.
     */
    public function registeredBetween(string $startDate, string $endDate): self
    {
        $this->query->whereBetween('created_at', [$startDate, $endDate]);
        return $this;
    }

    /**
     * Search by name or email.
     */
    public function search(string $term): self
    {
        $this->query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
              ->orWhere('email', 'like', "%{$term}%")
              ->orWhere('phone', 'like', "%{$term}%");
        });
        return $this;
    }

    /**
     * Order by total purchases.
     */
    public function orderByTotalPurchases(string $direction = 'desc'): self
    {
        $this->query->withSum('salesInvoices', 'grand_total')
                   ->orderBy('sales_invoices_sum_grand_total', $direction);
        return $this;
    }

    /**
     * Get customers with their statistics.
     */
    public function withStatistics(): self
    {
        $this->query->withCount([
            'salesInvoices',
            'salesReturns'
        ])->withSum([
            'salesInvoices' => 'grand_total',
            'salesReturns' => 'total_amount'
        ]);
        return $this;
    }

    /**
     * Execute the query and get results.
     */
    public function get(): Collection
    {
        return $this->query->get();
    }

    /**
     * Execute the query and paginate results.
     */
    public function paginate(int $perPage = 15)
    {
        return $this->query->paginate($perPage);
    }

    /**
     * Get the first result.
     */
    public function first()
    {
        return $this->query->first();
    }

    /**
     * Get the underlying query builder.
     */
    public function getQuery(): Builder
    {
        return $this->query;
    }
}