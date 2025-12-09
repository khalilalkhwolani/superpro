<?php

namespace App\Domains\Sales\Events;

use App\Domains\Sales\Models\CustomerPayment;
use App\Domains\Sales\Models\SalesInvoice;
use App\Shared\Contracts\IDomainEvent;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PaymentReceived implements IDomainEvent
{
    use Dispatchable, SerializesModels;

    public CustomerPayment $payment;
    public SalesInvoice $salesInvoice;
    private int $aggregateId;
    private \DateTimeImmutable $occurredOn;

    public function __construct(CustomerPayment $payment, SalesInvoice $salesInvoice)
    {
        $this->payment = $payment;
        $this->salesInvoice = $salesInvoice;
        $this->aggregateId = $payment->id;
        $this->occurredOn = new \DateTimeImmutable();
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
        return 'PaymentReceived';
    }
}