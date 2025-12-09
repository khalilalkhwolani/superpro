<?php

namespace App\Domains\Accounting\Commands;

use App\Shared\Infrastructure\BaseCommand;
use App\Domains\Accounting\DTOs\JournalEntryData;

class CreateJournalEntryCommand extends BaseCommand
{
    public JournalEntryData $data;

    public function __construct(JournalEntryData $data)
    {
        $this->data = $data;
    }
}