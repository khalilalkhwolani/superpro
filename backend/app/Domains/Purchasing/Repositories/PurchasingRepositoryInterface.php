<?php

namespace App\Domains\Purchasing\Repositories;

use App\Domains\Purchasing\DTOs\PurchaseOrderData;
use App\Domains\Purchasing\DTOs\PurchaseInvoiceData;
use App\Domains\Purchasing\DTOs\SupplierData;

interface PurchasingRepositoryInterface
{
    public function createPurchaseOrder(PurchaseOrderData $data): \App\Models\PurchaseOrder;
    public function findPurchaseOrder(int $id): ?\App\Models\PurchaseOrder;
    public function createPurchaseInvoice(PurchaseInvoiceData $data): \App\Models\PurchaseInvoice;
    public function findPurchaseInvoice(int $id): ?\App\Models\PurchaseInvoice;
    public function createSupplier(SupplierData $data): \App\Domains\Purchasing\Models\Supplier;
    public function findSupplier(int $id): ?\App\Domains\Purchasing\Models\Supplier;
}