<?php

namespace App\Domains\Purchasing\Controllers;

use App\Http\Controllers\Controller;
use App\Models\GoodsReceipt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GoodsReceiptController extends Controller
{
    public function index()
    {
        $receipts = GoodsReceipt::with(['supplier', 'items'])->paginate(15);
        return response()->json($receipts);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'supplier_id' => 'required|exists:suppliers,id',
            'receipt_date' => 'required|date',
            'reference_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $receipt = GoodsReceipt::create([
            'supplier_id' => $request->supplier_id,
            'receipt_date' => $request->receipt_date,
            'reference_number' => $request->reference_number,
            'notes' => $request->notes,
            'created_by' => auth()->id(),
        ]);

        // Create receipt items
        foreach ($request->items as $item) {
            $receipt->items()->create([
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
            ]);
        }

        return response()->json($receipt->load(['supplier', 'items']), 201);
    }

    public function show(GoodsReceipt $goodsReceipt)
    {
        return response()->json($goodsReceipt->load(['supplier', 'items']));
    }

    public function update(Request $request, GoodsReceipt $goodsReceipt)
    {
        $validator = Validator::make($request->all(), [
            'supplier_id' => 'required|exists:suppliers,id',
            'receipt_date' => 'required|date',
            'reference_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $goodsReceipt->update($request->only([
            'supplier_id',
            'receipt_date',
            'reference_number',
            'notes',
        ]));

        return response()->json($goodsReceipt->load(['supplier', 'items']));
    }

    public function destroy(GoodsReceipt $goodsReceipt)
    {
        $goodsReceipt->delete();
        return response()->json(null, 204);
    }
}