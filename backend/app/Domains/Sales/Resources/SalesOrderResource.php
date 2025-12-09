<?php

namespace App\Domains\Sales\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SalesOrderResource extends JsonResource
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
            'order_number' => $this->order_number,
            'order_date' => $this->order_date->format('Y-m-d'),
            'expected_delivery_date' => $this->expected_delivery_date?->format('Y-m-d'),
            'status' => $this->status,
            'payment_terms' => $this->payment_terms,
            'customer' => $this->whenLoaded('customer', function () {
                return [
                    'id' => $this->customer->id,
                    'name' => $this->customer->name,
                    'email' => $this->customer->email,
                    'phone' => $this->customer->phone,
                ];
            }),
            'salesperson' => $this->whenLoaded('salesperson', function () {
                return [
                    'id' => $this->salesperson->id,
                    'name' => $this->salesperson->name,
                ];
            }),
            'financials' => [
                'subtotal' => $this->subtotal,
                'tax_rate' => $this->tax_rate,
                'tax_amount' => $this->tax_amount,
                'discount_rate' => $this->discount_rate,
                'discount_amount' => $this->discount_amount,
                'shipping_cost' => $this->shipping_cost,
                'total_amount' => $this->total_amount,
            ],
            'shipping_address' => $this->shipping_address,
            'billing_address' => $this->billing_address,
            'items' => $this->whenLoaded('salesOrderItems', function () {
                return $this->salesOrderItems->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'product_id' => $item->product_id,
                        'product_name' => $item->product_name,
                        'product_sku' => $item->product_sku,
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                        'discount_rate' => $item->discount_rate,
                        'discount_amount' => $item->discount_amount,
                        'tax_rate' => $item->tax_rate,
                        'tax_amount' => $item->tax_amount,
                        'total_amount' => $item->total_amount,
                    ];
                });
            }),
            'invoices' => $this->whenLoaded('salesInvoices', function () {
                return $this->salesInvoices->map(function ($invoice) {
                    return [
                        'id' => $invoice->id,
                        'invoice_number' => $invoice->invoice_number,
                        'status' => $invoice->status,
                        'total_amount' => $invoice->total_amount,
                    ];
                });
            }),
            'approval' => [
                'approved_by' => $this->approved_by,
                'approved_at' => $this->approved_at?->format('Y-m-d H:i:s'),
                'approved_by_user' => $this->whenLoaded('approvedBy', function () {
                    return [
                        'id' => $this->approvedBy->id,
                        'name' => $this->approvedBy->name,
                    ];
                }),
            ],
            'branch_id' => $this->branch_id,
            'notes' => $this->notes,
            'is_overdue' => $this->is_overdue,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}