<?php

namespace App\Domains\Inventory\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'alt_text' => 'nullable|string|max:255',
            'is_primary' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $path = $request->file('image')->store('products', 'public');

        // If this is primary, set others to non-primary
        if ($request->is_primary) {
            $product->images()->update(['is_primary' => false]);
        }

        $image = $product->images()->create([
            'image_path' => $path,
            'alt_text' => $request->alt_text,
            'is_primary' => $request->is_primary ?? false,
            'created_by' => auth()->id(),
        ]);

        return response()->json($image, 201);
    }

    public function index(Product $product)
    {
        $images = $product->images()->get();
        return response()->json($images);
    }
}