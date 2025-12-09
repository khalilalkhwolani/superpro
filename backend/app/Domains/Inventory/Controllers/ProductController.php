<?php

namespace App\Domains\Inventory\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Inventory\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::paginate(15);
        return response()->json($products);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sku' => 'required|string|max:50|unique:products',
            'name' => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'barcode' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'is_taxable' => 'boolean',
            'is_trackable' => 'boolean',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $product = Product::create([
            'sku' => $request->sku,
            'name' => $request->name,
            'category_id' => $request->category_id,
            'barcode' => $request->barcode,
            'description' => $request->description,
            'is_taxable' => $request->is_taxable ?? false,
            'is_trackable' => $request->is_trackable ?? false,
            'is_active' => $request->is_active ?? true,
            'created_by' => auth()->id(),
        ]);

        return response()->json($product, 201);
    }

    public function show(Product $product)
    {
        return response()->json($product);
    }

    public function update(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'sku' => 'required|string|max:50|unique:products,sku,' . $product->id,
            'name' => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'barcode' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'is_taxable' => 'boolean',
            'is_trackable' => 'boolean',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $product->update($request->only([
            'sku',
            'name',
            'category_id',
            'barcode',
            'description',
            'is_taxable',
            'is_trackable',
            'is_active',
        ]));

        return response()->json($product);
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(null, 204);
    }
}