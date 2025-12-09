<?php

namespace App\Domains\Purchasing\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Purchasing\Resources\PurchaseInvoiceResource;
use App\Domains\Purchasing\Models\PurchaseInvoice;
use App\Domains\Purchasing\Services\PurchaseInvoiceService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PurchaseInvoiceController extends Controller
{
    protected $purchaseInvoiceService;

    public function __construct(PurchaseInvoiceService $purchaseInvoiceService)
    {
        $this->purchaseInvoiceService = $purchaseInvoiceService;
    }

    /**
     * Display a listing of purchase invoices.
     */
    public function index(Request $request): JsonResponse
    {
        $invoices = $this->purchaseInvoiceService->getAllPurchaseInvoices($request);

        return response()->json([
            'data' => PurchaseInvoiceResource::collection($invoices),
            'meta' => [
                'current_page' => $invoices->currentPage(),
                'last_page' => $invoices->lastPage(),
                'per_page' => $invoices->perPage(),
                'total' => $invoices->total(),
            ],
        ]);
    }

    /**
     * Store a newly created purchase invoice.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $invoice = $this->purchaseInvoiceService->createPurchaseInvoice(
                $request->all(),
                $request->user()->id
            );

            return response()->json(
                new PurchaseInvoiceResource($invoice->load(['supplier', 'creator'])),
                201
            );
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    /**
     * Display the specified purchase invoice.
     */
    public function show(PurchaseInvoice $invoice): JsonResponse
    {
        return response()->json(
            new PurchaseInvoiceResource($invoice->load(['supplier', 'creator']))
        );
    }

    /**
     * Update the specified purchase invoice.
     */
    public function update(Request $request, PurchaseInvoice $invoice): JsonResponse
    {
        try {
            $updatedInvoice = $this->purchaseInvoiceService->updatePurchaseInvoice(
                $invoice,
                $request->all()
            );

            return response()->json(
                new PurchaseInvoiceResource($updatedInvoice->load(['supplier', 'creator']))
            );
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    /**
     * Remove the specified purchase invoice.
     */
    public function destroy(PurchaseInvoice $invoice): JsonResponse
    {
        try {
            $this->purchaseInvoiceService->deletePurchaseInvoice($invoice);

            return response()->json(['message' => 'Purchase invoice deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}