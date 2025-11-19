<?php
namespace App\Services;

use App\Models\SalesInvoice;
use App\Models\SalesInvoiceItem;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Inventory;
use App\Models\ChartOfAccount;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Spatie\Activitylog\Facades\Activity;
use App\Models\User;
use App\Services\PromotionsAndLoyaltyService;
use App\Services\JournalEntryService;
use App\Services\InventoryService;
use App\Models\ProductPrice;
use App\Exceptions\InsufficientStockException;

class SalesInvoiceService
{
    protected $inventoryService;
    protected $promotionsService;
    protected $journalEntryService;

    public function __construct(
        InventoryService $inventoryService,
        PromotionsAndLoyaltyService $promotionsService,
        JournalEntryService $journalEntryService
    ) {
        $this->inventoryService = $inventoryService;
        $this->promotionsService = $promotionsService;
        $this->journalEntryService = $journalEntryService;
    }

    public function createInvoice(array $data, int $userId): SalesInvoice
    {
        // Check permissions
        Gate::authorize('create-sales-invoice');

        // Validate input data
        $validatedData = validator($data, [
            'customer_id' => 'required|exists:customers,id',
            'branch_id' => 'required|exists:branches,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
            'items.*.tax_percent' => 'nullable|numeric|min:0|max:100',
            'payment_type' => 'required|in:cash,credit',
            'cash_account_id' => 'required_if:payment_type,cash|exists:chart_of_accounts,id',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date|after:invoice_date',
            'shipping_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ])->validate();

        // Validate stock availability for all items
        $this->validateStockAvailability($validatedData['items'], $validatedData['warehouse_id']);

        return DB::transaction(function () use ($validatedData, $userId) {
            // Generate unique invoice number
            $invoiceNumber = 'INV-' . date('Y') . '-' . str_pad(SalesInvoice::count() + 1, 4, '0', STR_PAD_LEFT);

            // Calculate totals and prepare invoice data
            $invoiceData = $this->calculateInvoiceTotals($validatedData, $userId);

            // Create the sales invoice
            $salesInvoice = SalesInvoice::create([
                'invoice_number' => $invoiceNumber,
                'branch_id' => $validatedData['branch_id'],
                'warehouse_id' => $validatedData['warehouse_id'],
                'customer_id' => $validatedData['customer_id'],
                'user_id' => $userId,
                'cash_register_id' => $validatedData['cash_register_id'] ?? null,
                'cash_register_session_id' => $validatedData['cash_register_session_id'] ?? null,
                'invoice_date' => $validatedData['invoice_date'],
                'due_date' => $validatedData['due_date'] ?? null,
                'subtotal' => $invoiceData['subtotal'],
                'tax_amount' => $invoiceData['tax_amount'],
                'discount_amount' => $invoiceData['discount_amount'],
                'shipping_amount' => $validatedData['shipping_amount'] ?? 0,
                'grand_total' => $invoiceData['grand_total'],
                'paid_amount' => $validatedData['payment_type'] === 'cash' ? $invoiceData['grand_total'] : 0,
                'status' => 'confirmed',
                'source' => $validatedData['source'] ?? 'api',
                'notes' => $validatedData['notes'] ?? null,
            ]);

            return $salesInvoice;
        });
    }

    private function validateStockAvailability(array $items, int $warehouseId): void
    {
        foreach ($items as $item) {
            $inventory = Inventory::where('product_id', $item['product_id'])
                ->where('warehouse_id', $warehouseId)
                ->first();

            if (!$inventory || $inventory->available_quantity < $item['quantity']) {
                $available = $inventory ? $inventory->available_quantity : 0;
                throw new InsufficientStockException("Insufficient stock for product ID {$item['product_id']}. Available: {$available}, Requested: {$item['quantity']}");
            }
        }
    }

    private function calculateInvoiceTotals(array $data, int $userId): array
    {
        $subtotal = 0;
        $totalTax = 0;
        $totalDiscount = 0;
        $totalCost = 0;

        foreach ($data['items'] as $item) {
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

            // Calculate cost of goods sold
            $productPrice = ProductPrice::where('product_id', $item['product_id'])
                ->where('branch_id', $data['branch_id'])
                ->where('is_active', true)
                ->latest('effective_date')
                ->first();

            if ($productPrice) {
                $totalCost += $quantity * $productPrice->cost_price;
            }
        }

        $grandTotal = $subtotal + $totalTax - $totalDiscount + ($data['shipping_amount'] ?? 0);

        return [
            'subtotal' => $subtotal,
            'tax_amount' => $totalTax,
            'discount_amount' => $totalDiscount,
            'shipping_amount' => $data['shipping_amount'] ?? 0,
            'grand_total' => $grandTotal,
            'total_cost' => $totalCost,
        ];
    }

    private function createSalesJournalEntry(SalesInvoice $salesInvoice, array $data, array $invoiceData): \App\Models\JournalEntry
    {
        $customer = Customer::findOrFail($data['customer_id']);
        $customer->load('chartOfAccount');

        // Find required accounts dynamically
        $salesRevenueAccount = ChartOfAccount::where('system_name', 'Sales Revenue')
            ->first();

        $inventoryAccount = ChartOfAccount::where('system_name', 'Inventory')
            ->first();

        $cogsAccount = ChartOfAccount::where('system_name', 'Cost of Goods Sold')
            ->first();

        $vatPayableAccount = ChartOfAccount::where('system_name', 'VAT Payable')
            ->first();

        $salesDiscountsAccount = ChartOfAccount::where('system_name', 'Sales Discounts')
            ->first();

        $shippingRevenueAccount = ChartOfAccount::where('system_name', 'Shipping Revenue')
            ->first();

        if (!$salesRevenueAccount || !$inventoryAccount || !$cogsAccount) {
            throw new \Exception('Required chart of accounts not found. Please ensure Sales Revenue, Inventory, and Cost of Goods Sold accounts exist.');
        }

        $journalLines = [];

        if ($data['payment_type'] === 'cash') {
            // Cash Sale: Debit Cash, Credit Revenue, etc.
            $cashAccount = ChartOfAccount::findOrFail($data['cash_account_id']);

            // Debit: Cash Account
            $journalLines[] = [
                'account_id' => $cashAccount->id,
                'debit_amount' => $invoiceData['grand_total'],
                'credit_amount' => 0,
                'branch_id' => $data['branch_id'],
                'description' => "Cash sale - Invoice {$salesInvoice->invoice_number}",
            ];

            // Credit: Sales Revenue
            $journalLines[] = [
                'account_id' => $salesRevenueAccount->id,
                'debit_amount' => 0,
                'credit_amount' => $invoiceData['subtotal'],
                'branch_id' => $data['branch_id'],
                'description' => "Sales revenue - Invoice {$salesInvoice->invoice_number}",
            ];

            // Credit: VAT Payable (if applicable)
            if ($invoiceData['tax_amount'] > 0 && $vatPayableAccount) {
                $journalLines[] = [
                    'account_id' => $vatPayableAccount->id,
                    'debit_amount' => 0,
                    'credit_amount' => $invoiceData['tax_amount'],
                    'branch_id' => $data['branch_id'],
                    'description' => "VAT collected - Invoice {$salesInvoice->invoice_number}",
                ];
            }

            // Debit: Sales Discounts (if discount_amount > 0)
            if ($invoiceData['discount_amount'] > 0 && $salesDiscountsAccount) {
                $journalLines[] = [
                    'account_id' => $salesDiscountsAccount->id,
                    'debit_amount' => $invoiceData['discount_amount'],
                    'credit_amount' => 0,
                    'branch_id' => $data['branch_id'],
                    'description' => "Sales discount - Invoice {$salesInvoice->invoice_number}",
                ];
            }

            // Credit: Shipping Revenue (if shipping_amount > 0)
            if ($invoiceData['shipping_amount'] > 0 && $shippingRevenueAccount) {
                $journalLines[] = [
                    'account_id' => $shippingRevenueAccount->id,
                    'debit_amount' => 0,
                    'credit_amount' => $invoiceData['shipping_amount'],
                    'branch_id' => $data['branch_id'],
                    'description' => "Shipping revenue - Invoice {$salesInvoice->invoice_number}",
                ];
            }

        } else {
            // Credit Sale: Debit Customer A/R, Credit Revenue, etc.
            $accountsReceivableAccount = $customer->chartOfAccount ?? ChartOfAccount::where('system_name', 'Accounts Receivable')->first();
            if (!$accountsReceivableAccount) {
                throw new \Exception('Customer A/R account not found. Please ensure customer has a chart of account assigned.');
            }

            // Debit: Accounts Receivable
            $journalLines[] = [
                'account_id' => $accountsReceivableAccount->id,
                'debit_amount' => $invoiceData['grand_total'],
                'credit_amount' => 0,
                'branch_id' => $data['branch_id'],
                'description' => "Credit sale - Invoice {$salesInvoice->invoice_number}",
            ];

            // Credit: Sales Revenue
            $journalLines[] = [
                'account_id' => $salesRevenueAccount->id,
                'debit_amount' => 0,
                'credit_amount' => $invoiceData['subtotal'],
                'branch_id' => $data['branch_id'],
                'description' => "Sales revenue - Invoice {$salesInvoice->invoice_number}",
            ];

            // Credit: VAT Payable (if applicable)
            if ($invoiceData['tax_amount'] > 0 && $vatPayableAccount) {
                $journalLines[] = [
                    'account_id' => $vatPayableAccount->id,
                    'debit_amount' => 0,
                    'credit_amount' => $invoiceData['tax_amount'],
                    'branch_id' => $data['branch_id'],
                    'description' => "VAT collected - Invoice {$salesInvoice->invoice_number}",
                ];
            }

            // Debit: Sales Discounts (if discount_amount > 0)
            if ($invoiceData['discount_amount'] > 0 && $salesDiscountsAccount) {
                $journalLines[] = [
                    'account_id' => $salesDiscountsAccount->id,
                    'debit_amount' => $invoiceData['discount_amount'],
                    'credit_amount' => 0,
                    'branch_id' => $data['branch_id'],
                    'description' => "Sales discount - Invoice {$salesInvoice->invoice_number}",
                ];
            }

            // Credit: Shipping Revenue (if shipping_amount > 0)
            if ($invoiceData['shipping_amount'] > 0 && $shippingRevenueAccount) {
                $journalLines[] = [
                    'account_id' => $shippingRevenueAccount->id,
                    'debit_amount' => 0,
                    'credit_amount' => $invoiceData['shipping_amount'],
                    'branch_id' => $data['branch_id'],
                    'description' => "Shipping revenue - Invoice {$salesInvoice->invoice_number}",
                ];
            }
        }

        // Debit: Cost of Goods Sold
        $journalLines[] = [
            'account_id' => $cogsAccount->id,
            'debit_amount' => $invoiceData['total_cost'],
            'credit_amount' => 0,
            'branch_id' => $data['branch_id'],
            'description' => "Cost of goods sold - Invoice {$salesInvoice->invoice_number}",
        ];

        // Credit: Inventory
        $journalLines[] = [
            'account_id' => $inventoryAccount->id,
            'debit_amount' => 0,
            'credit_amount' => $invoiceData['total_cost'],
            'branch_id' => $data['branch_id'],
            'description' => "Inventory reduction - Invoice {$salesInvoice->invoice_number}",
        ];

        // Create the journal entry
        return $this->journalEntryService->createJournalEntry([
            'entry_number' => 'SALE-' . $salesInvoice->id,
            'entry_date' => $data['invoice_date'],
            'description' => "Sales Invoice {$salesInvoice->invoice_number} - {$customer->name}",
            'source_type' => 'sales_invoice',
            'source_id' => $salesInvoice->id,
            'lines' => $journalLines,
        ]);
    }

    private function applyPromotionsAndLoyalty(SalesInvoice $salesInvoice, array $data): void
    {
        $totalDiscount = 0;

        // Apply coupon if provided
        if (isset($data['coupon_code'])) {
            $coupon = $this->promotionsService->validateCoupon($data['coupon_code'], $salesInvoice->subtotal);
            if ($coupon) {
                $couponDiscount = $this->promotionsService->applyCoupon($coupon, $salesInvoice->subtotal);
                $totalDiscount += $couponDiscount;
            }
        }

        // Apply loyalty points redemption if provided
        if (isset($data['loyalty_points_to_redeem']) && $data['loyalty_points_to_redeem'] > 0) {
            $loyaltyDiscount = $this->promotionsService->redeemPoints($data['customer_id'], $data['loyalty_points_to_redeem']);
            $totalDiscount += $loyaltyDiscount;
        }

        // Update invoice with total discount
        if ($totalDiscount > 0) {
            $salesInvoice->update([
                'discount_amount' => $salesInvoice->discount_amount + $totalDiscount,
                'grand_total' => $salesInvoice->grand_total - $totalDiscount,
            ]);
        }
    }

    public function addItemsToInvoiceInternal(SalesInvoice $salesInvoice, array $items, int $warehouseId, int $userId): void
    {
        foreach ($items as $item) {
            $product = Product::findOrFail($item['product_id']);

            // Get the current active cost price for the product
            $productPrice = ProductPrice::where('product_id', $item['product_id'])
                ->where('branch_id', $salesInvoice->branch_id)
                ->where('is_active', true)
                ->latest('effective_date')
                ->first();

            $costPrice = $productPrice ? $productPrice->cost_price : 0;

            // Calculate item totals
            $quantity = $item['quantity'];
            $unitPrice = $item['unit_price'];
            $discountPercent = $item['discount_percent'] ?? 0;
            $taxPercent = $item['tax_percent'] ?? 0;

            $subtotal = $quantity * $unitPrice;
            $discountAmount = $subtotal * ($discountPercent / 100);
            $taxableAmount = $subtotal - $discountAmount;
            $taxAmount = $taxableAmount * ($taxPercent / 100);
            $total = $taxableAmount + $taxAmount;

            SalesInvoiceItem::create([
                'invoice_id' => $salesInvoice->id,
                'product_id' => $item['product_id'],
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'discount_percent' => $discountPercent,
                'discount_amount' => $discountAmount,
                'tax_percent' => $taxPercent,
                'tax_amount' => $taxAmount,
                'total' => $total,
                'cost_price' => $costPrice,
            ]);

            // Adjust inventory
            $this->inventoryService->adjustInventory(
                $item['product_id'],
                $warehouseId,
                -$quantity, // Negative for sales
                'sale',
                $costPrice,
                $salesInvoice->id,
                'sales_invoice',
                $userId,
                "Sale - Invoice {$salesInvoice->invoice_number}"
            );
        }

        // Recalculate and update invoice totals
        $this->recalculateInvoiceTotals($salesInvoice);
    }

    private function recalculateInvoiceTotals(SalesInvoice $salesInvoice): void
    {
        $items = $salesInvoice->salesInvoiceItems;

        $subtotal = 0;
        $totalTax = 0;
        $totalDiscount = 0;
        $totalCost = 0;

        foreach ($items as $item) {
            $subtotal += $item->quantity * $item->unit_price;
            $totalDiscount += $item->discount_amount;
            $totalTax += $item->tax_amount;
            $totalCost += $item->quantity * $item->cost_price;
        }

        $grandTotal = $subtotal + $totalTax - $totalDiscount + $salesInvoice->shipping_amount;

        $salesInvoice->update([
            'subtotal' => $subtotal,
            'tax_amount' => $totalTax,
            'discount_amount' => $totalDiscount,
            'grand_total' => $grandTotal,
        ]);
    }

}

