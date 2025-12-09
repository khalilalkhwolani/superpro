<?php

namespace App\Domains\Sales\Events;

use App\Shared\Contracts\IDomainEvent;
use DateTimeImmutable;

class InventoryUpdated implements IDomainEvent
{
    private DateTimeImmutable $occurredOn;
    public int $productId;
    public int $warehouseId;
    public float $quantity;
    public string $operation;
    public string $reference;

    public function __construct(int $productId, int $warehouseId, float $quantity, string $operation, string $reference)
    {
        $this->productId = $productId;
        $this->warehouseId = $warehouseId;
        $this->quantity = $quantity;
        $this->operation = $operation;
        $this->reference = $reference;
        $this->occurredOn = new DateTimeImmutable();
    }

    public function aggregateId(): string
    {
        return (string) $this->productId;
    }

    public function occurredOn(): DateTimeImmutable
    {
        return $this->occurredOn;
    }

    public function eventName(): string
    {
        return 'InventoryUpdated';
    }

    public function toArray(): array
    {
        return [
            'product_id' => $this->productId,
            'warehouse_id' => $this->warehouseId,
            'quantity' => $this->quantity,
            'operation' => $this->operation,
            'reference' => $this->reference,
            'occurred_on' => $this->occurredOn->format('Y-m-d H:i:s'),
        ];
    }
}