<?php

namespace App\Domains\Sales\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PromotionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'type' => $this->type,
            'discount_type' => $this->discount_type,
            'discount_value' => $this->discount_value,
            'minimum_order_amount' => $this->minimum_order_amount,
            'usage_limit' => $this->usage_limit,
            'usage_count' => $this->usage_count,
            'is_active' => $this->is_active,
            'start_date' => $this->start_date?->format('Y-m-d'),
            'end_date' => $this->end_date?->format('Y-m-d'),
            'products' => $this->whenLoaded('promotionProducts', function () {
                return $this->promotionProducts->map(function ($promotionProduct) {
                    return [
                        'product_id' => $promotionProduct->product_id,
                        'product_name' => $promotionProduct->product->name,
                        'product_sku' => $promotionProduct->product->sku,
                    ];
                });
            }),
            'customers' => $this->whenLoaded('promotionCustomers', function () {
                return $this->promotionCustomers->map(function ($promotionCustomer) {
                    return [
                        'customer_id' => $promotionCustomer->customer_id,
                        'customer_name' => $promotionCustomer->customer->name,
                        'customer_email' => $promotionCustomer->customer->email,
                    ];
                });
            }),
            'usage_statistics' => $this->whenLoaded('couponUsages', function () {
                return [
                    'total_usage' => $this->couponUsages->count(),
                    'total_discount' => $this->couponUsages->sum('discount_amount'),
                    'average_discount' => $this->couponUsages->count() > 0 ?
                        $this->couponUsages->sum('discount_amount') / $this->couponUsages->count() : 0,
                ];
            }),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}