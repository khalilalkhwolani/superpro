<?php

namespace App\Domains\Sales\Queries;

use App\Domains\Sales\Models\SalesInvoice;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class SalesQuery
{
    private Builder $query;

    public function __construct()
    {
        $this->query = SalesInvoice::query();
    }

    /**
     * Filter by date range.
     */
    public function betweenDates(string $startDate, string $endDate): self
    {
        $this->query->whereBetween('invoice_date', [$startDate, $endDate]);
        return $this;
    }

    /**
     * Filter by customer.
     */
    public function forCustomer(int $customerId): self
    {
        $this->query->where('customer_id', $customerId);
        return $this;
    }

    /**
     * Filter by status.
     */
    public function withStatus(string $status): self
    {
        $this->query->where('status', $status);
        return $this;
    }

    /**
     * Filter by minimum amount.
     */
    public function withMinAmount(float $amount): self
    {
        $this->query->where('grand_total', '>=', $amount);
        return $this;
    }

    /**
     * Include related data.
     */
    public function withRelations(): self
    {
        $this->query->with(['customer', 'salesInvoiceItems.product', 'user']);
        return $this;
    }

    /**
     * Get sales summary.
     */
    public function getSummary(): array
    {
        $result = $this->query
            ->selectRaw('
                COUNT(*) as total_invoices,
                SUM(grand_total) as total_amount,
                AVG(grand_total) as average_amount,
                MIN(grand_total) as min_amount,
                MAX(grand_total) as max_amount
            ')
            ->first();

        return [
            'total_invoices' => $result->total_invoices ?? 0,
            'total_amount' => $result->total_amount ?? 0,
            'average_amount' => $result->average_amount ?? 0,
            'min_amount' => $result->min_amount ?? 0,
            'max_amount' => $result->max_amount ?? 0,
        ];
    }

    /**
     * Group by period.
     */
    public function groupByPeriod(string $period = 'month'): self
    {
        $format = match($period) {
            'day' => '%Y-%m-%d',
            'month' => '%Y-%m',
            'year' => '%Y',
            default => '%Y-%m'
        };

        $this->query
            ->selectRaw("DATE_FORMAT(invoice_date, '{$format}') as period")
            ->selectRaw('COUNT(*) as invoices_count, SUM(grand_total) as total_amount')
            ->groupBy('period')
            ->orderBy('period');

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