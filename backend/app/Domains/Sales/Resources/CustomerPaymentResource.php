<?php

namespace App\Domains\Sales\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerPaymentResource extends JsonResource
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
            'customer_id' => $this->customer_id,
            'sales_invoice_id' => $this->sales_invoice_id,
            'payment_date' => $this->payment_date->format('Y-m-d'),
            'amount' => $this->amount,
            'payment_method' => $this->payment_method,
            'reference_number' => $this->reference_number,
            'status' => $this->status,
            'notes' => $this->notes,
            'processed_by' => $this->processed_by,
            'branch_id' => $this->branch_id,
            'customer' => $this->whenLoaded('customer', function () {
                return [
                    'id' => $this->customer->id,
                    'name' => $this->customer->name,
                    'email' => $this->customer->email,
                ];
            }),
            'sales_invoice' => $this->whenLoaded('salesInvoice', function () {
                return [
                    'id' => $this->salesInvoice->id,
                    'invoice_number' => $this->salesInvoice->invoice_number,
                    'total_amount' => $this->salesInvoice->total_amount,
                    'status' => $this->salesInvoice->status,
                ];
            }),
            'processed_by_user' => $this->whenLoaded('processedBy', function () {
                return [
                    'id' => $this->processedBy->id,
                    'name' => $this->processedBy->name,
                ];
            }),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}