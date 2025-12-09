<?php

namespace App\Domains\Sales\Controllers;

use App\Domains\Sales\Models\Customer;
use App\Domains\Sales\Services\CustomerService;
use App\Domains\Sales\Resources\CustomerResource;
use App\Domains\Sales\Requests\StoreCustomerRequest;
use App\Domains\Sales\Requests\UpdateCustomerRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CustomerController extends Controller
{
    protected $customerService;

    public function __construct(CustomerService $customerService)
    {
        $this->customerService = $customerService;
    }

    /**
     * Display a listing of customers.
     */
    public function index(Request $request): JsonResponse
    {
        $customers = $this->customerService->getCustomers($request->all());

        return response()->json([
            'data' => CustomerResource::collection($customers),
            'meta' => [
                'total' => $customers->total(),
                'per_page' => $customers->perPage(),
                'current_page' => $customers->currentPage(),
                'last_page' => $customers->lastPage(),
            ]
        ]);
    }

    /**
     * Store a newly created customer.
     */
    public function store(StoreCustomerRequest $request): JsonResponse
    {
        $customer = $this->customerService->createCustomer($request->validated());

        return response()->json([
            'message' => 'Customer created successfully',
            'data' => new CustomerResource($customer->load(['customerSegments', 'salesInvoices']))
        ], 201);
    }

    /**
     * Display the specified customer.
     */
    public function show(Customer $customer): JsonResponse
    {
        return response()->json([
            'data' => new CustomerResource($customer->load([
                'customerSegments',
                'salesInvoices.salesInvoiceItems',
                'customerPayments',
                'salesReturns'
            ]))
        ]);
    }

    /**
     * Update the specified customer.
     */
    public function update(UpdateCustomerRequest $request, Customer $customer): JsonResponse
    {
        $customer = $this->customerService->updateCustomer($customer, $request->validated());

        return response()->json([
            'message' => 'Customer updated successfully',
            'data' => new CustomerResource($customer->load(['customerSegments']))
        ]);
    }

    /**
     * Remove the specified customer.
     */
    public function destroy(Customer $customer): JsonResponse
    {
        $this->customerService->deleteCustomer($customer);

        return response()->json([
            'message' => 'Customer deleted successfully'
        ]);
    }

    /**
     * Get customer segments for the specified customer.
     */
    public function segments(Customer $customer): JsonResponse
    {
        return response()->json([
            'data' => $customer->customerSegments
        ]);
    }

    /**
     * Assign customer to segments.
     */
    public function assignSegments(Request $request, Customer $customer): JsonResponse
    {
        $request->validate([
            'segment_ids' => 'required|array',
            'segment_ids.*' => 'exists:customer_segments,id'
        ]);

        $this->customerService->assignToSegments($customer, $request->segment_ids);

        return response()->json([
            'message' => 'Customer assigned to segments successfully',
            'data' => new CustomerResource($customer->load(['customerSegments']))
        ]);
    }

    /**
     * Get customer sales history.
     */
    public function salesHistory(Customer $customer): JsonResponse
    {
        $salesHistory = $this->customerService->getCustomerSalesHistory($customer);

        return response()->json([
            'data' => $salesHistory
        ]);
    }

    /**
     * Get customer payment history.
     */
    public function paymentHistory(Customer $customer): JsonResponse
    {
        $payments = $customer->customerPayments()->with('salesInvoice')->latest()->get();

        return response()->json([
            'data' => $payments
        ]);
    }
}