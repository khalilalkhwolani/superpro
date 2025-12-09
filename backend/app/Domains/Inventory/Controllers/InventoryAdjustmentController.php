<?php

namespace App\Domains\Inventory\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Inventory\Models\InventoryAdjustment;
use App\Domains\Inventory\Services\InventoryAdjustmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class InventoryAdjustmentController extends Controller
{
    protected $inventoryAdjustmentService;

    public function __construct(InventoryAdjustmentService $inventoryAdjustmentService)
    {
        $this->inventoryAdjustmentService = $inventoryAdjustmentService;
    }

    public function index(Request $request)
    {
        $query = InventoryAdjustment::with(['warehouse', 'creator', 'inventoryAdjustmentItems.product']);

        // Apply filters
        if ($request->has('warehouse_id') && !empty($request->warehouse_id)) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->has('adjustment_type') && !empty($request->adjustment_type)) {
            $query->where('adjustment_type', $request->adjustment_type);
        }

        if ($request->has('date_from') && !empty($request->date_from)) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && !empty($request->date_to)) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $adjustments = $query->paginate(15);
        return response()->json($adjustments);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'warehouse_id' => 'required|exists:warehouses,id',
            'adjustment_type' => 'required|in:addition,subtraction',
            'reason' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.current_quantity' => 'required|numeric|min:0',
            'items.*.adjusted_quantity' => 'required|numeric|min:0',
            'items.*.reason' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = Auth::user();
        $adjustment = $this->inventoryAdjustmentService->createAdjustment($request->all(), $user->id);

        return response()->json($adjustment, 201);
    }

    public function show(InventoryAdjustment $inventoryAdjustment)
    {
        return response()->json($inventoryAdjustment->load(['warehouse', 'creator', 'inventoryAdjustmentItems.product']));
    }
}