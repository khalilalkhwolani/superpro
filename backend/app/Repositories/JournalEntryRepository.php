<?php

namespace App\Repositories;

use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use Illuminate\Support\Facades\DB;

class JournalEntryRepository
{
    /**
     * Create a new journal entry with lines
     *
     * @param array $data
     * @return JournalEntry
     */
    public function create(array $data): JournalEntry
    {
        return DB::transaction(function () use ($data) {
            // Create the journal entry header
            $journalEntry = JournalEntry::create([
                'entry_number' => $data['entry_number'],
                'entry_date' => $data['entry_date'],
                'description' => $data['description'],
                'currency_id' => $data['currency_id'] ?? 1,
                'exchange_rate' => $data['exchange_rate'] ?? 1.0,
                'total_debit' => $data['total_debit'],
                'total_credit' => $data['total_credit'],
                'status' => $data['status'] ?? 'posted',
                'created_by' => $data['created_by'] ?? \Illuminate\Support\Facades\Auth::id(),
                'source_type' => $data['source_type'] ?? null,
                'source_id' => $data['source_id'] ?? null,
            ]);

            // Create the journal entry lines
            $this->createLines($journalEntry, $data['lines']);

            return $journalEntry->load('journalEntryLines.account');
        });
    }

    /**
     * Create journal entry lines
     *
     * @param JournalEntry $journalEntry
     * @param array $lines
     * @return void
     */
    private function createLines(JournalEntry $journalEntry, array $lines): void
    {
        $lineData = array_map(function ($line, $index) use ($journalEntry) {
            return [
                'entry_id' => $journalEntry->id,
                'account_id' => $line['account_id'],
                'line_no' => $index + 1,
                'description' => $line['description'] ?? $journalEntry->description,
                'debit_amount' => $line['debit_amount'] ?? 0,
                'credit_amount' => $line['credit_amount'] ?? 0,
                'branch_id' => $line['branch_id'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }, $lines, array_keys($lines));

        JournalEntryLine::insert($lineData);
    }

    /**
     * Find a journal entry by ID
     *
     * @param int $id
     * @return JournalEntry|null
     */
    public function find(int $id): ?JournalEntry
    {
        return JournalEntry::find($id);
    }

    /**
     * Find journal entry with relationships
     *
     * @param int $id
     * @param array $relations
     * @return JournalEntry|null
     */
    public function findWithRelations(int $id, array $relations = ['journalEntryLines.account']): ?JournalEntry
    {
        return JournalEntry::with($relations)->find($id);
    }
}