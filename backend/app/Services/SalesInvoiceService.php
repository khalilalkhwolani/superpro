<?php
namespace App\Services;

use App\Models\SalesInvoice;
use App\Models\SalesInvoiceItem;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Inventory;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Facades\Activity;
use App\Models\User;
use App\Services\PromotionsAndLoyaltyService;
use App\Models\ProductPrice; // <-- تأكدنا من وجود هذا السطر

class SalesInvoiceService
{
    protected $inventoryService;
    protected $promotionsService;

    public function __construct(InventoryService $inventoryService, PromotionsAndLoyaltyService $promotionsService)
    {
        $this->inventoryService = $inventoryService;
        $this->promotionsService = $promotionsService;
    }

    public function createInvoice(array $data, int $userId): SalesInvoice
    {
        // Validate stock availability for all items before proceeding
        $this->validateStockAvailability($data['items'], $data['warehouse_id']);

        return DB::transaction(function () use ($data, $userId) {
            // Generate unique invoice number
            $invoiceNumber = 'INV-' . date('Y') . '-' . str_pad(SalesInvoice::count() + 1, 4, '0', STR_PAD_LEFT);

            $salesInvoice = SalesInvoice::create([
                'invoice_number' => $invoiceNumber,
                'branch_id' => $data['branch_id'], // افترضنا أنه إجباري
                'customer_id' => $data['customer_id'],
                'user_id' => $userId,
                'cash_register_id' => $data['cash_register_id'] ?? null,
                'cash_register_session_id' => $data['cash_register_session_id'] ?? null,
                'invoice_date' => $data['invoice_date'],
                'due_date' => $data['due_date'] ?? null,
                'subtotal' => 0, // سيتم تحديثه لاحقاً
                'tax_amount' => 0, // سيتم تحديثه لاحقاً
                'discount_amount' => 0, // سيتم تحديثه لاحقاً
                'shipping_amount' => $data['shipping_amount'] ?? 0,
                'grand_total' => 0, // سيتم تحديثه لاحقاً
                'paid_amount' => $data['paid_amount'] ?? 0,
                'status' => 'confirmed', // Set to confirmed since we're processing the sale
                'source' => $data['source'] ?? 'api',
                'notes' => $data['notes'] ?? null,
            ]);

            // Add items to invoice
            $this->addItemsToInvoiceInternal($salesInvoice, $data['items'], $data['warehouse_id'], $userId);

            // Apply promotions and loyalty
            $this->applyPromotionsAndLoyalty($salesInvoice, $data);

            // Update customer ledger (increase accounts receivable)
            $customer = Customer::findOrFail($data['customer_id']);
            $customer->increment('current_balance', $salesInvoice->grand_total);

            // Award loyalty points
            $this->promotionsService->awardLoyaltyPoints($data['customer_id'], $salesInvoice->grand_total);

            // Log activity
            Activity::performedOn($salesInvoice)
                ->causedBy(User::find($userId))
                ->log("Sales Invoice {$salesInvoice->invoice_number} created for Customer {$customer->name}");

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
                abort(422, "Insufficient stock for product ID {$item['product_id']}. Available: {$available}, Requested: {$item['quantity']}");
            }
        }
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

    private function addItemsToInvoiceInternal(SalesInvoice $salesInvoice, array $items, int $warehouseId, int $userId): void
    {
        foreach ($items as $item) {
            $product = Product::findOrFail($item['product_id']);

            // =================== هذا هو التعديل الكامل والصحيح ===================
            
            // Get the current active cost price for the product from the correct table (`product_prices`)
            $productPrice = ProductPrice::where('product_id', $item['product_id'])
                ->where('branch_id', $salesInvoice->branch_id) // Use the branch from the invoice
                ->where('is_active', true)
                ->latest('effective_date') // Get the most recent active price
                ->first();

            // Check if a price was found. If not, abort with a clear error.
            if (!$productPrice) {
                abort(422, "No active cost price is defined for Product ID {$item['product_id']} in Branch ID {$salesInvoice->branch_id}.");
            }

            // Assign the correct cost price
            $costPrice = $productPrice->cost_price;

            // =================== نهاية التعديل ===================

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
                'cost_price' => $costPrice, // الآن هذا المتغير لديه قيمة صحيحة
            ]);
        }

        $this->updateInvoiceTotals($salesInvoice);
    }

    private function updateInvoiceTotals(SalesInvoice $salesInvoice): void
    {
        // نستخدم ->fresh() للتأكد من أننا نحصل على أحدث البيانات بعد إضافة الأصناف
        $salesInvoice->refresh();

        $subtotal = $salesInvoice->salesInvoiceItems->sum('total');
        $taxAmount = $salesInvoice->salesInvoiceItems->sum('tax_amount');
        $discountAmount = $salesInvoice->salesInvoiceItems->sum('discount_amount');
        
        // يجب أن نأخذ الخصم الكلي (من الأصناف ومن الكوبونات)
        $totalDiscount = $discountAmount + ($salesInvoice->discount_amount ?? 0);
        
        $grandTotal = $subtotal + $taxAmount - $totalDiscount + ($salesInvoice->shipping_amount ?? 0);

        $salesInvoice->update([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'discount_amount' => $totalDiscount, // تحديث الخصم الإجمالي
            'grand_total' => $grandTotal,
        ]);
    }
}
