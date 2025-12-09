<?php

namespace App\Domains\Purchasing\Commands;

use App\Shared\Infrastructure\BaseCommand;
use App\Domains\Purchasing\DTOs\PurchaseInvoiceData;

class CreatePurchaseInvoiceCommand extends BaseCommand
{
    public PurchaseInvoiceData $data;

    public function __construct(PurchaseInvoiceData $data)
    {
        $this->data = $data;
    }
}