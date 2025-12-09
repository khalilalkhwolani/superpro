<?php

namespace App\Domains\Purchasing\Events;

use App\Domains\Purchasing\DTOs\GoodsReceiptData;
use App\Shared\Contracts\IDomainEvent;

class GoodsReceiptCreated implements IDomainEvent
{
    public GoodsReceiptData $receiptData;

    public function __construct(GoodsReceiptData $receiptData)
    {
        $this->receiptData = $receiptData;
    }

    public function getAggregateId(): string
    {
        return (string) $this->receiptData->receipt_number;
    }

    public function getEventName(): string
    {
        return 'goods_receipt_created';
    }

    public function getOccurredOn(): \DateTimeImmutable
    {
        return \DateTimeImmutable::createFromMutable(now());
    }

    public function toArray(): array
    {
        return [
            'receipt_data' => $this->receiptData->toArray(),
            'occurred_at' => $this->getOccurredOn()->format('Y-m-d H:i:s'),
        ];
    }
}