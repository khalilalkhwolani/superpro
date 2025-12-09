<?php

namespace App\Domains\Accounting\Application;

use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Domains\Accounting\Domain\Services\AccountingDomainService;
use Illuminate\Support\Facades\DB;

class AccountingApplicationService
{
    public function __construct(
        private AccountingDomainService $domainService
    ) {}

    public function processSalesInvoice(SalesInvoiceData $invoiceData): void
    {
        DB::transaction(function () use ($invoiceData) {
            $this->domainService->createJournalEntryForSales($invoiceData);
        });
    }
}