<?php

namespace App\Domains\Sales\Events;

use App\Shared\Contracts\IDomainEvent;
use App\Domains\Sales\Models\SalesOrder;
use DateTimeImmutable;

class SalesOrderCreated implements IDomainEvent
{
    private DateTimeImmutable $occurredOn;
    public SalesOrder $salesOrder;

    public function __construct(SalesOrder $salesOrder)
    {
        $this->salesOrder = $salesOrder;
        $this->occurredOn = new DateTimeImmutable();
    }

    public function getAggregateId(): string
    {
        return (string) $this->salesOrder->id;
    }

    public function getOccurredOn(): DateTimeImmutable
    {
        return $this->occurredOn;
    }

    public function getEventName(): string
    {
        return 'SalesOrderCreated';
    }

    public function toArray(): array
    {
        return [
            'sales_order_id' => $this->salesOrder->id,
            'order_number' => $this->salesOrder->order_number,
            'customer_id' => $this->salesOrder->customer_id,
            'total_amount' => $this->salesOrder->total_amount,
            'occurred_on' => $this->occurredOn->format('Y-m-d H:i:s'),
        ];
    }
}