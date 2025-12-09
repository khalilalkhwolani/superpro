<?php

namespace App\Domains\Inventory\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Inventory\Models\Stocktake;
use App\Domains\Inventory\Services\StocktakeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StocktakeController extends Controller
{
    protected $stocktakeService;

    public function __construct(StocktakeService $stocktakeService)
    {
        $this->stocktakeService = $stocktakeService;
    }

    public function index()
    {
        $stocktakes = Stocktake::with(['warehouse', 'creator'])->paginate(15);
        return response()->json($stocktakes);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'warehouse_id' => 'required|exists:warehouses,id',
            'products' => 'required|array|min:1',
            'products.*' => 'exists:products,id',
            'start_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $stocktake = $this->stocktakeService->startStocktake($request->all(), auth()->id());

        return response()->json($stocktake, 201);
    }

    public function show(Stocktake $stocktake)
    {
        return response()->json($stocktake->load(['warehouse', 'creator', 'stocktakeItems.product']));
    }

    public function update(Request $request, Stocktake $stocktake)
    {
        $validator = Validator::make($request->all(), [
            'notes' => 'nullable|string',
            'status' => 'sometimes|in:draft,in_progress,completed,cancelled',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $stocktake->update($request->only(['notes', 'status']));

        return response()->json($stocktake->load(['warehouse', 'creator']));
    }

    public function destroy(Stocktake $stocktake)
    {
        // Only allow deletion of draft stocktakes
        if ($stocktake->status !== 'draft') {
            return response()->json(['message' => 'Only draft stocktakes can be deleted'], 422);
        }

        $stocktake->delete();
        return response()->json(null, 204);
    }

    public function recordCount(Request $request, Stocktake $stocktake)
    {
        $validator = Validator::make($request->all(), [
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.counted_quantity' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        if ($stocktake->status !== 'in_progress') {
            return response()->json(['message' => 'Stocktake must be in progress to record counts'], 422);
        }

        $this->stocktakeService->recordCount($stocktake->id, $request->items);

        return response()->json([
            'message' => 'Counts recorded successfully',
            'stocktake' => $stocktake->load(['stocktakeItems.product'])
        ]);
    }

    public function complete(Request $request, Stocktake $stocktake)
    {
        if ($stocktake->status !== 'in_progress') {
            return response()->json(['message' => 'Stocktake must be in progress to complete'], 422);
        }

        $completedStocktake = $this->stocktakeService->completeStocktake($stocktake->id, auth()->id());

        return response()->json([
            'message' => 'Stocktake completed successfully',
            'stocktake' => $completedStocktake
        ]);
    }
}