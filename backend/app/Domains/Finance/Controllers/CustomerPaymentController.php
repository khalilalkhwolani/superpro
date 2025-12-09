<?php

namespace App\Domains\Finance\Controllers;

use App\Domains\Finance\Models\CustomerPayment;
use App\Domains\Finance\Services\CustomerPaymentService;
use App\Domains\Finance\Resources\CustomerPaymentResource;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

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
        Gate::authorize('view-customer-payments');

        $query = CustomerPayment::with(['customer', 'cashAccount', 'journalEntry']);

        // Apply filters
        if ($request->has('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->has('payment_date_from') && $request->has('payment_date_to')) {
            $query->whereBetween('payment_date', [$request->payment_date_from, $request->payment_date_to]);
        }

        if ($request->has('amount_min')) {
            $query->where('amount', '>=', $request->amount_min);
        }

        if ($request->has('amount_max')) {
            $query->where('amount', '<=', $request->amount_max);
        }

        $payments = $query->latest()->paginate($request->get('per_page', 15));

        return response()->json([
            'data' => CustomerPaymentResource::collection($payments),
            'meta' => [
                'total' => $payments->total(),
                'per_page' => $payments->perPage(),
                'current_page' => $payments->currentPage(),
                'last_page' => $payments->lastPage(),
            ]
        ]);
    }

    /**
     * Store a newly created customer payment.
     */
    public function store(Request $request): JsonResponse
    {
        Gate::authorize('create-customer-payment');

        $payment = $this->customerPaymentService->processPayment(
            $request->all(),
            auth()->id()
        );

        return response()->json([
            'message' => 'Customer payment processed successfully',
            'data' => new CustomerPaymentResource($payment)
        ], 201);
    }

    /**
     * Display the specified customer payment.
     */
    public function show(CustomerPayment $customerPayment): JsonResponse
    {
        Gate::authorize('view-customer-payment', $customerPayment);

        return response()->json([
            'data' => new CustomerPaymentResource($customerPayment->load(['customer', 'cashAccount', 'journalEntry']))
        ]);
    }

    /**
     * Get customer outstanding balance.
     */
    public function customerBalance(Request $request): JsonResponse
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
        ]);

        $balance = $this->customerPaymentService->getCustomerOutstandingBalance($request->customer_id);

        return response()->json([
            'customer_id' => $request->customer_id,
            'outstanding_balance' => $balance
        ]);
    }

    /**
     * Get customer payment history.
     */
    public function customerHistory(Request $request): JsonResponse
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
        ]);

        $payments = CustomerPayment::where('customer_id', $request->customer_id)
            ->with(['cashAccount', 'journalEntry'])
            ->latest()
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'data' => CustomerPaymentResource::collection($payments),
            'meta' => [
                'total' => $payments->total(),
                'per_page' => $payments->perPage(),
                'current_page' => $payments->currentPage(),
                'last_page' => $payments->lastPage(),
            ]
        ]);
    }

    /**
     * Get payment summary for a date range.
     */
    public function summary(Request $request): JsonResponse
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
        ]);

        $summary = CustomerPayment::whereBetween('payment_date', [$request->date_from, $request->date_to])
            ->selectRaw('
                COUNT(*) as total_payments,
                SUM(amount) as total_amount,
                AVG(amount) as average_amount,
                MIN(amount) as min_amount,
                MAX(amount) as max_amount
            ')
            ->first();

        return response()->json([
            'period' => [
                'from' => $request->date_from,
                'to' => $request->date_to,
            ],
            'summary' => $summary
        ]);
    }
}