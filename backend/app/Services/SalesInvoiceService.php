<?php
namespace App\Services;

use App\Models\SalesInvoice;
use App\Models\SalesInvoiceItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class SalesInvoiceService
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    public function createInvoice(array $data, int $userId): SalesInvoice
    {
        return DB::transaction(function () use ($data, $userId) {
            // Generate unique invoice number
            $invoiceNumber = 'INV-' . date('Y') . '-' . str_pad(SalesInvoice::count() + 1, 4, '0', STR_PAD_LEFT);

            return SalesInvoice::create([
                'invoice_number' => $invoiceNumber,
                'branch_id' => $data['branch_id'] ?? null,
                'customer_id' => $data['customer_id'],
                'user_id' => $userId,
                'cash_register_id' => $data['cash_register_id'] ?? null,
                'cash_register_session_id' => $data['cash_register_session_id'] ?? null,
                'invoice_date' => $data['invoice_date'],
                'due_date' => $data['due_date'] ?? null,
                'subtotal' => 0,
                'tax_amount' => 0,
                'discount_amount' => 0,
                'shipping_amount' => 0,
                'grand_total' => 0,
                'paid_amount' => 0,
                'status' => 'draft',
                'source' => $data['source'] ?? 'api',
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }

    public function addItemsToInvoice(SalesInvoice $salesInvoice, array $items, int $warehouseId, int $userId): void
    {
        DB::transaction(function () use ($salesInvoice, $items, $warehouseId, $userId) {
            foreach ($items as $item) {
                $product = Product::findOrFail($item['product_id']);

                // Get the current cost price from inventory
                $inventory = \App\Models\Inventory::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $warehouseId)
                    ->first();

                $costPrice = $inventory ? $inventory->last_updated : 0; // This might need adjustment based on actual cost tracking

                SalesInvoiceItem::create([
                    'invoice_id' => $salesInvoice->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'discount_percent' => $item['discount_percent'] ?? 0,
                    'discount_amount' => $item['discount_amount'] ?? 0,
                    'tax_percent' => $item['tax_percent'] ?? 0,
                    'tax_amount' => $item['tax_amount'] ?? 0,
                    'total' => $item['total'],
                    'cost_price' => $costPrice,
                ]);
            }

            $this->updateInvoiceTotals($salesInvoice);

            // Dispatch items from inventory
            $this->inventoryService->dispatchSalesInvoiceItems($salesInvoice, $items, $warehouseId, $userId);
        });
    }

    private function updateInvoiceTotals(SalesInvoice $salesInvoice): void
    {
        $subtotal = $salesInvoice->salesInvoiceItems->sum('total');
        $taxAmount = $salesInvoice->salesInvoiceItems->sum('tax_amount');
        $discountAmount = $salesInvoice->salesInvoiceItems->sum('discount_amount');
        $grandTotal = $subtotal + $taxAmount - $discountAmount;

        $salesInvoice->update([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'discount_amount' => $discountAmount,
            'grand_total' => $grandTotal,
        ]);
    }
}