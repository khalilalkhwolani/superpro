<?php

namespace App\Domains\Sales\Services;

use App\Domains\Sales\Models\CustomerSegment;
use App\Domains\Sales\Models\CustomerSegmentAssignment;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class CustomerSegmentService
{
    /**
     * Get paginated customer segments with filters.
     */
    public function getCustomerSegments(array $filters = []): LengthAwarePaginator
    {
        $query = CustomerSegment::with(['customers', 'customerSegmentAssignments']);

        // Apply filters
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('description', 'like', '%' . $filters['search'] . '%');
            });
        }

        return $query->orderBy('priority', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Create a new customer segment.
     */
    public function createCustomerSegment(array $data): CustomerSegment
    {
        return CustomerSegment::create($data);
    }

    /**
     * Update an existing customer segment.
     */
    public function updateCustomerSegment(CustomerSegment $customerSegment, array $data): CustomerSegment
    {
        $customerSegment->update($data);
        return $customerSegment;
    }

    /**
     * Delete a customer segment.
     */
    public function deleteCustomerSegment(CustomerSegment $customerSegment): bool
    {
        // Check if segment has customers
        if ($customerSegment->customers()->exists()) {
            throw new \Exception('Cannot delete segment that has assigned customers.');
        }

        return $customerSegment->delete();
    }

    /**
     * Assign customers to segment.
     */
    public function assignCustomersToSegment(CustomerSegment $customerSegment, array $customerIds): void
    {
        DB::transaction(function () use ($customerSegment, $customerIds) {
            foreach ($customerIds as $customerId) {
                // Remove existing assignments for this customer
                CustomerSegmentAssignment::where('customer_id', $customerId)->delete();

                // Create new assignment
                CustomerSegmentAssignment::create([
                    'customer_id' => $customerId,
                    'customer_segment_id' => $customerSegment->id,
                    'assigned_at' => now(),
                    'assigned_by' => auth()->id(),
                ]);
            }
        });
    }

    /**
     * Remove customers from segment.
     */
    public function removeCustomersFromSegment(CustomerSegment $customerSegment, array $customerIds): void
    {
        CustomerSegmentAssignment::where('customer_segment_id', $customerSegment->id)
            ->whereIn('customer_id', $customerIds)
            ->delete();
    }

    /**
     * Get customers in segment.
     */
    public function getCustomersInSegment(CustomerSegment $customerSegment, array $filters = []): Collection
    {
        $query = $customerSegment->customers();

        // Apply filters
        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('email', 'like', '%' . $filters['search'] . '%');
            });
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get segment statistics.
     */
    public function getSegmentStatistics(CustomerSegment $customerSegment): array
    {
        $customers = $customerSegment->customers;
        $customerCount = $customers->count();

        $totalPurchases = $customers->sum(function ($customer) {
            return $customer->salesInvoices->sum(function ($invoice) {
                return $invoice->salesInvoiceItems->sum(function ($item) {
                    return $item->quantity * $item->unit_price;
                });
            });
        });

        $averageOrderValue = $customerCount > 0 ? $totalPurchases / $customerCount : 0;

        return [
            'segment_id' => $customerSegment->id,
            'segment_name' => $customerSegment->name,
            'customer_count' => $customerCount,
            'total_purchases' => $totalPurchases,
            'average_order_value' => $averageOrderValue,
            'active_customers' => $customers->where('status', 'active')->count(),
            'inactive_customers' => $customers->where('status', 'inactive')->count(),
            'dormant_customers' => $customers->where('status', 'dormant')->count(),
        ];
    }

    /**
     * Auto-assign customers to segments based on rules.
     */
    public function autoAssignCustomers(): void
    {
        $segments = CustomerSegment::where('is_active', true)->get();

        foreach ($segments as $segment) {
            $this->applySegmentRules($segment);
        }
    }

    /**
     * Apply segment rules to assign customers.
     */
    private function applySegmentRules(CustomerSegment $segment): void
    {
        // This is a simplified implementation
        // In a real application, you would have more complex rules
        // based on purchase history, frequency, recency, etc.

        $customers = \App\Domains\Sales\Models\Customer::all();

        foreach ($customers as $customer) {
            $shouldAssign = $this->evaluateSegmentRules($segment, $customer);

            if ($shouldAssign) {
                $this->assignCustomersToSegment($segment, [$customer->id]);
            }
        }
    }

    /**
     * Evaluate if customer meets segment criteria.
     */
    private function evaluateSegmentRules(CustomerSegment $segment, $customer): bool
    {
        // Simplified rule evaluation
        // In practice, this would be based on the segment's criteria
        $lifetimeValue = $this->calculateCustomerLifetimeValue($customer);

        switch ($segment->name) {
            case 'VIP':
                return $lifetimeValue > 10000;
            case 'Regular':
                return $lifetimeValue > 1000 && $lifetimeValue <= 10000;
            case 'New':
                return $customer->created_at->diffInDays(now()) < 30;
            default:
                return false;
        }
    }

    /**
     * Calculate customer lifetime value.
     */
    private function calculateCustomerLifetimeValue($customer): float
    {
        return $customer->salesInvoices->sum(function ($invoice) {
            return $invoice->salesInvoiceItems->sum(function ($item) {
                return $item->quantity * $item->unit_price;
            });
        });
    }
}