<?php

namespace App\Domains\Purchasing\Commands;

use App\Domains\Purchasing\Models\PurchaseInvoice;
use App\Domains\Purchasing\Repositories\PurchaseInvoiceRepositoryInterface;
use App\Domains\Purchasing\Events\PurchaseInvoiceCreated;
use App\Shared\Contracts\IEventDispatcher;

class CreatePurchaseInvoiceHandler
{
    private PurchaseInvoiceRepositoryInterface $purchaseInvoiceRepository;
    private IEventDispatcher $eventDispatcher;

    public function __construct(
        PurchaseInvoiceRepositoryInterface $purchaseInvoiceRepository,
        IEventDispatcher $eventDispatcher
    ) {
        $this->purchaseInvoiceRepository = $purchaseInvoiceRepository;
        $this->eventDispatcher = $eventDispatcher;
    }

    public function handle(CreatePurchaseInvoiceCommand $command): int
    {
        // Create the purchase invoice
        $purchaseInvoice = $this->purchaseInvoiceRepository->create($command->data);

        // Fire domain event
        $event = new PurchaseInvoiceCreated($purchaseInvoice->id, $command->data);
        $this->eventDispatcher->dispatch($event);

        return $purchaseInvoice->id;
    }
}