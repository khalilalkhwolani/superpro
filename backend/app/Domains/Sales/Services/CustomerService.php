<?php

namespace App\Domains\Sales\Services;

use App\Domains\Sales\Models\Customer;
use App\Domains\Sales\Models\CustomerSegment;
use App\Domains\Sales\Models\CustomerSegmentAssignment;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class CustomerService
{
    /**
     * Get paginated customers with filters.
     */
    public function getCustomers(array $filters = []): LengthAwarePaginator
    {
        $query = Customer::with(['customerSegments', 'salesInvoices']);

        // Apply filters
        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('email', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('phone', 'like', '%' . $filters['search'] . '%');
            });
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['segment_id'])) {
            $query->whereHas('customerSegments', function ($q) use ($filters) {
                $q->where('customer_segments.id', $filters['segment_id']);
            });
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Create a new customer.
     */
    public function createCustomer(array $data): Customer
    {
        return DB::transaction(function () use ($data) {
            $customer = Customer::create($data);

            // Assign to default segment if specified
            if (isset($data['segment_ids']) && is_array($data['segment_ids'])) {
                $this->assignToSegments($customer, $data['segment_ids']);
            }

            return $customer;
        });
    }

    /**
     * Update an existing customer.
     */
    public function updateCustomer(Customer $customer, array $data): Customer
    {
        return DB::transaction(function () use ($customer, $data) {
            $customer->update($data);

            // Update segments if provided
            if (isset($data['segment_ids']) && is_array($data['segment_ids'])) {
                $this->assignToSegments($customer, $data['segment_ids']);
            }

            return $customer;
        });
    }

    /**
     * Delete a customer.
     */
    public function deleteCustomer(Customer $customer): bool
    {
        // Check if customer has active sales
        if ($customer->salesInvoices()->where('status', '!=', 'cancelled')->exists()) {
            throw new \Exception('Cannot delete customer with active sales invoices.');
        }

        return $customer->delete();
    }

    /**
     * Assign customer to segments.
     */
    public function assignToSegments(Customer $customer, array $segmentIds): void
    {
        // Remove existing assignments
        $customer->customerSegmentAssignments()->delete();

        // Create new assignments
        foreach ($segmentIds as $segmentId) {
            CustomerSegmentAssignment::create([
                'customer_id' => $customer->id,
                'customer_segment_id' => $segmentId,
                'assigned_at' => now(),
                'assigned_by' => auth()->id(),
            ]);
        }
    }

    /**
     * Get customer sales history.
     */
    public function getCustomerSalesHistory(Customer $customer): array
    {
        $invoices = $customer->salesInvoices()->with('salesInvoiceItems')->get();

        $totalPurchases = $invoices->sum(function ($invoice) {
            return $invoice->salesInvoiceItems->sum(function ($item) {
                return $item->quantity * $item->unit_price;
            });
        });

        $totalInvoices = $invoices->count();
        $paidInvoices = $invoices->where('status', 'paid')->count();
        $outstandingAmount = $invoices->where('status', '!=', 'paid')->sum(function ($invoice) {
            return $invoice->salesInvoiceItems->sum(function ($item) {
                return $item->quantity * $item->unit_price;
            });
        });

        return [
            'total_purchases' => $totalPurchases,
            'total_invoices' => $totalInvoices,
            'paid_invoices' => $paidInvoices,
            'outstanding_amount' => $outstandingAmount,
            'average_order_value' => $totalInvoices > 0 ? $totalPurchases / $totalInvoices : 0,
            'last_purchase_date' => $invoices->max('invoice_date')?->format('Y-m-d'),
            'first_purchase_date' => $invoices->min('invoice_date')?->format('Y-m-d'),
        ];
    }

    /**
     * Get customer lifetime value.
     */
    public function getCustomerLifetimeValue(Customer $customer): float
    {
        return $customer->salesInvoices()
            ->where('status', 'paid')
            ->with('salesInvoiceItems')
            ->get()
            ->sum(function ($invoice) {
                return $invoice->salesInvoiceItems->sum(function ($item) {
                    return $item->quantity * $item->unit_price;
                });
            });
    }

    /**
     * Update customer status based on activity.
     */
    public function updateCustomerStatus(Customer $customer): void
    {
        $lastPurchase = $customer->salesInvoices()
            ->where('status', 'paid')
            ->latest('invoice_date')
            ->first();

        if (!$lastPurchase) {
            $customer->update(['status' => 'inactive']);
            return;
        }

        $daysSinceLastPurchase = now()->diffInDays($lastPurchase->invoice_date);

        if ($daysSinceLastPurchase <= 90) {
            $customer->update(['status' => 'active']);
        } elseif ($daysSinceLastPurchase <= 365) {
            $customer->update(['status' => 'inactive']);
        } else {
            $customer->update(['status' => 'dormant']);
        }
    }
}