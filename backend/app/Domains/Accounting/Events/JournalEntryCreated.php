<?php

namespace App\Domains\Accounting\Events;

use App\Shared\Contracts\IDomainEvent;
use App\Domains\Accounting\DTOs\JournalEntryData;

class JournalEntryCreated implements IDomainEvent
{
    private int $aggregateId;
    private \DateTimeImmutable $occurredOn;
    public JournalEntryData $data;

    public function __construct(int $aggregateId, JournalEntryData $data)
    {
        $this->aggregateId = $aggregateId;
        $this->occurredOn = new \DateTimeImmutable();
        $this->data = $data;
    }

    public function getAggregateId(): string
    {
        return (string) $this->aggregateId;
    }

    public function getOccurredOn(): \DateTimeImmutable
    {
        return $this->occurredOn;
    }

    public function getEventName(): string
    {
        return 'JournalEntryCreated';
    }
}