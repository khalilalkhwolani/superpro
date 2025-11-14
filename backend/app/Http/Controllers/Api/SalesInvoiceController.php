<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SalesInvoice;
use App\Services\SalesInvoiceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class SalesInvoiceController extends Controller
{
    protected $salesInvoiceService;

    public function __construct(SalesInvoiceService $salesInvoiceService)
    {
        $this->salesInvoiceService = $salesInvoiceService;
    }

    public function index()
    {
        $salesInvoices = SalesInvoice::with(['customer', 'branch', 'user'])->paginate(15);
        return response()->json($salesInvoices);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',
            'branch_id' => 'required|exists:branches,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date|after:invoice_date',
            'cash_register_id' => 'nullable|exists:cash_registers,id',
            'cash_register_session_id' => 'nullable|exists:cash_sessions,id',
            'source' => 'nullable|in:pos,online,mobile,api',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
            'items.*.discount_amount' => 'nullable|numeric|min:0',
            'items.*.tax_percent' => 'nullable|numeric|min:0',
            'items.*.tax_amount' => 'nullable|numeric|min:0',
            'items.*.total' => 'required|numeric|min:0',
            'coupon_code' => 'nullable|string|exists:coupons,code',
            'loyalty_points_to_redeem' => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = Auth::user();

        $salesInvoice = $this->salesInvoiceService->createInvoice($request->all(), $user->id);

        return response()->json($salesInvoice->load(['customer', 'branch', 'user', 'salesInvoiceItems.product']), 201);
    }

    public function show(SalesInvoice $salesInvoice)
    {
        return response()->json($salesInvoice->load(['customer', 'branch', 'user', 'salesInvoiceItems.product']));
    }

    public function update(Request $request, SalesInvoice $salesInvoice)
    {
        $validator = Validator::make($request->all(), [
            'customer_id' => 'sometimes|exists:customers,id',
            'branch_id' => 'sometimes|exists:branches,id',
            'invoice_date' => 'sometimes|date',
            'due_date' => 'nullable|date|after:invoice_date',
            'cash_register_id' => 'nullable|exists:cash_registers,id',
            'cash_register_session_id' => 'nullable|exists:cash_sessions,id',
            'status' => 'sometimes|in:draft,confirmed,paid,partially_paid,overdue,cancelled,returned',
            'source' => 'nullable|in:pos,online,mobile,api',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $salesInvoice->update($request->only([
            'customer_id',
            'branch_id',
            'invoice_date',
            'due_date',
            'cash_register_id',
            'cash_register_session_id',
            'status',
            'source',
            'notes',
        ]));

        return response()->json($salesInvoice->load(['customer', 'branch', 'user']));
    }

    public function destroy(SalesInvoice $salesInvoice)
    {
        $salesInvoice->delete();
        return response()->json(null, 204);
    }
}