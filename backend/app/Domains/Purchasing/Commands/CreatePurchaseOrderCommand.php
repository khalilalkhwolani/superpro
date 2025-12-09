<?php

namespace App\Domains\Purchasing\Commands;

use App\Shared\Infrastructure\BaseCommand;
use App\Domains\Purchasing\DTOs\PurchaseOrderData;

class CreatePurchaseOrderCommand extends BaseCommand
{
    public PurchaseOrderData $data;

    public function __construct(PurchaseOrderData $data)
    {
        $this->data = $data;
    }
}