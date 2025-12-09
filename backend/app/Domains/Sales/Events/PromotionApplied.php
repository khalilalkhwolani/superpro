<?php

namespace App\Domains\Sales\Events;

use App\Shared\Contracts\IDomainEvent;
use App\Domains\Sales\Models\Promotion;
use DateTimeImmutable;

class PromotionApplied implements IDomainEvent
{
    private DateTimeImmutable $occurredOn;
    public Promotion $promotion;
    public int $customerId;
    public int $orderId;
    public float $discountAmount;

    public function __construct(Promotion $promotion, int $customerId, int $orderId, float $discountAmount)
    {
        $this->promotion = $promotion;
        $this->customerId = $customerId;
        $this->orderId = $orderId;
        $this->discountAmount = $discountAmount;
        $this->occurredOn = new DateTimeImmutable();
    }

    public function getAggregateId(): string
    {
        return (string) $this->promotion->id;
    }

    public function getOccurredOn(): DateTimeImmutable
    {
        return $this->occurredOn;
    }

    public function getEventName(): string
    {
        return 'PromotionApplied';
    }

    public function toArray(): array
    {
        return [
            'promotion_id' => $this->promotion->id,
            'promotion_name' => $this->promotion->name,
            'customer_id' => $this->customerId,
            'order_id' => $this->orderId,
            'discount_amount' => $this->discountAmount,
            'occurred_on' => $this->occurredOn->format('Y-m-d H:i:s'),
        ];
    }
}