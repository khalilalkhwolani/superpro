<?php

namespace App\Domains\Sales\Application;

use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Domains\Sales\Domain\Services\SalesInvoiceDomainService;
use App\Domains\Sales\Events\SalesInvoiceCreated;
use Illuminate\Support\Facades\DB;

class SalesInvoiceApplicationService
{
    public function __construct(
        private SalesInvoiceDomainService $domainService
    ) {}

    public function createSalesInvoice(array $data): SalesInvoiceData
    {
        $invoiceData = DB::transaction(function () use ($data) {
            // Create invoice using domain service
            return $this->domainService->createInvoice($data);
        });

        // Fire domain event with rich data after transaction commits
        SalesInvoiceCreated::dispatch($invoiceData);

        return $invoiceData;
    }
}