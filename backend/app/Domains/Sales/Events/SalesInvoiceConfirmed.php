<?php

namespace App\Domains\Sales\Events;

use App\Shared\Contracts\IDomainEvent;

class SalesInvoiceConfirmed implements IDomainEvent
{
    public int $salesInvoiceId;
    public string $invoiceNumber;

    public function __construct(int $salesInvoiceId, string $invoiceNumber)
    {
        $this->salesInvoiceId = $salesInvoiceId;
        $this->invoiceNumber = $invoiceNumber;
    }

    public function getAggregateId(): string
    {
        return (string) $this->salesInvoiceId;
    }

    public function getEventName(): string
    {
        return 'sales_invoice_confirmed';
    }

    public function getOccurredOn(): \DateTimeImmutable
    {
        return \DateTimeImmutable::createFromMutable(now());
    }

    public function toArray(): array
    {
        return [
            'sales_invoice_id' => $this->salesInvoiceId,
            'invoice_number' => $this->invoiceNumber,
            'occurred_at' => $this->getOccurredOn()->format('Y-m-d H:i:s'),
        ];
    }
}