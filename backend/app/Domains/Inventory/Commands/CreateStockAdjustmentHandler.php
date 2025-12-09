<?php

namespace App\Domains\Inventory\Commands;

use App\Domains\Inventory\DTOs\StockAdjustmentData;
use App\Domains\Inventory\Repositories\InventoryRepositoryInterface;
use App\Domains\Inventory\Services\InventoryService;
use App\Shared\Contracts\IEventDispatcher;
use App\Domains\Inventory\Events\StockAdjusted;

class CreateStockAdjustmentHandler
{
    private InventoryRepositoryInterface $repository;
    private InventoryService $service;
    private IEventDispatcher $eventDispatcher;

    public function __construct(
        InventoryRepositoryInterface $repository,
        InventoryService $service,
        IEventDispatcher $eventDispatcher
    ) {
        $this->repository = $repository;
        $this->service = $service;
        $this->eventDispatcher = $eventDispatcher;
    }

    public function handle(CreateStockAdjustmentCommand $command): int
    {
        $data = $command->data;

        // Business logic validation
        $this->service->validateStockAdjustmentData($data);

        // Create adjustment
        $adjustment = $this->repository->createStockAdjustment($data);

        // Apply the adjustment to inventory
        $this->service->applyStockAdjustment($adjustment);

        // Dispatch event
        $event = new StockAdjusted($adjustment->id, $data);
        $this->eventDispatcher->dispatch($event);

        return $adjustment->id;
    }
}