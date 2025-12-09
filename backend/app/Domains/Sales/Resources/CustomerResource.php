<?php

namespace App\Domains\Sales\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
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
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'status' => $this->status,
            'customer_type' => $this->customer_type,
            'credit_limit' => $this->credit_limit,
            'current_balance' => $this->current_balance,
            'payment_terms' => $this->payment_terms,
            'tax_id' => $this->tax_id,
            'address' => [
                'street' => $this->street,
                'city' => $this->city,
                'state' => $this->state,
                'postal_code' => $this->postal_code,
                'country' => $this->country,
            ],
            'contact_person' => [
                'name' => $this->contact_person_name,
                'email' => $this->contact_person_email,
                'phone' => $this->contact_person_phone,
            ],
            'segments' => $this->whenLoaded('customerSegments', function () {
                return $this->customerSegments->map(function ($segment) {
                    return [
                        'id' => $segment->id,
                        'name' => $segment->name,
                        'color' => $segment->color,
                        'priority' => $segment->priority,
                    ];
                });
            }),
            'sales_summary' => $this->when($request->has('include_sales_summary'), function () {
                $invoices = $this->salesInvoices ?? collect();
                return [
                    'total_invoices' => $invoices->count(),
                    'total_amount' => $invoices->sum(function ($invoice) {
                        return $invoice->salesInvoiceItems->sum(function ($item) {
                            return $item->quantity * $item->unit_price;
                        });
                    }),
                    'paid_amount' => $invoices->where('status', 'paid')->sum(function ($invoice) {
                        return $invoice->salesInvoiceItems->sum(function ($item) {
                            return $item->quantity * $item->unit_price;
                        });
                    }),
                    'outstanding_amount' => $invoices->where('status', '!=', 'paid')->sum(function ($invoice) {
                        return $invoice->salesInvoiceItems->sum(function ($item) {
                            return $item->quantity * $item->unit_price;
                        });
                    }),
                ];
            }),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}