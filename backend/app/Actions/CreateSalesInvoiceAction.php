<?php

namespace App\Actions;

use App\Models\SalesInvoice;
use App\Domains\Inventory\Models\ProductPrice;
use App\Repositories\SalesInvoiceRepository;
use App\Actions\AdjustInventoryAction;
use App\Actions\CreateSalesJournalEntryAction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CreateSalesInvoiceAction
{
    protected $salesInvoiceRepository;
    protected $adjustInventoryAction;
    protected $createSalesJournalEntryAction;

    public function __construct(
        SalesInvoiceRepository $salesInvoiceRepository,
        AdjustInventoryAction $adjustInventoryAction,
        CreateSalesJournalEntryAction $createSalesJournalEntryAction
    ) {
        $this->salesInvoiceRepository = $salesInvoiceRepository;
        $this->adjustInventoryAction = $adjustInventoryAction;
        $this->createSalesJournalEntryAction = $createSalesJournalEntryAction;
    }

    /**
     * Execute the complete sales invoice creation process
     *
     * @param array $validatedData
     * @return SalesInvoice
     */
    public function execute(array $validatedData): SalesInvoice
    {
        return DB::transaction(function () use ($validatedData) {
            // Check stock availability before creating invoice
            $this->validateStockAvailability($validatedData['items'], $validatedData['warehouse_id']);

            // Generate unique invoice number
            $invoiceNumber = $this->generateInvoiceNumber();

            // Prepare invoice data
            $invoiceData = $this->prepareInvoiceData($validatedData, $invoiceNumber);

            // Create the main invoice record
            $invoice = $this->salesInvoiceRepository->create($invoiceData);

            // Prepare items with calculated totals and cost prices
            $preparedItems = $this->prepareItems($validatedData['items'], $validatedData['branch_id']);

            // Add invoice items (bulk insert)
            $this->salesInvoiceRepository->addItems($invoice, $preparedItems);

            // Create journal entry
            $journalEntry = $this->createSalesJournalEntryAction->execute($invoice, $preparedItems);

            // Link journal entry to invoice (event-less update)
            $this->salesInvoiceRepository->setJournalEntry($invoice->id, $journalEntry->id);

            // Adjust inventory (add warehouse_id to prepared items)
            $itemsWithWarehouse = array_map(function ($item) use ($validatedData) {
                return array_merge($item, ['warehouse_id' => $validatedData['warehouse_id']]);
            }, $preparedItems);

            $this->adjustInventoryAction->execute($itemsWithWarehouse, 'sale', $invoice->id, 'sales_invoice', $validatedData['user_id'] ?? Auth::id());

            // Return fully loaded invoice
            return $this->salesInvoiceRepository->findWithRelations($invoice->id, [
                'customer',
                'branch',
                'user',
                'salesInvoiceItems.product',
                'journalEntry'
            ]);
        });
    }

    /**
     * Generate unique invoice number
     *
     * @return string
     */
    private function generateInvoiceNumber(): string
    {
        $date = now()->format('Y');
        $count = SalesInvoice::whereYear('created_at', now()->year)->count() + 1;
        return 'INV-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Prepare invoice data array
     *
     * @param array $validatedData
     * @param string $invoiceNumber
     * @return array
     */
    private function prepareInvoiceData(array $validatedData, string $invoiceNumber): array
    {
        // Calculate totals
        $totals = $this->calculateTotals($validatedData);

        return [
            'invoice_number' => $invoiceNumber,
            'branch_id' => $validatedData['branch_id'],
            'customer_id' => $validatedData['customer_id'],
            'user_id' => Auth::id(),
            'cash_register_id' => $validatedData['cash_register_id'] ?? null,
            'cash_register_session_id' => $validatedData['cash_register_session_id'] ?? null,
            'invoice_date' => $validatedData['invoice_date'],
            'due_date' => $validatedData['due_date'] ?? null,
            'subtotal' => $totals['subtotal'],
            'tax_amount' => $totals['tax_amount'],
            'discount_amount' => $totals['discount_amount'],
            'shipping_amount' => $validatedData['shipping_amount'] ?? 0,
            'grand_total' => $totals['grand_total'],
            'paid_amount' => $validatedData['payment_type'] === 'cash' ? $totals['grand_total'] : 0,
            'status' => 'confirmed',
            'source' => $validatedData['source'] ?? 'api',
            'notes' => $validatedData['notes'] ?? null,
        ];
    }

    /**
     * Calculate invoice totals
     *
     * @param array $validatedData
     * @return array
     */
    private function calculateTotals(array $validatedData): array
    {
        $subtotal = 0;
        $totalTax = 0;
        $totalDiscount = 0;

        foreach ($validatedData['items'] as $item) {
            $quantity = $item['quantity'];
            $unitPrice = $item['unit_price'];
            $discountPercent = $item['discount_percent'] ?? 0;
            $taxPercent = $item['tax_percent'] ?? 0;

            // Calculate line totals
            $lineSubtotal = $quantity * $unitPrice;
            $lineDiscount = $lineSubtotal * ($discountPercent / 100);
            $lineTaxable = $lineSubtotal - $lineDiscount;
            $lineTax = $lineTaxable * ($taxPercent / 100);

            $subtotal += $lineSubtotal;
            $totalDiscount += $lineDiscount;
            $totalTax += $lineTax;
        }

        $grandTotal = $subtotal + $totalTax - $totalDiscount + ($validatedData['shipping_amount'] ?? 0);

        return [
            'subtotal' => $subtotal,
            'tax_amount' => $totalTax,
            'discount_amount' => $totalDiscount,
            'grand_total' => $grandTotal,
        ];
    }

    /**
     * Prepare items array with calculated totals and cost prices
     *
     * @param array $items
     * @param int $branchId
     * @return array
     */
    private function prepareItems(array $items, int $branchId): array
    {
        return array_map(function ($item) use ($branchId) {
            $quantity = $item['quantity'];
            $unitPrice = $item['unit_price'];
            $discountPercent = $item['discount_percent'] ?? 0;
            $taxPercent = $item['tax_percent'] ?? 0;

            // Calculate line totals
            $lineSubtotal = $quantity * $unitPrice;
            $discountAmount = $lineSubtotal * ($discountPercent / 100);
            $taxableAmount = $lineSubtotal - $discountAmount;
            $taxAmount = $taxableAmount * ($taxPercent / 100);
            $total = $taxableAmount + $taxAmount;

            // Get cost price from ProductPrice
            $productPrice = ProductPrice::where('product_id', $item['product_id'])
                ->where('branch_id', $branchId)
                ->where('is_active', true)
                ->latest('effective_date')
                ->first();

            $costPrice = $productPrice ? $productPrice->cost_price : 0;

            return array_merge($item, [
                'discount_amount' => $discountAmount,
                'tax_amount' => $taxAmount,
                'total' => $total,
                'cost_price' => $costPrice,
            ]);
        }, $items);
    }

    /**
     * Validate stock availability for all items
     *
     * @param array $items
     * @param int $warehouseId
     * @throws \Exception
     */
    private function validateStockAvailability(array $items, int $warehouseId): void
    {
        foreach ($items as $item) {
            $inventory = \App\Domains\Inventory\Models\Inventory::where('product_id', $item['product_id'])
                ->where('warehouse_id', $warehouseId)
                ->first();

            $availableQuantity = $inventory ? $inventory->quantity : 0;

            if ($availableQuantity < $item['quantity']) {
                throw new \Exception("Insufficient stock for product ID {$item['product_id']}. Available: {$availableQuantity}, Requested: {$item['quantity']}");
            }
        }
    }
}