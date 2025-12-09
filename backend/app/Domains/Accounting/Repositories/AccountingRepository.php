<?php

namespace App\Domains\Accounting\Repositories;

use App\Shared\Infrastructure\BaseRepository;
use App\Domains\Accounting\DTOs\JournalEntryData;
use App\Domains\Accounting\DTOs\ChartOfAccountData;

class AccountingRepository extends BaseRepository implements AccountingRepositoryInterface
{
    public function __construct(\App\Domains\Accounting\Models\JournalEntry $model)
    {
        parent::__construct($model);
    }

    public function createJournalEntry(JournalEntryData $data): \App\Domains\Accounting\Models\JournalEntry
    {
        // Create journal entry using domain model
        $journalEntry = $this->model->create([
            'entry_number' => $data->entry_number ?? 'JE-' . time(),
            'entry_date' => $data->entry_date,
            'description' => $data->description,
            'currency_id' => $data->currency_id,
            'exchange_rate' => $data->exchange_rate,
            'total_debit' => $data->total_debit ?? 0,
            'total_credit' => $data->total_credit ?? 0,
            'status' => $data->status,
            'created_by' => $data->created_by,
            'source_type' => $data->source_type,
            'source_id' => $data->source_id,
        ]);

        // Create journal entry lines if provided
        if (isset($data->lines) && is_array($data->lines)) {
            $lineNo = 1;
            foreach ($data->lines as $lineData) {
                $lineData['line_no'] = $lineNo++;
                $journalEntry->journalEntryLines()->create($lineData);
            }
        }

        return $journalEntry;
    }

    public function findJournalEntry(int $id): ?\App\Domains\Accounting\Models\JournalEntry
    {
        return $this->model->find($id);
    }

    public function createChartOfAccount(ChartOfAccountData $data): \App\Domains\Accounting\Models\ChartOfAccount
    {
        return \App\Domains\Accounting\Models\ChartOfAccount::create([
            'account_code' => $data->account_code,
            'account_name' => $data->account_name,
            'system_name' => $data->system_name,
            'parent_id' => $data->parent_id,
            'account_type' => $data->account_type,
            'account_category' => $data->account_category,
            'is_control_account' => $data->is_control_account,
            'is_bank_account' => $data->is_bank_account,
            'bank_account_number' => $data->bank_account_number,
            'bank_name' => $data->bank_name,
            'currency_id' => $data->currency_id,
            'is_active' => $data->is_active,
        ]);
    }

    public function getAccountBalance(int $accountId): float
    {
        $service = app(\App\Services\JournalEntryService::class);
        return $service->getAccountBalance($accountId);
    }

    public function getTrialBalance(): array
    {
        // Get all active accounts with their balances
        return \App\Models\ChartOfAccount::active()
            ->with('accountBalances')
            ->get()
            ->map(function ($account) {
                return [
                    'account_id' => $account->id,
                    'account_code' => $account->account_code,
                    'account_name' => $account->account_name,
                    'balance' => $this->getAccountBalance($account->id),
                ];
            })
            ->toArray();
    }
}