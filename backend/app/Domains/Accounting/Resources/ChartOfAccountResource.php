<?php

namespace App\Domains\Accounting\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChartOfAccountResource extends JsonResource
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
            'account_code' => $this->account_code,
            'account_name' => $this->account_name,
            'account_type' => $this->account_type,
            'account_category' => $this->account_category,
            'parent_id' => $this->parent_id,
            'is_control_account' => $this->is_control_account,
            'is_bank_account' => $this->is_bank_account,
            'bank_account_number' => $this->bank_account_number,
            'bank_name' => $this->bank_name,
            'currency_id' => $this->currency_id,
            'is_active' => $this->is_active,
            'path' => $this->path,
            'depth' => $this->depth,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            // Parent relationship - use same resource to avoid recursion
            'parent' => $this->whenLoaded('parent', function () {
                return new ChartOfAccountResource($this->parent);
            }),
            // Children relationship - use collection with whenLoaded for performance
            'children' => ChartOfAccountResource::collection($this->whenLoaded('children')),
        ];
    }
}