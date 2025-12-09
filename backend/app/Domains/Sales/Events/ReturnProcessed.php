<?php

namespace App\Domains\Sales\Events;

use App\Shared\Contracts\IDomainEvent;
use App\Domains\Sales\Models\SalesReturn;
use DateTimeImmutable;

class ReturnProcessed implements IDomainEvent
{
    private DateTimeImmutable $occurredOn;
    public SalesReturn $salesReturn;

    public function __construct(SalesReturn $salesReturn)
    {
        $this->salesReturn = $salesReturn;
        $this->occurredOn = new DateTimeImmutable();
    }

    public function getAggregateId(): string
    {
        return (string) $this->salesReturn->id;
    }

    public function getOccurredOn(): DateTimeImmutable
    {
        return $this->occurredOn;
    }

    public function getEventName(): string
    {
        return 'ReturnProcessed';
    }

    public function toArray(): array
    {
        return [
            'sales_return_id' => $this->salesReturn->id,
            'return_number' => $this->salesReturn->return_number,
            'total_amount' => $this->salesReturn->total_amount,
            'processed_at' => $this->salesReturn->processed_at?->format('Y-m-d H:i:s'),
            'occurred_on' => $this->occurredOn->format('Y-m-d H:i:s'),
        ];
    }
}