<?php

namespace App\Domains\Purchasing\Controllers;

use App\Domains\Purchasing\Models\PurchaseOrder;
use App\Domains\Inventory\Services\InventoryService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PurchaseReturnController extends Controller
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->middleware('permission:receive-goods');
        $this->inventoryService = $inventoryService;
    }

    public function store(Request $request)
    {
        $request->validate([
            'purchase_order_id' => 'required|exists:purchase_orders,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'reason' => 'required|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.return_quantity' => 'required|numeric|min:0.01',
        ]);

        // Find the purchase order
        $purchaseOrder = PurchaseOrder::findOrFail($request->purchase_order_id);

        $user = Auth::user();

        $this->inventoryService->returnPurchaseItems(
            $purchaseOrder,
            $request->items,
            $request->warehouse_id,
            $user->id,
            $request->reason
        );

        return response()->json([
            'message' => 'Purchase return processed successfully.'
        ], 201);
    }
}