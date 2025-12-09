<?php

namespace App\Domains\Sales\Controllers;

use App\Domains\Sales\Models\CustomerSegment;
use App\Domains\Sales\Services\CustomerSegmentService;
use App\Domains\Sales\Resources\CustomerSegmentResource;
use App\Domains\Sales\Requests\StoreCustomerSegmentRequest;
use App\Domains\Sales\Requests\UpdateCustomerSegmentRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CustomerSegmentController extends Controller
{
    protected $customerSegmentService;

    public function __construct(CustomerSegmentService $customerSegmentService)
    {
        $this->customerSegmentService = $customerSegmentService;
    }

    /**
     * Display a listing of customer segments.
     */
    public function index(Request $request): JsonResponse
    {
        $customerSegments = $this->customerSegmentService->getCustomerSegments($request->all());

        return response()->json([
            'data' => CustomerSegmentResource::collection($customerSegments),
            'meta' => [
                'total' => $customerSegments->total(),
                'per_page' => $customerSegments->perPage(),
                'current_page' => $customerSegments->currentPage(),
                'last_page' => $customerSegments->lastPage(),
            ]
        ]);
    }

    /**
     * Store a newly created customer segment.
     */
    public function store(StoreCustomerSegmentRequest $request): JsonResponse
    {
        $customerSegment = $this->customerSegmentService->createCustomerSegment($request->validated());

        return response()->json([
            'message' => 'Customer segment created successfully',
            'data' => new CustomerSegmentResource($customerSegment->load('customers'))
        ], 201);
    }

    /**
     * Display the specified customer segment.
     */
    public function show(CustomerSegment $customerSegment): JsonResponse
    {
        return response()->json([
            'data' => new CustomerSegmentResource($customerSegment->load(['customers', 'customerSegmentAssignments']))
        ]);
    }

    /**
     * Update the specified customer segment.
     */
    public function update(UpdateCustomerSegmentRequest $request, CustomerSegment $customerSegment): JsonResponse
    {
        $customerSegment = $this->customerSegmentService->updateCustomerSegment($customerSegment, $request->validated());

        return response()->json([
            'message' => 'Customer segment updated successfully',
            'data' => new CustomerSegmentResource($customerSegment->load('customers'))
        ]);
    }

    /**
     * Remove the specified customer segment.
     */
    public function destroy(CustomerSegment $customerSegment): JsonResponse
    {
        $this->customerSegmentService->deleteCustomerSegment($customerSegment);

        return response()->json([
            'message' => 'Customer segment deleted successfully'
        ]);
    }

    /**
     * Assign customers to segment.
     */
    public function assignCustomers(Request $request, CustomerSegment $customerSegment): JsonResponse
    {
        $request->validate([
            'customer_ids' => 'required|array',
            'customer_ids.*' => 'exists:customers,id'
        ]);

        $this->customerSegmentService->assignCustomersToSegment($customerSegment, $request->customer_ids);

        return response()->json([
            'message' => 'Customers assigned to segment successfully',
            'data' => new CustomerSegmentResource($customerSegment->load('customers'))
        ]);
    }

    /**
     * Remove customers from segment.
     */
    public function removeCustomers(Request $request, CustomerSegment $customerSegment): JsonResponse
    {
        $request->validate([
            'customer_ids' => 'required|array',
            'customer_ids.*' => 'exists:customers,id'
        ]);

        $this->customerSegmentService->removeCustomersFromSegment($customerSegment, $request->customer_ids);

        return response()->json([
            'message' => 'Customers removed from segment successfully',
            'data' => new CustomerSegmentResource($customerSegment->load('customers'))
        ]);
    }

    /**
     * Get segment statistics.
     */
    public function statistics(CustomerSegment $customerSegment): JsonResponse
    {
        $statistics = $this->customerSegmentService->getSegmentStatistics($customerSegment);

        return response()->json([
            'data' => $statistics
        ]);
    }

    /**
     * Get customers in segment.
     */
    public function customers(CustomerSegment $customerSegment, Request $request): JsonResponse
    {
        $customers = $this->customerSegmentService->getCustomersInSegment($customerSegment, $request->all());

        return response()->json([
            'data' => $customers
        ]);
    }
}