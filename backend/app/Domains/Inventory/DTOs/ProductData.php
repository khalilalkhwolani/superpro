<?php

namespace App\Domains\Inventory\DTOs;

class ProductData
{
    public string $name;
    public string $sku;
    public ?string $description;
    public int $category_id;
    public bool $is_active;
    public ?int $created_by;
    public ?array $prices;
    public ?array $variants;
    public ?array $images;

    public function __construct(array $data)
    {
        $this->name = $data['name'];
        $this->sku = $data['sku'];
        $this->description = $data['description'] ?? null;
        $this->category_id = $data['category_id'];
        $this->is_active = $data['is_active'] ?? true;
        $this->created_by = $data['created_by'] ?? null;
        $this->prices = $data['prices'] ?? null;
        $this->variants = $data['variants'] ?? null;
        $this->images = $data['images'] ?? null;
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'sku' => $this->sku,
            'description' => $this->description,
            'category_id' => $this->category_id,
            'is_active' => $this->is_active,
            'created_by' => $this->created_by,
        ];
    }
}