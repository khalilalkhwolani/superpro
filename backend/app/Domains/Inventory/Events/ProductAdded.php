<?php

namespace App\Domains\Inventory\Events;

use App\Shared\Contracts\IDomainEvent;
use App\Domains\Inventory\Models\Product;
use DateTimeImmutable;

class ProductAdded implements IDomainEvent
{
    private DateTimeImmutable $occurredOn;
    public Product $product;

    public function __construct(Product $product)
    {
        $this->product = $product;
        $this->occurredOn = new DateTimeImmutable();
    }

    public function getAggregateId(): string
    {
        return (string) $this->product->id;
    }

    public function getOccurredOn(): DateTimeImmutable
    {
        return $this->occurredOn;
    }

    public function getEventName(): string
    {
        return 'ProductAdded';
    }

    public function toArray(): array
    {
        return [
            'product_id' => $this->product->id,
            'product_name' => $this->product->name,
            'sku' => $this->product->sku,
            'category_id' => $this->product->category_id,
            'is_active' => $this->product->is_active,
            'created_by' => $this->product->created_by,
            'occurred_on' => $this->occurredOn->format('Y-m-d H:i:s'),
        ];
    }
}