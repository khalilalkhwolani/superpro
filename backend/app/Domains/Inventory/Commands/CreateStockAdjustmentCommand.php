<?php

namespace App\Domains\Inventory\Commands;

use App\Shared\Infrastructure\BaseCommand;
use App\Domains\Inventory\DTOs\StockAdjustmentData;

class CreateStockAdjustmentCommand extends BaseCommand
{
    public StockAdjustmentData $data;

    public function __construct(StockAdjustmentData $data)
    {
        $this->data = $data;
    }
}