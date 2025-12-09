<?php

namespace App\Domains\Sales\Services;

use App\Domains\Sales\Models\CustomerPayment;
use App\Domains\Sales\Models\SalesInvoice;
use App\Domains\Sales\Events\PaymentReceived;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class CustomerPaymentService
{
    /**
     * Get paginated customer payments with filters.
     */
    public function getCustomerPayments(array $filters = []): LengthAwarePaginator
    {
        $query = CustomerPayment::with(['customer', 'salesInvoice']);

        // Apply filters
        if (isset($filters['customer_id'])) {
            $query->where('customer_id', $filters['customer_id']);
        }

        if (isset($filters['sales_invoice_id'])) {
            $query->where('sales_invoice_id', $filters['sales_invoice_id']);
        }

        if (isset($filters['payment_method'])) {
            $query->where('payment_method', $filters['payment_method']);
        }

        if (isset($filters['date_from'])) {
            $query->where('payment_date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('payment_date', '<=', $filters['date_to']);
        }

        return $query->orderBy('payment_date', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Create a new customer payment.
     */
    public function createCustomerPayment(array $data): CustomerPayment
    {
        return DB::transaction(function () use ($data) {
            $payment = CustomerPayment::create($data);

            // Update invoice paid amount if linked to invoice
            if (isset($data['sales_invoice_id'])) {
                $this->updateInvoicePaymentStatus($data['sales_invoice_id']);
            }

            // Fire payment received event
            event(new PaymentReceived($payment, $payment->salesInvoice ?? null));

            return $payment;
        });
    }

    /**
     * Update an existing customer payment.
     */
    public function updateCustomerPayment(CustomerPayment $customerPayment, array $data): CustomerPayment
    {
        return DB::transaction(function () use ($customerPayment, $data) {
            $oldInvoiceId = $customerPayment->sales_invoice_id;
            $customerPayment->update($data);

            // Update payment status for old and new invoices
            if ($oldInvoiceId && $oldInvoiceId !== $data['sales_invoice_id'] ?? null) {
                $this->updateInvoicePaymentStatus($oldInvoiceId);
            }
            if (isset($data['sales_invoice_id'])) {
                $this->updateInvoicePaymentStatus($data['sales_invoice_id']);
            }

            return $customerPayment;
        });
    }

    /**
     * Delete a customer payment.
     */
    public function deleteCustomerPayment(CustomerPayment $customerPayment): bool
    {
        return DB::transaction(function () use ($customerPayment) {
            $invoiceId = $customerPayment->sales_invoice_id;

            $result = $customerPayment->delete();

            // Update invoice payment status
            if ($invoiceId) {
                $this->updateInvoicePaymentStatus($invoiceId);
            }

            return $result;
        });
    }

    /**
     * Process payment for a specific invoice.
     */
    public function processPaymentForInvoice(array $data): CustomerPayment
    {
        $invoice = SalesInvoice::findOrFail($data['sales_invoice_id']);

        // Check if payment amount is valid
        $remainingAmount = $invoice->total_amount - $invoice->paid_amount;
        if ($data['amount'] > $remainingAmount) {
            throw new \Exception('Payment amount exceeds remaining invoice balance.');
        }

        $paymentData = array_merge($data, [
            'customer_id' => $invoice->customer_id,
            'processed_by' => auth()->id(),
            'branch_id' => $invoice->branch_id,
        ]);

        return $this->createCustomerPayment($paymentData);
    }

    /**
     * Get payments by customer.
     */
    public function getPaymentsByCustomer(int $customerId, array $filters = []): Collection
    {
        $query = CustomerPayment::where('customer_id', $customerId)
            ->with(['salesInvoice'])
            ->orderBy('payment_date', 'desc');

        // Apply date filters
        if (isset($filters['date_from'])) {
            $query->where('payment_date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('payment_date', '<=', $filters['date_to']);
        }

        return $query->get();
    }

    /**
     * Get payments by invoice.
     */
    public function getPaymentsByInvoice(int $invoiceId): Collection
    {
        return CustomerPayment::where('sales_invoice_id', $invoiceId)
            ->orderBy('payment_date', 'desc')
            ->get();
    }

    /**
     * Get total payments for a customer within date range.
     */
    public function getTotalPaymentsByCustomer(int $customerId, string $startDate, string $endDate): float
    {
        return CustomerPayment::where('customer_id', $customerId)
            ->whereBetween('payment_date', [$startDate, $endDate])
            ->sum('amount');
    }

    /**
     * Update invoice payment status.
     */
    private function updateInvoicePaymentStatus(int $invoiceId): void
    {
        $invoice = SalesInvoice::find($invoiceId);
        if (!$invoice) return;

        $totalPaid = $invoice->customerPayments()->sum('amount');
        $invoice->update(['paid_amount' => $totalPaid]);

        // Update status based on payment
        if ($totalPaid == 0) {
            $invoice->update(['status' => 'pending']);
        } elseif ($totalPaid >= $invoice->total_amount) {
            $invoice->update(['status' => 'paid']);
        } else {
            $invoice->update(['status' => 'partially_paid']);
        }
    }
}