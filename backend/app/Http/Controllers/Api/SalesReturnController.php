<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SalesInvoice;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class SalesReturnController extends Controller
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sales_invoice_id' => 'required|exists:sales_invoices,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'reason' => 'required|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.return_quantity' => 'required|numeric|min:0.01',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Find the sales invoice
        $salesInvoice = SalesInvoice::findOrFail($request->sales_invoice_id);

        $user = Auth::user();

        $this->inventoryService->receiveSalesReturnItems(
            $salesInvoice,
            $request->items,
            $request->warehouse_id,
            $user->id,
            $request->reason
        );

        return response()->json([
            'message' => 'Sales return processed successfully and inventory updated.'
        ], 201);
    }
}