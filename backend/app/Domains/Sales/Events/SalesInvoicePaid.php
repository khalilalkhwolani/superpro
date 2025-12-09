<?php

namespace App\Domains\Sales\Events;

use App\Shared\Contracts\IDomainEvent;

class SalesInvoicePaid implements IDomainEvent
{
    public int $salesInvoiceId;
    public string $invoiceNumber;
    public float $paidAmount;

    public function __construct(int $salesInvoiceId, string $invoiceNumber, float $paidAmount)
    {
        $this->salesInvoiceId = $salesInvoiceId;
        $this->invoiceNumber = $invoiceNumber;
        $this->paidAmount = $paidAmount;
    }

    public function getAggregateId(): string
    {
        return (string) $this->salesInvoiceId;
    }

    public function getEventName(): string
    {
        return 'sales_invoice_paid';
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
            'paid_amount' => $this->paidAmount,
            'occurred_at' => $this->getOccurredOn()->format('Y-m-d H:i:s'),
        ];
    }
}