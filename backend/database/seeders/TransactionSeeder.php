<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use \App\Domains\Purchasing\Models\PurchaseOrder;
use \App\Domains\Purchasing\Models\PurchaseOrderItem;
use \App\Domains\Sales\Models\SalesInvoice;
use \App\Domains\Sales\Models\SalesInvoiceItem;
use \App\Domains\Inventory\Models\Product;
use \App\Domains\Purchasing\Models\Supplier;
use \App\Domains\Sales\Models\Customer;
use \App\Domains\HumanResources\Models\User;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        // TODO: Implement transaction seeding after fixing factories
        // For now, skip to allow basic seeding to work
    }
}