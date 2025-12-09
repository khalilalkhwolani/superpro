<?php

namespace App\Domains\Sales\Controllers;

use App\Domains\Sales\Models\SalesOrder;
use App\Domains\Sales\Services\SalesOrderService;
use App\Domains\Sales\Resources\SalesOrderResource;
use App\Domains\Sales\Requests\StoreSalesOrderRequest;
use App\Domains\Sales\Requests\UpdateSalesOrderRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SalesOrderController extends Controller
{
    protected $salesOrderService;

    public function __construct(SalesOrderService $salesOrderService)
    {
        $this->salesOrderService = $salesOrderService;
    }

    /**
     * Display a listing of sales orders.
     */
    public function index(Request $request): JsonResponse
    {
        $salesOrders = $this->salesOrderService->getSalesOrders($request->all());

        return response()->json([
            'data' => SalesOrderResource::collection($salesOrders),
            'meta' => [
                'total' => $salesOrders->total(),
                'per_page' => $salesOrders->perPage(),
                'current_page' => $salesOrders->currentPage(),
                'last_page' => $salesOrders->lastPage(),
            ]
        ]);
    }

    /**
     * Store a newly created sales order.
     */
    public function store(StoreSalesOrderRequest $request): JsonResponse
    {
        $salesOrder = $this->salesOrderService->createSalesOrder($request->validated());

        return response()->json([
            'message' => 'Sales order created successfully',
            'data' => new SalesOrderResource($salesOrder->load(['salesOrderItems.product', 'customer']))
        ], 201);
    }

    /**
     * Display the specified sales order.
     */
    public function show(SalesOrder $salesOrder): JsonResponse
    {
        return response()->json([
            'data' => new SalesOrderResource($salesOrder->load([
                'salesOrderItems.product',
                'customer',
                'salesperson',
                'approvedBy',
                'salesInvoices'
            ]))
        ]);
    }

    /**
     * Update the specified sales order.
     */
    public function update(UpdateSalesOrderRequest $request, SalesOrder $salesOrder): JsonResponse
    {
        $salesOrder = $this->salesOrderService->updateSalesOrder($salesOrder, $request->validated());

        return response()->json([
            'message' => 'Sales order updated successfully',
            'data' => new SalesOrderResource($salesOrder->load(['salesOrderItems.product', 'customer']))
        ]);
    }

    /**
     * Remove the specified sales order.
     */
    public function destroy(SalesOrder $salesOrder): JsonResponse
    {
        $this->salesOrderService->deleteSalesOrder($salesOrder);

        return response()->json([
            'message' => 'Sales order deleted successfully'
        ]);
    }

    /**
     * Approve the sales order.
     */
    public function approve(SalesOrder $salesOrder): JsonResponse
    {
        $salesOrder = $this->salesOrderService->approveSalesOrder($salesOrder);

        return response()->json([
            'message' => 'Sales order approved successfully',
            'data' => new SalesOrderResource($salesOrder)
        ]);
    }

    /**
     * Convert sales order to invoice.
     */
    public function convertToInvoice(SalesOrder $salesOrder): JsonResponse
    {
        $invoice = $this->salesOrderService->convertToInvoice($salesOrder);

        return response()->json([
            'message' => 'Sales order converted to invoice successfully',
            'data' => $invoice
        ]);
    }

    /**
     * Get sales order items.
     */
    public function items(SalesOrder $salesOrder): JsonResponse
    {
        return response()->json([
            'data' => $salesOrder->salesOrderItems()->with('product')->get()
        ]);
    }

    /**
     * Update sales order status.
     */
    public function updateStatus(Request $request, SalesOrder $salesOrder): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled'
        ]);

        $salesOrder = $this->salesOrderService->updateStatus($salesOrder, $request->status);

        return response()->json([
            'message' => 'Sales order status updated successfully',
            'data' => new SalesOrderResource($salesOrder)
        ]);
    }
}