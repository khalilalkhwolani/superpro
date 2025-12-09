<?php

namespace App\Domains\Inventory\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductVariantController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'sku' => 'required|string|max:50|unique:product_variants',
            'barcode' => 'nullable|string|max:50',
            'additional_price' => 'numeric|min:0',
            'is_active' => 'boolean',
            'attributes' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $variant = $product->variants()->create([
            'name' => $request->name,
            'sku' => $request->sku,
            'barcode' => $request->barcode,
            'additional_price' => $request->additional_price ?? 0,
            'is_active' => $request->is_active ?? true,
            'attributes' => $request->attributes,
            'created_by' => auth()->id(),
        ]);

        return response()->json($variant, 201);
    }

    public function index(Product $product)
    {
        $variants = $product->variants()->get();
        return response()->json($variants);
    }
}