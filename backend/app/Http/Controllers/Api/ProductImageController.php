<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProductImageController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'variant_id' => 'nullable|exists:product_variants,id',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Store the image
        $path = $request->file('image')->store('product_images', 'public');

        // Get the public URL
        $imageUrl = Storage::url($path);

        // Create the ProductImage record
        $productImage = ProductImage::create([
            'product_id' => $product->id,
            'variant_id' => $request->variant_id,
            'image_url' => $imageUrl,
            'is_primary' => false, // Default to false, can be updated later
        ]);

        return response()->json($productImage, 201);
    }
}