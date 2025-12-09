<?php

namespace App\Domains\Purchasing\Events;

use App\Shared\Contracts\IDomainEvent;
use App\Domains\Purchasing\DTOs\PurchaseInvoiceData;

class PurchaseInvoiceCreated implements IDomainEvent
{
    private int $aggregateId;
    private \DateTimeImmutable $occurredOn;
    public PurchaseInvoiceData $data;

    public function __construct(int $aggregateId, PurchaseInvoiceData $data)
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
        return 'PurchaseInvoiceCreated';
    }
}