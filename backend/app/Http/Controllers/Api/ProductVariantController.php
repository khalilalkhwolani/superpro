<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductVariantController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'sku' => 'required|string|max:50|unique:product_variants',
            'attributes' => 'required|json',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'sku' => $request->sku,
            'attributes' => $request->attributes,
            'is_active' => true,
        ]);

        return response()->json($variant, 201);
    }
}