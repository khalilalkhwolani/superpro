<?php

namespace App\Domains\Accounting\Repositories;

use App\Domains\Accounting\DTOs\JournalEntryData;
use App\Domains\Accounting\DTOs\ChartOfAccountData;

interface AccountingRepositoryInterface
{
    public function createJournalEntry(JournalEntryData $data): \App\Domains\Accounting\Models\JournalEntry;
    public function findJournalEntry(int $id): ?\App\Domains\Accounting\Models\JournalEntry;
    public function createChartOfAccount(ChartOfAccountData $data): \App\Domains\Accounting\Models\ChartOfAccount;
    public function getAccountBalance(int $accountId): float;
    public function getTrialBalance(): array;
}