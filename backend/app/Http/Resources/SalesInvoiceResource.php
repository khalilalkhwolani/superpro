<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SalesInvoiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'invoice_number' => $this->invoice_number,
            'branch' => $this->whenLoaded('branch'),
            'customer' => $this->whenLoaded('customer'),
            'user' => $this->whenLoaded('user'),
            'cash_register' => $this->whenLoaded('cashRegister'),
            'cash_session' => $this->whenLoaded('cashSession'),
            'invoice_date' => $this->invoice_date,
            'due_date' => $this->due_date,
            'subtotal' => $this->subtotal,
            'tax_amount' => $this->tax_amount,
            'discount_amount' => $this->discount_amount,
            'shipping_amount' => $this->shipping_amount,
            'grand_total' => $this->grand_total,
            'paid_amount' => $this->paid_amount,
            'due_amount' => $this->due_amount,
            'status' => $this->status,
            'source' => $this->source,
            'notes' => $this->notes,
            'items' => SalesInvoiceItemResource::collection($this->whenLoaded('salesInvoiceItems')),
            'journal_entry' => $this->whenLoaded('journalEntry'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}