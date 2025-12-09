<?php

namespace App\Domains\Inventory\Events;

use App\Shared\Contracts\IDomainEvent;
use DateTimeImmutable;

class StockUpdated implements IDomainEvent
{
    private DateTimeImmutable $occurredOn;
    public int $productId;
    public int $warehouseId;
    public float $oldQuantity;
    public float $newQuantity;
    public string $operation;
    public string $reference;
    public ?int $userId;

    public function __construct(
        int $productId,
        int $warehouseId,
        float $oldQuantity,
        float $newQuantity,
        string $operation,
        string $reference,
        ?int $userId = null
    ) {
        $this->productId = $productId;
        $this->warehouseId = $warehouseId;
        $this->oldQuantity = $oldQuantity;
        $this->newQuantity = $newQuantity;
        $this->operation = $operation;
        $this->reference = $reference;
        $this->userId = $userId;
        $this->occurredOn = new DateTimeImmutable();
    }

    public function getAggregateId(): string
    {
        return (string) $this->productId;
    }

    public function getOccurredOn(): DateTimeImmutable
    {
        return $this->occurredOn;
    }

    public function getEventName(): string
    {
        return 'StockUpdated';
    }

    public function toArray(): array
    {
        return [
            'product_id' => $this->productId,
            'warehouse_id' => $this->warehouseId,
            'old_quantity' => $this->oldQuantity,
            'new_quantity' => $this->newQuantity,
            'quantity_change' => $this->newQuantity - $this->oldQuantity,
            'operation' => $this->operation,
            'reference' => $this->reference,
            'user_id' => $this->userId,
            'occurred_on' => $this->occurredOn->format('Y-m-d H:i:s'),
        ];
    }
}