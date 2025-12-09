<?php

namespace App\Domains\Sales\Services;

use App\Domains\Sales\Models\SalesInvoice;
use App\Domains\Sales\Models\SalesInvoiceItem;
use App\Domains\Sales\Models\CustomerPayment;
use App\Domains\Sales\Events\SalesInvoiceCreated;
use App\Domains\Sales\Events\PaymentReceived;
use App\Domains\Sales\DTOs\SalesInvoiceData;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Barryvdh\DomPDF\Facade\Pdf;

class SalesInvoiceService
{
    /**
     * Get paginated sales invoices with filters.
     */
    public function getSalesInvoices(array $filters = []): LengthAwarePaginator
    {
        // Create more efficient cache key
        $cacheKey = $this->buildCacheKey('sales_invoices', $filters);

        return Cache::tags(['sales_invoices'])->remember($cacheKey, 1800, function () use ($filters) {
            $query = SalesInvoice::with([
                'customer:id,name,email,phone',
                'salesInvoiceItems.product:id,name,sku',
                'salesOrder:id,order_number',
                'branch:id,name',
                'warehouse:id,name',
                'user:id,name'
            ]);

            // Apply filters with indexed columns first for better performance
            if (isset($filters['status'])) {
                $query->where('status', $filters['status']);
            }

            if (isset($filters['branch_id'])) {
                $query->where('branch_id', $filters['branch_id']);
            }

            if (isset($filters['customer_id'])) {
                $query->where('customer_id', $filters['customer_id']);
            }

            if (isset($filters['date_from'])) {
                $query->where('invoice_date', '>=', $filters['date_from']);
            }

            if (isset($filters['date_to'])) {
                $query->where('invoice_date', '<=', $filters['date_to']);
            }

            return $query->orderBy('invoice_date', 'desc')
                        ->paginate($filters['per_page'] ?? 15);
        });
    }

    /**
     * Create a new sales invoice.
     */
    public function createSalesInvoice(array $data): SalesInvoice
    {
        return DB::transaction(function () use ($data) {
            $invoiceData = collect($data)->except('items')->toArray();

            $salesInvoice = SalesInvoice::create($invoiceData);

            // Create invoice items
            if (isset($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $itemData) {
                    $itemData['sales_invoice_id'] = $salesInvoice->id;
                    SalesInvoiceItem::create($itemData);
                }
            }

            // Recalculate totals
            $this->recalculateTotals($salesInvoice);

            // Clear cache more selectively
            Cache::tags(['sales_invoices'])->flush();

            // Fire event for accounting integration
            event(new SalesInvoiceCreated(SalesInvoiceData::fromModel($salesInvoice)));

            return $salesInvoice;
        });
    }

    /**
     * Update an existing sales invoice.
     */
    public function updateSalesInvoice(SalesInvoice $salesInvoice, array $data): SalesInvoice
    {
        return DB::transaction(function () use ($salesInvoice, $data) {
            $invoiceData = collect($data)->except('items')->toArray();
            $salesInvoice->update($invoiceData);

            // Update invoice items if provided
            if (isset($data['items']) && is_array($data['items'])) {
                // Delete existing items
                $salesInvoice->salesInvoiceItems()->delete();

                // Create new items
                foreach ($data['items'] as $itemData) {
                    $itemData['sales_invoice_id'] = $salesInvoice->id;
                    SalesInvoiceItem::create($itemData);
                }
            }

            // Recalculate totals
            $this->recalculateTotals($salesInvoice);

            return $salesInvoice;
        });
    }

    /**
     * Delete a sales invoice.
     */
    public function deleteSalesInvoice(SalesInvoice $salesInvoice): bool
    {
        // Check if invoice has payments
        if ($salesInvoice->customerPayments()->exists()) {
            throw new \Exception('Cannot delete invoice that has payments.');
        }

        return $salesInvoice->delete();
    }

    /**
     * Mark invoice as paid.
     */
    public function markAsPaid(SalesInvoice $salesInvoice): SalesInvoice
    {
        $salesInvoice->update([
            'status' => 'paid',
            'paid_amount' => $salesInvoice->total_amount
        ]);

        return $salesInvoice;
    }

    /**
     * Add payment to invoice.
     */
    public function addPayment(SalesInvoice $salesInvoice, array $paymentData): CustomerPayment
    {
        return DB::transaction(function () use ($salesInvoice, $paymentData) {
            $payment = CustomerPayment::create([
                'customer_id' => $salesInvoice->customer_id,
                'sales_invoice_id' => $salesInvoice->id,
                'payment_date' => $paymentData['payment_date'],
                'amount' => $paymentData['amount'],
                'payment_method' => $paymentData['payment_method'],
                'reference_number' => $paymentData['reference_number'] ?? null,
                'notes' => $paymentData['notes'] ?? null,
                'processed_by' => auth()->id(),
                'branch_id' => $salesInvoice->branch_id,
            ]);

            // Update invoice paid amount
            $totalPaid = $salesInvoice->customerPayments->sum('amount') + $payment->amount;
            $salesInvoice->update(['paid_amount' => $totalPaid]);

            // Update invoice status
            if ($totalPaid >= $salesInvoice->total_amount) {
                $salesInvoice->update(['status' => 'paid']);
            } elseif ($totalPaid > 0) {
                $salesInvoice->update(['status' => 'partially_paid']);
            }

            // Fire payment received event
            event(new PaymentReceived($payment, $salesInvoice));

            return $payment;
        });
    }

    /**
     * Generate PDF for invoice.
     */
    public function generatePdf(SalesInvoice $salesInvoice): array
    {
        $salesInvoice->load(['customer', 'salesInvoiceItems.product', 'salesOrder']);

        $pdf = Pdf::loadView('pdf.sales-invoice', [
            'invoice' => $salesInvoice
        ]);

        $filename = 'invoice_' . $salesInvoice->invoice_number . '.pdf';
        $path = 'invoices/' . $filename;

        // Save PDF to storage
        $pdf->save(storage_path('app/public/' . $path));

        return [
            'filename' => $filename,
            'path' => $path,
            'url' => asset('storage/' . $path)
        ];
    }

    /**
     * Recalculate invoice totals.
     */
    private function recalculateTotals(SalesInvoice $salesInvoice): void
    {
        $subtotal = $salesInvoice->salesInvoiceItems->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });

        $taxAmount = $subtotal * ($salesInvoice->tax_rate / 100);
        $discountAmount = $subtotal * ($salesInvoice->discount_rate / 100);

        $salesInvoice->update([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'discount_amount' => $discountAmount,
            'total_amount' => $subtotal + $taxAmount - $discountAmount,
        ]);
    }

    /**
     * Build an efficient cache key from filters array.
     */
    private function buildCacheKey(string $prefix, array $filters): string
    {
        // Sort filters for consistent cache keys and remove pagination
        $relevantFilters = collect($filters)->except(['page', 'per_page'])->sortKeys();
        return $prefix . ':' . md5($relevantFilters->toJson());
    }
}