<?php

namespace App\Domains\Sales\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SalesReturnResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'return_number' => $this->return_number,
            'sales_invoice_id' => $this->sales_invoice_id,
            'customer_id' => $this->customer_id,
            'return_date' => $this->return_date?->format('Y-m-d'),
            'return_reason' => $this->return_reason,
            'status' => $this->status,
            'total_amount' => $this->total_amount,
            'processed_at' => $this->processed_at?->format('Y-m-d H:i:s'),
            'approved_at' => $this->approved_at?->format('Y-m-d H:i:s'),
            'rejection_reason' => $this->rejection_reason,
            'notes' => $this->notes,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),

            // Relationships
            'sales_invoice' => $this->whenLoaded('salesInvoice', function () {
                return [
                    'id' => $this->salesInvoice->id,
                    'invoice_number' => $this->salesInvoice->invoice_number,
                    'invoice_date' => $this->salesInvoice->invoice_date?->format('Y-m-d'),
                    'grand_total' => $this->salesInvoice->grand_total,
                ];
            }),

            'customer' => $this->whenLoaded('customer', function () {
                return [
                    'id' => $this->customer->id,
                    'name' => $this->customer->name,
                    'email' => $this->customer->email,
                    'phone' => $this->customer->phone,
                ];
            }),

            'sales_return_items' => $this->whenLoaded('salesReturnItems', function () {
                return $this->salesReturnItems->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'product_id' => $item->product_id,
                        'product_name' => $item->product?->name,
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                        'total_amount' => $item->total_amount,
                        'warehouse_id' => $item->warehouse_id,
                        'warehouse_name' => $item->warehouse?->name,
                        'condition' => $item->condition,
                        'return_reason' => $item->return_reason,
                    ];
                });
            }),

            'creator' => $this->whenLoaded('creator', function () {
                return [
                    'id' => $this->creator->id,
                    'name' => $this->creator->name,
                    'email' => $this->creator->email,
                ];
            }),

            // Computed fields
            'can_be_approved' => $this->status === 'pending',
            'can_be_processed' => $this->status === 'approved',
            'can_be_deleted' => $this->status === 'pending',
            'is_processed' => $this->status === 'processed',
            'is_rejected' => $this->status === 'rejected',

            'total_items' => $this->whenLoaded('salesReturnItems', function () {
                return $this->salesReturnItems->sum('quantity');
            }),
        ];
    }
}