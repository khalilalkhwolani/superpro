<?php

namespace App\Domains\Sales\Domain\Services;

use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Domains\Sales\Models\SalesInvoice;
use App\Domains\Sales\Repositories\SalesInvoiceRepository;
use Illuminate\Support\Facades\Log;

class SalesInvoiceDomainService
{
    public function __construct(
        private SalesInvoiceRepository $repository
    ) {}

    public function createInvoice(array $data): SalesInvoiceData
    {
        // Create DTO from input data
        $invoiceData = new SalesInvoiceData($data);

        // Business logic for invoice creation
        $invoice = $this->repository->create($invoiceData);

        // Create invoice items
        if (isset($data['items']) && is_array($data['items'])) {
            foreach ($data['items'] as $itemData) {
                // Calculate total for the item
                $itemData['total'] = ($itemData['quantity'] * $itemData['unit_price']) - ($itemData['discount_amount'] ?? 0);

                // Ensure we have the correct foreign key relationship
                $itemData['sales_invoice_id'] = $invoice->id; // Use the correct column name

                $invoice->salesInvoiceItems()->create($itemData);
            }
        }

        // Calculate totals, validate business rules
        $this->calculateTotals($invoice->load('salesInvoiceItems'));
        $this->validateBusinessRules($invoice);

        return SalesInvoiceData::fromModel($invoice);
    }

    private function calculateTotals(SalesInvoice $invoice): void
    {
        $subtotal = $invoice->salesInvoiceItems->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });

        $taxAmount = $subtotal * ($invoice->tax_rate / 100);
        $discountAmount = $subtotal * ($invoice->discount_rate / 100);

        $invoice->update([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'discount_amount' => $discountAmount,
            'grand_total' => $subtotal + $taxAmount - $discountAmount,
        ]);
    }

    private function validateBusinessRules(SalesInvoice $invoice): void
    {
        if ($invoice->salesInvoiceItems->isEmpty()) {
            throw new \InvalidArgumentException('Invoice must have at least one item');
        }

        if ($invoice->grand_total < 0) {
            throw new \InvalidArgumentException('Invoice total cannot be negative');
        }
    }
}