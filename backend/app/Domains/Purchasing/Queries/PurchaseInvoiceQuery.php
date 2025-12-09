<?php

namespace App\Domains\Purchasing\Queries;

use App\Domains\Purchasing\Models\PurchaseInvoice;
use Illuminate\Support\Collection;

class PurchaseInvoiceQuery
{
    public function getPurchaseInvoicesReport(array $filters = []): Collection
    {
        $query = PurchaseInvoice::with([
            'supplier',
            'purchaseInvoiceItems.product',
            'purchaseOrder',
            'user'
        ]);

        // Apply filters
        if (isset($filters['supplier_id'])) {
            $query->where('supplier_id', $filters['supplier_id']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['date_from'])) {
            $query->where('invoice_date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('invoice_date', '<=', $filters['date_to']);
        }

        if (isset($filters['branch_id'])) {
            $query->where('branch_id', $filters['branch_id']);
        }

        return $query->get()->map(function ($invoice) {
            $subtotal = $invoice->purchaseInvoiceItems->sum(function ($item) {
                return $item->quantity * $item->unit_price;
            });

            $taxAmount = $subtotal * ($invoice->tax_rate / 100);
            $discountAmount = $subtotal * ($invoice->discount_rate / 100);
            $totalAmount = $subtotal + $taxAmount - $discountAmount;

            return [
                'id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'invoice_date' => $invoice->invoice_date->format('Y-m-d'),
                'due_date' => $invoice->due_date->format('Y-m-d'),
                'status' => $invoice->status,
                'supplier' => $invoice->supplier ? [
                    'id' => $invoice->supplier->id,
                    'name' => $invoice->supplier->name,
                    'code' => $invoice->supplier->code,
                ] : null,
                'purchase_order' => $invoice->purchaseOrder ? [
                    'id' => $invoice->purchaseOrder->id,
                    'order_number' => $invoice->purchaseOrder->order_number,
                ] : null,
                'financials' => [
                    'subtotal' => $subtotal,
                    'tax_rate' => $invoice->tax_rate,
                    'tax_amount' => $taxAmount,
                    'discount_rate' => $invoice->discount_rate,
                    'discount_amount' => $discountAmount,
                    'total_amount' => $totalAmount,
                ],
                'payment_info' => [
                    'payment_terms' => $invoice->payment_terms,
                    'paid_amount' => $invoice->paid_amount,
                    'remaining_amount' => $totalAmount - $invoice->paid_amount,
                    'payment_status' => $this->getPaymentStatus($totalAmount, $invoice->paid_amount),
                ],
                'items_count' => $invoice->purchaseInvoiceItems->count(),
                'branch_id' => $invoice->branch_id,
                'notes' => $invoice->notes,
                'created_by' => $invoice->user ? $invoice->user->name : null,
                'aging_days' => now()->diffInDays($invoice->due_date),
                'is_overdue' => now()->isAfter($invoice->due_date) && $invoice->status !== 'paid',
            ];
        });
    }

    public function getOverdueInvoices(): Collection
    {
        return PurchaseInvoice::where('status', '!=', 'paid')
            ->where('due_date', '<', now())
            ->with(['supplier'])
            ->get()
            ->map(function ($invoice) {
                $subtotal = $invoice->purchaseInvoiceItems->sum(function ($item) {
                    return $item->quantity * $item->unit_price;
                });
                $taxAmount = $subtotal * ($invoice->tax_rate / 100);
                $discountAmount = $subtotal * ($invoice->discount_rate / 100);
                $totalAmount = $subtotal + $taxAmount - $discountAmount;

                return [
                    'id' => $invoice->id,
                    'invoice_number' => $invoice->invoice_number,
                    'supplier_name' => $invoice->supplier->name,
                    'invoice_date' => $invoice->invoice_date->format('Y-m-d'),
                    'due_date' => $invoice->due_date->format('Y-m-d'),
                    'days_overdue' => now()->diffInDays($invoice->due_date),
                    'total_amount' => $totalAmount,
                    'paid_amount' => $invoice->paid_amount,
                    'remaining_amount' => $totalAmount - $invoice->paid_amount,
                    'status' => $invoice->status,
                ];
            })
            ->sortByDesc('days_overdue');
    }

    public function getPurchaseInvoiceSummary(array $filters = []): array
    {
        $query = PurchaseInvoice::query();

        // Apply date filters
        if (isset($filters['date_from'])) {
            $query->where('invoice_date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('invoice_date', '<=', $filters['date_to']);
        }

        $invoices = $query->with('purchaseInvoiceItems')->get();

        $summary = [
            'total_invoices' => $invoices->count(),
            'total_amount' => $invoices->sum(function ($invoice) {
                $subtotal = $invoice->purchaseInvoiceItems->sum(function ($item) {
                    return $item->quantity * $item->unit_price;
                });
                $taxAmount = $subtotal * ($invoice->tax_rate / 100);
                $discountAmount = $subtotal * ($invoice->discount_rate / 100);
                return $subtotal + $taxAmount - $discountAmount;
            }),
            'total_paid' => $invoices->sum('paid_amount'),
            'total_outstanding' => 0, // Will be calculated below
            'status_breakdown' => $invoices->groupBy('status')->map->count(),
            'overdue_invoices' => $invoices->filter(function ($invoice) {
                return now()->isAfter($invoice->due_date) && $invoice->status !== 'paid';
            })->count(),
            'monthly_trend' => $invoices->groupBy(function ($invoice) {
                return $invoice->invoice_date->format('Y-m');
            })->map(function ($monthInvoices) {
                return [
                    'month' => $monthInvoices->first()->invoice_date->format('M Y'),
                    'count' => $monthInvoices->count(),
                    'amount' => $monthInvoices->sum(function ($invoice) {
                        $subtotal = $invoice->purchaseInvoiceItems->sum(function ($item) {
                            return $item->quantity * $item->unit_price;
                        });
                        $taxAmount = $subtotal * ($invoice->tax_rate / 100);
                        $discountAmount = $subtotal * ($invoice->discount_rate / 100);
                        return $subtotal + $taxAmount - $discountAmount;
                    }),
                ];
            })->values(),
        ];

        $summary['total_outstanding'] = $summary['total_amount'] - $summary['total_paid'];

        return $summary;
    }

    private function getPaymentStatus(float $totalAmount, float $paidAmount): string
    {
        if ($paidAmount == 0) {
            return 'unpaid';
        } elseif ($paidAmount >= $totalAmount) {
            return 'paid';
        } else {
            return 'partially_paid';
        }
    }
}