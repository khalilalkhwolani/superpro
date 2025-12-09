<?php

namespace App\Domains\Inventory\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Inventory\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Inventory::with(['product', 'warehouse']);

        // Apply filters based on query parameters
        if ($request->has('product_id') && !empty($request->product_id)) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->has('warehouse_id') && !empty($request->warehouse_id)) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->has('min_quantity') && !empty($request->min_quantity)) {
            $query->where('quantity', '>=', $request->min_quantity);
        }

        if ($request->has('max_quantity') && !empty($request->max_quantity)) {
            $query->where('quantity', '<=', $request->max_quantity);
        }

        // Filter for items with stock (quantity > 0)
        if ($request->has('in_stock') && $request->in_stock == 'true') {
            $query->where('quantity', '>', 0);
        }

        // Filter for out of stock items (quantity = 0)
        if ($request->has('out_of_stock') && $request->out_of_stock == 'true') {
            $query->where('quantity', '=', 0);
        }

        $inventory = $query->paginate(15);
        return response()->json($inventory);
    }
}