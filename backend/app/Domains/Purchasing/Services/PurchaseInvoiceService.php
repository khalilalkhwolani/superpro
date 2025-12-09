<?php

namespace App\Domains\Purchasing\Services;

use App\Domains\Purchasing\Models\PurchaseInvoice;
use App\Domains\Purchasing\DTOs\PurchaseInvoiceData;
use App\Domains\Purchasing\Repositories\PurchaseInvoiceRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseInvoiceService
{
    protected $purchaseInvoiceRepository;

    public function __construct(PurchaseInvoiceRepositoryInterface $purchaseInvoiceRepository)
    {
        $this->purchaseInvoiceRepository = $purchaseInvoiceRepository;
    }

    /**
     * Get all purchase invoices with filtering, sorting, and search.
     */
    public function getAllPurchaseInvoices(Request $request): LengthAwarePaginator
    {
        // Implement pagination and filtering logic
        // For now, return a simple paginated result
        return PurchaseInvoice::with(['supplier', 'creator'])->paginate(15);
    }

    /**
     * Create a new purchase invoice.
     */
    public function createPurchaseInvoice(array $data, int $userId): PurchaseInvoice
    {
        return DB::transaction(function () use ($data, $userId) {
            // Validate data and create DTO
            $invoiceData = new PurchaseInvoiceData(
                $data['invoice_number'] ?? '',
                $data['purchase_order_id'] ?? null,
                $data['branch_id'] ?? 0,
                $data['supplier_id'] ?? 0,
                $data['warehouse_id'] ?? 0,
                $userId,
                $data['invoice_date'] ?? now()->toDateString(),
                $data['due_date'] ?? null,
                $data['subtotal'] ?? 0,
                $data['tax_amount'] ?? 0,
                $data['discount_amount'] ?? 0,
                $data['shipping_amount'] ?? 0,
                $data['grand_total'] ?? 0,
                $data['paid_amount'] ?? 0,
                $data['status'] ?? 'draft',
                $data['source'] ?? 'manual',
                $data['notes'] ?? null,
                $data['journal_entry_id'] ?? null
            );

            return $this->purchaseInvoiceRepository->create($invoiceData);
        });
    }

    /**
     * Update an existing purchase invoice.
     */
    public function updatePurchaseInvoice(PurchaseInvoice $invoice, array $data): PurchaseInvoice
    {
        // Implement update logic
        $invoiceData = new PurchaseInvoiceData(
            $data['invoice_number'] ?? $invoice->invoice_number,
            $data['purchase_order_id'] ?? $invoice->purchase_order_id,
            $data['branch_id'] ?? $invoice->branch_id,
            $data['supplier_id'] ?? $invoice->supplier_id,
            $data['warehouse_id'] ?? $invoice->warehouse_id,
            $invoice->user_id,
            $data['invoice_date'] ?? $invoice->invoice_date,
            $data['due_date'] ?? $invoice->due_date,
            $data['subtotal'] ?? $invoice->subtotal,
            $data['tax_amount'] ?? $invoice->tax_amount,
            $data['discount_amount'] ?? $invoice->discount_amount,
            $data['shipping_amount'] ?? $invoice->shipping_amount,
            $data['grand_total'] ?? $invoice->grand_total,
            $data['paid_amount'] ?? $invoice->paid_amount,
            $data['status'] ?? $invoice->status,
            $data['source'] ?? $invoice->source,
            $data['notes'] ?? $invoice->notes,
            $data['journal_entry_id'] ?? $invoice->journal_entry_id
        );

        return $this->purchaseInvoiceRepository->update($invoice->id, $invoiceData);
    }

    /**
     * Delete a purchase invoice.
     */
    public function deletePurchaseInvoice(PurchaseInvoice $invoice): bool
    {
        // Implement delete logic with checks
        return $this->purchaseInvoiceRepository->delete($invoice->id);
    }
}