<?php

namespace App\Domains\Finance\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Finance\Models\PaymentVoucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PaymentVoucherController extends Controller
{
    public function index()
    {
        $vouchers = PaymentVoucher::with(['supplier', 'journalEntry'])->paginate(15);
        return response()->json($vouchers);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'supplier_id' => 'required|exists:suppliers,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,bank_transfer,check',
            'reference_number' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'bank_account_id' => 'nullable|exists:chart_of_accounts,id',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $voucher = PaymentVoucher::create([
            'supplier_id' => $request->supplier_id,
            'amount' => $request->amount,
            'payment_date' => $request->payment_date,
            'payment_method' => $request->payment_method,
            'reference_number' => $request->reference_number,
            'description' => $request->description,
            'bank_account_id' => $request->bank_account_id,
            'created_by' => auth()->id(),
        ]);

        return response()->json($voucher->load(['supplier', 'journalEntry']), 201);
    }

    public function show(PaymentVoucher $paymentVoucher)
    {
        return response()->json($paymentVoucher->load(['supplier', 'journalEntry']));
    }

    public function update(Request $request, PaymentVoucher $paymentVoucher)
    {
        $validator = Validator::make($request->all(), [
            'supplier_id' => 'required|exists:suppliers,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,bank_transfer,check',
            'reference_number' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'bank_account_id' => 'nullable|exists:chart_of_accounts,id',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $paymentVoucher->update($request->only([
            'supplier_id',
            'amount',
            'payment_date',
            'payment_method',
            'reference_number',
            'description',
            'bank_account_id',
        ]));

        return response()->json($paymentVoucher->load(['supplier', 'journalEntry']));
    }

    public function destroy(PaymentVoucher $paymentVoucher)
    {
        $paymentVoucher->delete();
        return response()->json(null, 204);
    }
}