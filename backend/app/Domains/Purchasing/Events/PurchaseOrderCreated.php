<?php

namespace App\Domains\Purchasing\Events;

use App\Shared\Contracts\IDomainEvent;
use App\Domains\Purchasing\DTOs\PurchaseOrderData;

class PurchaseOrderCreated implements IDomainEvent
{
    private int $aggregateId;
    private \DateTimeImmutable $occurredOn;
    public PurchaseOrderData $data;

    public function __construct(int $aggregateId, PurchaseOrderData $data)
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
        return 'PurchaseOrderCreated';
    }
}