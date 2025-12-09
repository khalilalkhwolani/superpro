<?php

namespace App\Domains\Accounting\Listeners;

use App\Domains\Sales\Events\SalesInvoiceCreated;
use App\Domains\Accounting\Application\AccountingApplicationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class SalesInvoiceAccountingListener implements ShouldQueue
{
    public $queue = 'accounting';

    public function __construct(
        private AccountingApplicationService $accountingAppService
    ) {}

    public function handle(SalesInvoiceCreated $event): void
    {
        try {
            $this->accountingAppService->processSalesInvoice($event->invoiceData);
        } catch (\Exception $e) {
            // Log the error but don't fail the job
            Log::error('Failed to create accounting entry for sales invoice: ' . $e->getMessage(), [
                'sales_invoice_id' => $event->invoiceData->id,
                'invoice_number' => $event->invoiceData->invoice_number,
            ]);

            // Could fire SalesInvoiceAccountingFailed event for compensation
            throw $e;
        }
    }
}