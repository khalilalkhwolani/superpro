<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SupplierPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class SupplierPaymentController extends Controller
{
    protected $supplierPaymentService;

    public function __construct(SupplierPaymentService $supplierPaymentService)
    {
        $this->supplierPaymentService = $supplierPaymentService;
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'supplier_id' => 'required|exists:suppliers,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method_account_id' => 'required|exists:chart_of_accounts,id',
            'payment_date' => 'nullable|date|before_or_equal:today',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = Auth::user();

        $supplierPayment = $this->supplierPaymentService->processPayment([
            'supplier_id' => $request->supplier_id,
            'amount' => $request->amount,
            'payment_method_account_id' => $request->payment_method_account_id,
            'payment_date' => $request->payment_date,
            'notes' => $request->notes,
        ], $user->id);

        return response()->json([
            'message' => 'Supplier payment processed successfully and accounting entries created.',
            'supplier_payment' => $supplierPayment->load(['supplier', 'user', 'paymentMethodAccount', 'journalEntry'])
        ], 201);
    }
}
