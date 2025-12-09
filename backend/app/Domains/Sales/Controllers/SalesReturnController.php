<?php

namespace App\Domains\Sales\Controllers;

use App\Domains\Sales\Models\SalesReturn;
use App\Domains\Sales\Models\SalesInvoice;
use App\Domains\Sales\Resources\SalesReturnResource;
use App\Domains\Sales\Services\SalesReturnService;
use App\Domains\Sales\Requests\StoreSalesReturnRequest;
use App\Domains\Sales\Requests\UpdateSalesReturnRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SalesReturnController extends Controller
{
    private SalesReturnService $salesReturnService;

    public function __construct(SalesReturnService $salesReturnService)
    {
        $this->salesReturnService = $salesReturnService;
    }

    /**
     * Display a listing of sales returns.
     */
    public function index(Request $request): JsonResponse
    {
        $returns = $this->salesReturnService->getAllReturns($request->all());
        return response()->json(SalesReturnResource::collection($returns));
    }

    /**
     * Store a newly created sales return.
     */
    public function store(StoreSalesReturnRequest $request): JsonResponse
    {
        $return = $this->salesReturnService->createReturn($request->validated());
        return (new SalesReturnResource($return))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified sales return.
     */
    public function show(SalesReturn $return): JsonResponse
    {
        return response()->json(new SalesReturnResource($return->load(['salesReturnItems', 'salesInvoice', 'customer'])));
    }

    /**
     * Update the specified sales return.
     */
    public function update(UpdateSalesReturnRequest $request, SalesReturn $return): JsonResponse
    {
        $updatedReturn = $this->salesReturnService->updateReturn($return, $request->validated());
        return response()->json(new SalesReturnResource($updatedReturn));
    }

    /**
     * Remove the specified sales return.
     */
    public function destroy(SalesReturn $return): JsonResponse
    {
        $this->salesReturnService->deleteReturn($return);
        return response()->json(['message' => 'Sales return deleted successfully']);
    }

    /**
     * Approve the specified sales return.
     */
    public function approve(SalesReturn $return): JsonResponse
    {
        $approvedReturn = $this->salesReturnService->approveReturn($return);
        return response()->json(new SalesReturnResource($approvedReturn));
    }

    /**
     * Reject the specified sales return.
     */
    public function reject(UpdateSalesReturnRequest $request, SalesReturn $return): JsonResponse
    {
        $rejectedReturn = $this->salesReturnService->rejectReturn($return, $request->input('rejection_reason'));
        return response()->json(new SalesReturnResource($rejectedReturn));
    }

    /**
     * Process the return (update inventory and create journal entries).
     */
    public function process(SalesReturn $return): JsonResponse
    {
        $processedReturn = $this->salesReturnService->processReturn($return);
        return response()->json(new SalesReturnResource($processedReturn));
    }

    /**
     * Get returns for a specific invoice.
     */
    public function getByInvoice(SalesInvoice $invoice): JsonResponse
    {
        $returns = $this->salesReturnService->getReturnsByInvoice($invoice);
        return response()->json(SalesReturnResource::collection($returns));
    }
}