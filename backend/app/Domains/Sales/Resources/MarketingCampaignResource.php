<?php

namespace App\Domains\Sales\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MarketingCampaignResource extends JsonResource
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
            'campaign_type' => $this->campaign_type,
            'status' => $this->status,
            'budget' => $this->budget,
            'spent_amount' => $this->spent_amount,
            'target_audience' => $this->target_audience,
            'start_date' => $this->start_date?->format('Y-m-d'),
            'end_date' => $this->end_date?->format('Y-m-d'),
            'launched_at' => $this->launched_at?->format('Y-m-d H:i:s'),
            'created_by' => $this->created_by,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),

            // Relationships
            'campaign_audiences' => $this->whenLoaded('campaignAudiences', function () {
                return $this->campaignAudiences->map(function ($audience) {
                    return [
                        'id' => $audience->id,
                        'customer_segment_id' => $audience->customer_segment_id,
                        'min_purchase_amount' => $audience->min_purchase_amount,
                        'max_purchase_amount' => $audience->max_purchase_amount,
                        'customer_tags' => $audience->customer_tags,
                    ];
                });
            }),

            'coupons' => $this->whenLoaded('coupons', function () {
                return CouponResource::collection($this->coupons);
            }),

            'creator' => $this->whenLoaded('creator', function () {
                return [
                    'id' => $this->creator->id,
                    'name' => $this->creator->name,
                    'email' => $this->creator->email,
                ];
            }),

            // Computed fields
            'progress_percentage' => $this->when($this->budget > 0, function () {
                return round(($this->spent_amount / $this->budget) * 100, 2);
            }),

            'days_remaining' => $this->when($this->end_date, function () {
                return max(0, now()->diffInDays($this->end_date, false));
            }),

            'is_active' => $this->status === 'active',
            'is_expired' => $this->end_date && $this->end_date->isPast(),
        ];
    }
}