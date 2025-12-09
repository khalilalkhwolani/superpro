<?php

namespace App\Domains\Accounting\Events;

use App\Shared\Contracts\IDomainEvent;

class JournalEntryPosted implements IDomainEvent
{
    public int $journalEntryId;
    public string $entryNumber;

    public function __construct(int $journalEntryId, string $entryNumber)
    {
        $this->journalEntryId = $journalEntryId;
        $this->entryNumber = $entryNumber;
    }

    public function getAggregateId(): int
    {
        return $this->journalEntryId;
    }

    public function getEventName(): string
    {
        return 'journal_entry_posted';
    }

    public function getOccurredAt(): \DateTime
    {
        return now();
    }

    public function toArray(): array
    {
        return [
            'journal_entry_id' => $this->journalEntryId,
            'entry_number' => $this->entryNumber,
            'occurred_at' => $this->getOccurredAt()->toISOString(),
        ];
    }
}