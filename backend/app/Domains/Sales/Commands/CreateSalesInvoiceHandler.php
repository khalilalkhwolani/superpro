<?php

namespace App\Domains\Sales\Commands;

use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Domains\Sales\Repositories\SalesInvoiceRepositoryInterface;
use App\Domains\Sales\Services\SalesInvoiceService;
use App\Shared\Contracts\IEventDispatcher;
use App\Domains\Sales\Events\SalesInvoiceCreated;

class CreateSalesInvoiceHandler
{
    private SalesInvoiceRepositoryInterface $repository;
    private SalesInvoiceService $service;
    private IEventDispatcher $eventDispatcher;

    public function __construct(
        SalesInvoiceRepositoryInterface $repository,
        SalesInvoiceService $service,
        IEventDispatcher $eventDispatcher
    ) {
        $this->repository = $repository;
        $this->service = $service;
        $this->eventDispatcher = $eventDispatcher;
    }

    public function handle(CreateSalesInvoiceCommand $command): int
    {
        $data = $command->data;

        // Business logic validation
        $this->service->validateSalesInvoiceData($data);

        // Create invoice
        $invoice = $this->repository->create($data);

        // Dispatch event
        $event = new SalesInvoiceCreated($invoice->id, $data);
        $this->eventDispatcher->dispatch($event);

        return $invoice->id;
    }
}