<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrder;
use App\Services\PurchaseOrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PurchaseOrderItemController extends Controller
{
    protected $purchaseOrderService;

    public function __construct(PurchaseOrderService $purchaseOrderService)
    {
        $this->purchaseOrderService = $purchaseOrderService;
    }

    public function store(Request $request, PurchaseOrder $purchaseOrder)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'required|numeric|min:0.01',
            'unit_price' => 'required|numeric|min:0',
            'discount_percent' => 'nullable|numeric|min:0|max:100',
            'tax_percent' => 'nullable|numeric|min:0|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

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

        $items = [
            [
                'product_id' => $request->product_id,
                'variant_id' => $request->variant_id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'discount_percent' => $discountPercent,
                'discount_amount' => $discountAmount,
                'tax_percent' => $taxPercent,
                'tax_amount' => $taxAmount,
                'total' => $total,
            ]
        ];

        $this->purchaseOrderService->addItemsToOrder($purchaseOrder, $items);

        $item = $purchaseOrder->purchaseOrderItems()->latest()->first();

        return response()->json($item->load(['product', 'variant']), 201);
    }
}