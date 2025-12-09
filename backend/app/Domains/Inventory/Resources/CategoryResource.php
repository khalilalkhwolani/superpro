<?php

namespace App\Domains\Inventory\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'is_active' => $this->is_active,
            'parent_id' => $this->parent_id,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),

            // Relationships
            'parent' => $this->whenLoaded('parent', function () {
                return [
                    'id' => $this->parent->id,
                    'name' => $this->parent->name,
                ];
            }),

            'children' => $this->whenLoaded('children', function () {
                return self::collection($this->children);
            }),

            'products' => $this->whenLoaded('products', function () {
                return $this->products->map(function ($product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'sku' => $product->sku,
                        'is_active' => $product->is_active,
                    ];
                });
            }),

            // Computed fields
            'products_count' => $this->when(isset($this->products_count), function () {
                return $this->products_count;
            }),

            'has_children' => $this->whenLoaded('children', function () {
                return $this->children->isNotEmpty();
            }),

            'full_path' => $this->when(isset($this->full_path), function () {
                return $this->full_path;
            }),
        ];
    }
}