<?php

namespace App\Domains\Sales\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CouponResource extends JsonResource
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
            'code' => $this->code,
            'description' => $this->description,
            'type' => $this->type,
            'discount_type' => $this->discount_type,
            'discount_value' => $this->discount_value,
            'minimum_order_amount' => $this->minimum_order_amount,
            'maximum_discount_amount' => $this->maximum_discount_amount,
            'usage_limit' => $this->usage_limit,
            'usage_per_customer' => $this->usage_per_customer,
            'usage_count' => $this->usage_count,
            'is_active' => $this->is_active,
            'expiry_date' => $this->expiry_date?->format('Y-m-d'),
            'is_expired' => $this->expiry_date ? now()->isAfter($this->expiry_date) : false,
            'usage_statistics' => $this->whenLoaded('couponUsages', function () {
                return [
                    'total_usage' => $this->couponUsages->count(),
                    'total_discount' => $this->couponUsages->sum('discount_amount'),
                    'unique_customers' => $this->couponUsages->unique('customer_id')->count(),
                    'recent_usage' => $this->couponUsages->take(5)->map(function ($usage) {
                        return [
                            'customer_id' => $usage->customer_id,
                            'customer_name' => $usage->customer->name,
                            'discount_amount' => $usage->discount_amount,
                            'used_at' => $usage->used_at->format('Y-m-d H:i:s'),
                        ];
                    }),
                ];
            }),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}