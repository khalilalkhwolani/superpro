<?php

namespace App\Domains\Sales\Events;

use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Shared\Contracts\IDomainEvent;
use Illuminate\Foundation\Events\Dispatchable;

class SalesInvoiceCreated implements IDomainEvent
{
    use Dispatchable;

    public SalesInvoiceData $invoiceData;

    public function __construct(SalesInvoiceData $invoiceData)
    {
        $this->invoiceData = $invoiceData;
    }

    public function getAggregateId(): string
    {
        return (string) $this->invoiceData->id;
    }

    public function getEventName(): string
    {
        return 'sales_invoice_created';
    }

    public function getOccurredOn(): \DateTimeImmutable
    {
        return \DateTimeImmutable::createFromMutable(now());
    }

    public function toArray(): array
    {
        return [
            'invoice_data' => $this->invoiceData->toArray(),
            'occurred_at' => $this->getOccurredOn()->format('Y-m-d H:i:s'),
        ];
    }
}