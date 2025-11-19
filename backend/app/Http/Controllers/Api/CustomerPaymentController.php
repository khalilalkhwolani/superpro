<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CustomerPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CustomerPaymentController extends Controller
{
    protected $customerPaymentService;

    public function __construct(CustomerPaymentService $customerPaymentService)
    {
        $this->customerPaymentService = $customerPaymentService;
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'cash_account_id' => 'required|exists:chart_of_accounts,id',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = Auth::user();

        try {
            $customerPayment = $this->customerPaymentService->processPayment($request->all(), $user->id);

            return response()->json([
                'message' => 'Customer payment processed successfully and accounting entries created.',
                'customer_payment' => $customerPayment
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to process customer payment.',
                'error' => $e->getMessage()
            ], 422);
        }
    }

    public function index(Request $request)
    {
        $query = \App\Models\CustomerPayment::with(['customer', 'cashAccount', 'journalEntry']);

        if ($request->has('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        $payments = $query->paginate(15);

        return response()->json($payments);
    }

    public function show(\App\Models\CustomerPayment $customerPayment)
    {
        return response()->json($customerPayment->load(['customer', 'cashAccount', 'journalEntry']));
    }

    public function getBalance(\App\Models\Customer $customer)
    {
        $balance = $this->customerPaymentService->getCustomerOutstandingBalance($customer->id);
        return response()->json(['balance' => $balance]);
    }
}