<?php

namespace App\Domains\Accounting\Commands;

use App\Domains\Accounting\DTOs\JournalEntryData;
use App\Domains\Accounting\Repositories\AccountingRepositoryInterface;
use App\Domains\Accounting\Services\AccountingService;
use App\Shared\Contracts\IEventDispatcher;
use App\Domains\Accounting\Events\JournalEntryCreated;

class CreateJournalEntryHandler
{
    private AccountingRepositoryInterface $repository;
    private AccountingService $service;
    private IEventDispatcher $eventDispatcher;

    public function __construct(
        AccountingRepositoryInterface $repository,
        AccountingService $service,
        IEventDispatcher $eventDispatcher
    ) {
        $this->repository = $repository;
        $this->service = $service;
        $this->eventDispatcher = $eventDispatcher;
    }

    public function handle(CreateJournalEntryCommand $command): int
    {
        $data = $command->data;

        // Business logic validation
        $this->service->validateJournalEntryData($data);

        // Create journal entry
        $journalEntry = $this->repository->createJournalEntry($data);

        // Dispatch event
        $event = new JournalEntryCreated($journalEntry->id, $data);
        $this->eventDispatcher->dispatch($event);

        return $journalEntry->id;
    }
}