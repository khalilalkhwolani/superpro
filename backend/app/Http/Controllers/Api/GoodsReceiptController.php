<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrder;
use App\Services\GoodsReceiptService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class GoodsReceiptController extends Controller
{
    protected $goodsReceiptService;

    public function __construct(GoodsReceiptService $goodsReceiptService)
    {
        $this->goodsReceiptService = $goodsReceiptService;
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'purchase_order_id' => 'required|exists:purchase_orders,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.received_quantity' => 'required|numeric|min:0.01',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Find the purchase order
        $purchaseOrder = PurchaseOrder::findOrFail($request->purchase_order_id);

        // Ensure PO is not cancelled or fully received
        if (in_array($purchaseOrder->status, ['cancelled', 'fully_received'])) {
            return response()->json([
                'message' => 'Cannot receive goods for this purchase order.'
            ], 422);
        }

        $user = Auth::user();

        $goodsReceipt = $this->goodsReceiptService->processGoodsReceipt([
            'purchase_order_id' => $request->purchase_order_id,
            'warehouse_id' => $request->warehouse_id,
            'items' => $request->items,
            'notes' => $request->notes ?? null,
        ], $user->id);

        return response()->json([
            'message' => 'Goods received successfully, inventory updated, and accounting entries created.',
            'goods_receipt' => $goodsReceipt->load(['goodsReceiptItems.product', 'journalEntry'])
        ], 201);
    }
}