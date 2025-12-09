<?php

namespace App\Domains\Sales\Commands;

use App\Shared\Infrastructure\BaseCommand;
use App\Domains\Sales\DTOs\SalesInvoiceData;

class CreateSalesInvoiceCommand extends BaseCommand
{
    public SalesInvoiceData $data;

    public function __construct(SalesInvoiceData $data)
    {
        $this->data = $data;
    }
}