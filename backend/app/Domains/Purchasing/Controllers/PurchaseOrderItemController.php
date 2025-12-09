<?php

namespace App\Domains\Purchasing\Controllers;

use App\Domains\Purchasing\Models\PurchaseOrder;
use App\Domains\Purchasing\Models\PurchaseOrderItem;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PurchaseOrderItemController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:receive-goods');
    }

    public function store(Request $request, PurchaseOrder $purchaseOrder)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'required|numeric|min:0.01',
            'unit_price' => 'required|numeric|min:0',
            'discount_percent' => 'nullable|numeric|min:0|max:100',
            'tax_percent' => 'nullable|numeric|min:0|max:100',
        ]);

        // Calculate totals for the item
        $quantity = $request->quantity;
        $unitPrice = $request->unit_price;
        $discountPercent = $request->discount_percent ?? 0;
        $taxPercent = $request->tax_percent ?? 0;

        $subtotal = $quantity * $unitPrice;
        $discountAmount = $subtotal * ($discountPercent / 100);
        $taxableAmount = $subtotal - $discountAmount;
        $taxAmount = $taxableAmount * ($taxPercent / 100);
        $total = $taxableAmount + $taxAmount;

        $item = PurchaseOrderItem::create([
            'order_id' => $purchaseOrder->id,
            'product_id' => $request->product_id,
            'variant_id' => $request->variant_id,
            'quantity' => $quantity,
            'received_quantity' => 0,
            'unit_price' => $unitPrice,
            'discount_percent' => $discountPercent,
            'discount_amount' => $discountAmount,
            'tax_percent' => $taxPercent,
            'tax_amount' => $taxAmount,
            'total' => $total,
        ]);

        return response()->json($item->load(['product', 'variant']), 201);
    }
}