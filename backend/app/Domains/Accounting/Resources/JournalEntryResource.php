<?php

namespace App\Domains\Accounting\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JournalEntryResource extends JsonResource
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
            'entry_number' => $this->entry_number,
            'entry_date' => $this->entry_date->format('Y-m-d'),
            'description' => $this->description,
            'status' => $this->status,
            'total_debit' => $this->total_debit,
            'total_credit' => $this->total_credit,
            'created_by' => $this->created_by,
            'approved_by' => $this->approved_by,
            'approved_at' => $this->approved_at?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            'journal_entry_lines' => JournalEntryLineResource::collection($this->whenLoaded('journalEntryLines')),
            'period' => $this->whenLoaded('accountingPeriod', function () {
                return [
                    'id' => $this->accountingPeriod->id,
                    'name' => $this->accountingPeriod->name,
                    'start_date' => $this->accountingPeriod->start_date->format('Y-m-d'),
                    'end_date' => $this->accountingPeriod->end_date->format('Y-m-d'),
                ];
            }),
        ];
    }
}