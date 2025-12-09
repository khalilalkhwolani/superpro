<?php

namespace App\Domains\Purchasing\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Purchasing\Resources\PurchaseOrderResource;
use App\Domains\Purchasing\Models\PurchaseOrder;
use App\Domains\Purchasing\Services\PurchaseOrderService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PurchaseOrderController extends Controller
{
    protected $purchaseOrderService;

    public function __construct(PurchaseOrderService $purchaseOrderService)
    {
        $this->purchaseOrderService = $purchaseOrderService;
    }

    /**
     * Display a listing of purchase orders.
     */
    public function index(Request $request): JsonResponse
    {
        $orders = $this->purchaseOrderService->getAllPurchaseOrders($request);

        return response()->json([
            'data' => PurchaseOrderResource::collection($orders),
            'meta' => [
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
                'per_page' => $orders->perPage(),
                'total' => $orders->total(),
            ],
        ]);
    }

    /**
     * Store a newly created purchase order.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $order = $this->purchaseOrderService->createPurchaseOrder(
                $request->all(),
                $request->user()->id
            );

            return response()->json(
                new PurchaseOrderResource($order->load(['supplier', 'creator'])),
                201
            );
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    /**
     * Display the specified purchase order.
     */
    public function show(PurchaseOrder $order): JsonResponse
    {
        return response()->json(
            new PurchaseOrderResource($order->load(['supplier', 'creator']))
        );
    }

    /**
     * Update the specified purchase order.
     */
    public function update(Request $request, PurchaseOrder $order): JsonResponse
    {
        try {
            $updatedOrder = $this->purchaseOrderService->updatePurchaseOrder(
                $order,
                $request->all()
            );

            return response()->json(
                new PurchaseOrderResource($updatedOrder->load(['supplier', 'creator']))
            );
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    /**
     * Remove the specified purchase order.
     */
    public function destroy(PurchaseOrder $order): JsonResponse
    {
        try {
            $this->purchaseOrderService->deletePurchaseOrder($order);

            return response()->json(['message' => 'Purchase order deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}