<?php

namespace App\Services;

use App\Models\SalesInvoice;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Facades\Activity;
use App\Models\User;

class SalesReturnService
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    public function processReturn(array $data, int $userId): void
    {
        DB::transaction(function () use ($data, $userId) {
            $salesInvoice = SalesInvoice::findOrFail($data['sales_invoice_id']);

            // Increase stock
            $this->inventoryService->receiveSalesReturnItems(
                $salesInvoice,
                $data['items'],
                $data['warehouse_id'],
                $userId,
                $data['reason']
            );

            // Calculate total return amount
            $returnAmount = collect($data['items'])->sum(function ($item) {
                return $item['return_quantity'] * $item['unit_price'];
            });

            // Adjust customer ledger (decrease accounts receivable)
            $customer = $salesInvoice->customer;
            $customer->decrement('current_balance', $returnAmount);

            // Log activity
            Activity::performedOn($salesInvoice)
                ->causedBy(User::find($userId))
                ->log("Sales Return processed for Invoice {$salesInvoice->invoice_number}");
        });
    }
}