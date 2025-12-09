<?php

namespace App\Domains\Finance\Resources;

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
            'reference_number' => $this->reference_number,
            'customer_id' => $this->customer_id,
            'amount' => $this->amount,
            'payment_date' => $this->payment_date,
            'cash_account_id' => $this->cash_account_id,
            'journal_entry_id' => $this->journal_entry_id,
            'notes' => $this->notes,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'customer' => $this->whenLoaded('customer'),
            'cash_account' => $this->whenLoaded('cashAccount'),
            'journal_entry' => $this->whenLoaded('journalEntry'),
        ];
    }
}