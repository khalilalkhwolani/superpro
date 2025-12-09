<?php

namespace App\Domains\Accounting\DTOs;

class JournalEntryData
{
    public string $entry_number;
    public string $entry_date;
    public string $description;
    public ?int $currency_id;
    public ?float $exchange_rate;
    public string $status;
    public ?int $created_by;
    public ?string $source_type;
    public ?int $source_id;
    public array $lines; // array of journal entry lines

    public function __construct(array $data)
    {
        $this->entry_number = $data['entry_number'] ?? '';
        $this->entry_date = $data['entry_date'];
        $this->description = $data['description'];
        $this->currency_id = $data['currency_id'] ?? 1;
        $this->exchange_rate = $data['exchange_rate'] ?? 1.0;
        $this->status = $data['status'] ?? 'draft';
        $this->created_by = $data['created_by'] ?? null;
        $this->source_type = $data['source_type'] ?? null;
        $this->source_id = $data['source_id'] ?? null;
        $this->lines = $data['lines'] ?? [];
    }
}