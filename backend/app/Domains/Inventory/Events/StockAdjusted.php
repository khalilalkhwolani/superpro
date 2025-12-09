<?php

namespace App\Domains\Inventory\Events;

use App\Shared\Contracts\IDomainEvent;
use App\Domains\Inventory\DTOs\StockAdjustmentData;

class StockAdjusted implements IDomainEvent
{
    private int $aggregateId;
    private \DateTimeImmutable $occurredOn;
    public StockAdjustmentData $data;

    public function __construct(int $aggregateId, StockAdjustmentData $data)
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
        return 'StockAdjusted';
    }
}