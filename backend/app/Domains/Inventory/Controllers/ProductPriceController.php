<?php

namespace App\Domains\Inventory\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductPriceController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'price' => 'required|numeric|min:0',
            'currency_id' => 'required|exists:currencies,id',
            'effective_date' => 'required|date',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $price = $product->prices()->create([
            'price' => $request->price,
            'currency_id' => $request->currency_id,
            'effective_date' => $request->effective_date,
            'is_active' => $request->is_active ?? true,
            'created_by' => auth()->id(),
        ]);

        return response()->json($price, 201);
    }

    public function index(Product $product)
    {
        $prices = $product->prices()->orderBy('effective_date', 'desc')->get();
        return response()->json($prices);
    }
}