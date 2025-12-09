<?php

namespace App\Domains\Sales\Controllers;

use App\Domains\Sales\Models\CustomerPayment;
use App\Domains\Sales\Services\CustomerPaymentService;
use App\Domains\Sales\Resources\CustomerPaymentResource;
use App\Domains\Sales\Requests\StoreCustomerPaymentRequest;
use App\Domains\Sales\Requests\UpdateCustomerPaymentRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CustomerPaymentController extends Controller
{
    protected $customerPaymentService;

    public function __construct(CustomerPaymentService $customerPaymentService)
    {
        $this->customerPaymentService = $customerPaymentService;
    }

    /**
     * Display a listing of customer payments.
     */
    public function index(Request $request): JsonResponse
    {
        $customerPayments = $this->customerPaymentService->getCustomerPayments($request->all());

        return response()->json([
            'data' => CustomerPaymentResource::collection($customerPayments),
            'meta' => [
                'total' => $customerPayments->total(),
                'per_page' => $customerPayments->perPage(),
                'current_page' => $customerPayments->currentPage(),
                'last_page' => $customerPayments->lastPage(),
            ]
        ]);
    }

    /**
     * Store a newly created customer payment.
     */
    public function store(StoreCustomerPaymentRequest $request): JsonResponse
    {
        $customerPayment = $this->customerPaymentService->createCustomerPayment($request->validated());

        return response()->json([
            'message' => 'Customer payment created successfully',
            'data' => new CustomerPaymentResource($customerPayment->load(['customer', 'salesInvoice']))
        ], 201);
    }

    /**
     * Display the specified customer payment.
     */
    public function show(CustomerPayment $customerPayment): JsonResponse
    {
        return response()->json([
            'data' => new CustomerPaymentResource($customerPayment->load(['customer', 'salesInvoice']))
        ]);
    }

    /**
     * Update the specified customer payment.
     */
    public function update(UpdateCustomerPaymentRequest $request, CustomerPayment $customerPayment): JsonResponse
    {
        $customerPayment = $this->customerPaymentService->updateCustomerPayment($customerPayment, $request->validated());

        return response()->json([
            'message' => 'Customer payment updated successfully',
            'data' => new CustomerPaymentResource($customerPayment->load(['customer', 'salesInvoice']))
        ]);
    }

    /**
     * Remove the specified customer payment.
     */
    public function destroy(CustomerPayment $customerPayment): JsonResponse
    {
        $this->customerPaymentService->deleteCustomerPayment($customerPayment);

        return response()->json([
            'message' => 'Customer payment deleted successfully'
        ]);
    }

    /**
     * Process payment for invoice.
     */
    public function processPayment(Request $request): JsonResponse
    {
        $request->validate([
            'sales_invoice_id' => 'required|exists:sales_invoices,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
            'reference_number' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        $payment = $this->customerPaymentService->processPaymentForInvoice($request->all());

        return response()->json([
            'message' => 'Payment processed successfully',
            'data' => new CustomerPaymentResource($payment->load(['customer', 'salesInvoice']))
        ]);
    }

    /**
     * Get payments by customer.
     */
    public function byCustomer(Request $request, $customerId): JsonResponse
    {
        $payments = $this->customerPaymentService->getPaymentsByCustomer($customerId, $request->all());

        return response()->json([
            'data' => CustomerPaymentResource::collection($payments)
        ]);
    }

    /**
     * Get payments by invoice.
     */
    public function byInvoice($invoiceId): JsonResponse
    {
        $payments = $this->customerPaymentService->getPaymentsByInvoice($invoiceId);

        return response()->json([
            'data' => CustomerPaymentResource::collection($payments)
        ]);
    }
}