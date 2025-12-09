<?php

namespace App\Domains\Accounting\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JournalEntryLineResource extends JsonResource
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
            'journal_entry_id' => $this->journal_entry_id,
            'account_id' => $this->account_id,
            'debit_amount' => $this->debit_amount,
            'credit_amount' => $this->credit_amount,
            'description' => $this->description,
            'reference_type' => $this->reference_type,
            'reference_id' => $this->reference_id,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            'account' => $this->whenLoaded('account', function () {
                return [
                    'id' => $this->account->id,
                    'account_number' => $this->account->account_number,
                    'name' => $this->account->name,
                    'type' => $this->account->type,
                ];
            }),
        ];
    }
}