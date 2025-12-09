<?php

namespace App\Domains\Purchasing\Commands;

use App\Domains\Purchasing\Models\PurchaseOrder;
use App\Domains\Purchasing\Repositories\PurchaseOrderRepositoryInterface;
use App\Domains\Purchasing\Events\PurchaseOrderCreated;
use App\Shared\Contracts\IEventDispatcher;

class CreatePurchaseOrderHandler
{
    private PurchaseOrderRepositoryInterface $purchaseOrderRepository;
    private IEventDispatcher $eventDispatcher;

    public function __construct(
        PurchaseOrderRepositoryInterface $purchaseOrderRepository,
        IEventDispatcher $eventDispatcher
    ) {
        $this->purchaseOrderRepository = $purchaseOrderRepository;
        $this->eventDispatcher = $eventDispatcher;
    }

    public function handle(CreatePurchaseOrderCommand $command): int
    {
        // Create the purchase order
        $purchaseOrder = $this->purchaseOrderRepository->create($command->data);

        // Fire domain event
        $event = new PurchaseOrderCreated($purchaseOrder->id, $command->data);
        $this->eventDispatcher->dispatch($event);

        return $purchaseOrder->id;
    }
}