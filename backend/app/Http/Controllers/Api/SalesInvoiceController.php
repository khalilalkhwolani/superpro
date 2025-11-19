<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SalesInvoice;
use App\Actions\CreateSalesInvoiceAction;
use App\Http\Requests\StoreSalesInvoiceRequest;
use App\Http\Resources\SalesInvoiceResource;
use Illuminate\Http\Request;

class SalesInvoiceController extends Controller
{
    public function index()
    {
        $salesInvoices = SalesInvoice::with(['customer', 'branch', 'user'])->paginate(15);
        return response()->json($salesInvoices);
    }

    public function store(StoreSalesInvoiceRequest $request, CreateSalesInvoiceAction $action)
    {
        try {
            $invoice = $action->execute($request->validated());
            return (new SalesInvoiceResource($invoice))->response()->setStatusCode(201);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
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