<?php

namespace App\Domains\Inventory\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Inventory\Models\StockTransfer;
use App\Domains\Inventory\Services\StockTransferService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class StockTransferController extends Controller
{
    protected $stockTransferService;

    public function __construct(StockTransferService $stockTransferService)
    {
        $this->stockTransferService = $stockTransferService;
    }

    public function index(Request $request)
    {
        $query = StockTransfer::with(['fromWarehouse', 'toWarehouse', 'requester', 'receiver', 'stockTransferItems.product']);

        // Apply filters
        if ($request->has('from_warehouse_id') && !empty($request->from_warehouse_id)) {
            $query->where('from_warehouse_id', $request->from_warehouse_id);
        }

        if ($request->has('to_warehouse_id') && !empty($request->to_warehouse_id)) {
            $query->where('to_warehouse_id', $request->to_warehouse_id);
        }

        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        if ($request->has('date_from') && !empty($request->date_from)) {
            $query->whereDate('transfer_date', '>=', $request->date_from);
        }

        if ($request->has('date_to') && !empty($request->date_to)) {
            $query->whereDate('transfer_date', '<=', $request->date_to);
        }

        $transfers = $query->paginate(15);
        return response()->json($transfers);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'from_warehouse_id' => 'required|exists:warehouses,id',
            'to_warehouse_id' => 'required|exists:warehouses,id|different:from_warehouse_id',
            'transfer_date' => 'nullable|date',
            'expected_date' => 'nullable|date|after:transfer_date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = Auth::user();
        $transfer = $this->stockTransferService->createTransfer($request->all(), $user->id);

        return response()->json($transfer, 201);
    }

    public function show(StockTransfer $stockTransfer)
    {
        return response()->json($stockTransfer->load(['fromWarehouse', 'toWarehouse', 'requester', 'receiver', 'stockTransferItems.product']));
    }

    public function receive(Request $request, StockTransfer $stockTransfer)
    {
        $user = Auth::user();
        $transfer = $this->stockTransferService->receiveTransfer($stockTransfer, $user->id);

        return response()->json($transfer);
    }
}