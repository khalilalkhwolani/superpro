<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductPriceController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'unit_id' => 'required|exists:units,id',
            'branch_id' => 'required|exists:branches,id',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $productPrice = ProductPrice::updateOrCreate(
            [
                'product_id' => $product->id,
                'branch_id' => $request->branch_id,
                'unit_id' => $request->unit_id,
            ],
            [
                'cost_price' => $request->cost_price,
                'selling_price' => $request->selling_price,
                'is_active' => true,
            ]
        );

        $statusCode = $productPrice->wasRecentlyCreated ? 201 : 200;

        return response()->json($productPrice, $statusCode);
    }
}