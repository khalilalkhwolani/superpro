<?php

namespace App\Domains\Sales\Controllers;

use App\Domains\Sales\Models\SalesInvoice;
use App\Domains\Sales\Services\SalesInvoiceService;
use App\Domains\Sales\Resources\SalesInvoiceResource;
use App\Domains\Sales\Requests\StoreSalesInvoiceRequest;
use App\Domains\Sales\Requests\UpdateSalesInvoiceRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SalesInvoiceController extends Controller
{
    protected $salesInvoiceService;

    public function __construct(SalesInvoiceService $salesInvoiceService)
    {
        $this->salesInvoiceService = $salesInvoiceService;
    }

    /**
     * Display a listing of sales invoices.
     */
    public function index(Request $request): JsonResponse
    {
        $salesInvoices = $this->salesInvoiceService->getSalesInvoices($request->all());

        return response()->json([
            'data' => SalesInvoiceResource::collection($salesInvoices),
            'meta' => [
                'total' => $salesInvoices->total(),
                'per_page' => $salesInvoices->perPage(),
                'current_page' => $salesInvoices->currentPage(),
                'last_page' => $salesInvoices->lastPage(),
            ]
        ]);
    }

    /**
     * Store a newly created sales invoice.
     */
    public function store(StoreSalesInvoiceRequest $request): JsonResponse
    {
        $salesInvoice = $this->salesInvoiceService->createSalesInvoice($request->validated());

        return response()->json([
            'message' => 'Sales invoice created successfully',
            'data' => new SalesInvoiceResource($salesInvoice->load(['salesInvoiceItems.product', 'customer']))
        ], 201);
    }

    /**
     * Display the specified sales invoice.
     */
    public function show(SalesInvoice $salesInvoice): JsonResponse
    {
        return response()->json([
            'data' => new SalesInvoiceResource($salesInvoice->load([
                'salesInvoiceItems.product',
                'customer',
                'salesOrder',
                'customerPayments'
            ]))
        ]);
    }

    /**
     * Update the specified sales invoice.
     */
    public function update(UpdateSalesInvoiceRequest $request, SalesInvoice $salesInvoice): JsonResponse
    {
        $salesInvoice = $this->salesInvoiceService->updateSalesInvoice($salesInvoice, $request->validated());

        return response()->json([
            'message' => 'Sales invoice updated successfully',
            'data' => new SalesInvoiceResource($salesInvoice->load(['salesInvoiceItems.product', 'customer']))
        ]);
    }

    /**
     * Remove the specified sales invoice.
     */
    public function destroy(SalesInvoice $salesInvoice): JsonResponse
    {
        $this->salesInvoiceService->deleteSalesInvoice($salesInvoice);

        return response()->json([
            'message' => 'Sales invoice deleted successfully'
        ]);
    }

    /**
     * Mark invoice as paid.
     */
    public function markAsPaid(SalesInvoice $salesInvoice): JsonResponse
    {
        $salesInvoice = $this->salesInvoiceService->markAsPaid($salesInvoice);

        return response()->json([
            'message' => 'Sales invoice marked as paid successfully',
            'data' => new SalesInvoiceResource($salesInvoice)
        ]);
    }

    /**
     * Add payment to invoice.
     */
    public function addPayment(Request $request, SalesInvoice $salesInvoice): JsonResponse
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
            'reference_number' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        $payment = $this->salesInvoiceService->addPayment($salesInvoice, $request->all());

        return response()->json([
            'message' => 'Payment added successfully',
            'data' => $payment
        ]);
    }

    /**
     * Get invoice items.
     */
    public function items(SalesInvoice $salesInvoice): JsonResponse
    {
        return response()->json([
            'data' => $salesInvoice->salesInvoiceItems()->with('product')->get()
        ]);
    }

    /**
     * Get invoice payments.
     */
    public function payments(SalesInvoice $salesInvoice): JsonResponse
    {
        return response()->json([
            'data' => $salesInvoice->customerPayments
        ]);
    }

    /**
     * Generate PDF for invoice.
     */
    public function generatePdf(SalesInvoice $salesInvoice): JsonResponse
    {
        $pdf = $this->salesInvoiceService->generatePdf($salesInvoice);

        return response()->json([
            'message' => 'PDF generated successfully',
            'pdf_url' => $pdf['url']
        ]);
    }
}