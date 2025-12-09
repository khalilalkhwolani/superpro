<?php

namespace App\Domains\Sales\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerSegmentResource extends JsonResource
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
            'color' => $this->color,
            'priority' => $this->priority,
            'is_active' => $this->is_active,
            'criteria' => $this->criteria,
            'customer_count' => $this->whenLoaded('customers', function () {
                return $this->customers->count();
            }),
            'customers' => $this->whenLoaded('customers', function () {
                return $this->customers->map(function ($customer) {
                    return [
                        'id' => $customer->id,
                        'name' => $customer->name,
                        'email' => $customer->email,
                        'status' => $customer->status,
                    ];
                });
            }),
            'assignments' => $this->whenLoaded('customerSegmentAssignments', function () {
                return $this->customerSegmentAssignments->map(function ($assignment) {
                    return [
                        'customer_id' => $assignment->customer_id,
                        'assigned_at' => $assignment->assigned_at->format('Y-m-d H:i:s'),
                        'assigned_by' => $assignment->assigned_by,
                    ];
                });
            }),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}