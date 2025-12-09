<?php

namespace App\Domains\Sales\Events;

use App\Shared\Contracts\IDomainEvent;
use App\Domains\Sales\Models\Coupon;
use DateTimeImmutable;

class CouponRedeemed implements IDomainEvent
{
    private DateTimeImmutable $occurredOn;
    public Coupon $coupon;
    public int $customerId;
    public int $orderId;
    public float $discountAmount;

    public function __construct(Coupon $coupon, int $customerId, int $orderId, float $discountAmount)
    {
        $this->coupon = $coupon;
        $this->customerId = $customerId;
        $this->orderId = $orderId;
        $this->discountAmount = $discountAmount;
        $this->occurredOn = new DateTimeImmutable();
    }

    public function getAggregateId(): string
    {
        return (string) $this->coupon->id;
    }

    public function getOccurredOn(): DateTimeImmutable
    {
        return $this->occurredOn;
    }

    public function getEventName(): string
    {
        return 'CouponRedeemed';
    }

    public function toArray(): array
    {
        return [
            'coupon_id' => $this->coupon->id,
            'coupon_code' => $this->coupon->code,
            'customer_id' => $this->customerId,
            'order_id' => $this->orderId,
            'discount_amount' => $this->discountAmount,
            'occurred_on' => $this->occurredOn->format('Y-m-d H:i:s'),
        ];
    }
}