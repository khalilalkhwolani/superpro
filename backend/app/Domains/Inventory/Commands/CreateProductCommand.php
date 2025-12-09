<?php

namespace App\Domains\Inventory\Commands;

use App\Shared\Infrastructure\BaseCommand;

class CreateProductCommand extends BaseCommand
{
    public array $productData;

    public function __construct(array $productData)
    {
        $this->productData = $productData;
    }
}