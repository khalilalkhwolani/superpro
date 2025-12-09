<?php

namespace App\Domains\Accounting\Listeners;

use App\Domains\Inventory\Events\StockAdjusted;
use App\Domains\Accounting\Services\JournalEntryService;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CreateJournalEntryOnStockAdjustment implements ShouldQueue
{
    use InteractsWithQueue;

    public $queue = 'accounting'; // Assign to accounting queue

    public $tries = 3; // Retry for stock adjustments
    public $backoff = [15, 60, 300]; // Longer backoff for inventory operations
    public $maxExceptions = 3;

    private JournalEntryService $journalEntryService;

    public function __construct(JournalEntryService $journalEntryService)
    {
        $this->journalEntryService = $journalEntryService;
    }

    public function handle(StockAdjusted $event): void
    {
        try {
            $adjustmentData = $event->data;

            // Validate adjustment data
            if (!isset($adjustmentData->quantity) || !isset($adjustmentData->cost_price)) {
                Log::warning('Invalid stock adjustment data', ['data' => $adjustmentData]);
                return;
            }

            // Skip if quantity is zero (no adjustment)
            if ($adjustmentData->quantity == 0) {
                return;
            }

            // Get inventory account
            $inventoryAccount = \App\Domains\Accounting\Models\ChartOfAccount::where('account_type', 'asset')
                ->where('system_name', 'inventory')
                ->first();

            if (!$inventoryAccount) {
                Log::warning('Inventory account not found for stock adjustment');
                return;
            }

            // Determine adjustment account based on reason/type
            $adjustmentAccount = $this->getAdjustmentAccount($adjustmentData->reason ?? 'adjustment');

            if (!$adjustmentAccount) {
                Log::warning('Adjustment account not found for stock adjustment', ['reason' => $adjustmentData->reason]);
                return;
            }

            $lines = [];
            $quantity = $adjustmentData->quantity;
            $costPrice = $adjustmentData->cost_price;
            $totalValue = abs($quantity) * $costPrice;
            $reason = $adjustmentData->reason ?? 'Stock Adjustment';

            if ($quantity > 0) {
                // Stock increase (e.g., purchase, return, correction)
                $lines[] = [
                    'account_id' => $inventoryAccount->id,
                    'debit_amount' => $totalValue,
                    'credit_amount' => 0,
                    'description' => "Stock Increase - {$reason}"
                ];

                $lines[] = [
                    'account_id' => $adjustmentAccount->id,
                    'debit_amount' => 0,
                    'credit_amount' => $totalValue,
                    'description' => "Stock Increase - {$reason}"
                ];
            } else {
                // Stock decrease (e.g., sales, damage, theft)
                $lines[] = [
                    'account_id' => $adjustmentAccount->id,
                    'debit_amount' => $totalValue,
                    'credit_amount' => 0,
                    'description' => "Stock Decrease - {$reason}"
                ];

                $lines[] = [
                    'account_id' => $inventoryAccount->id,
                    'debit_amount' => 0,
                    'credit_amount' => $totalValue,
                    'description' => "Stock Decrease - {$reason}"
                ];
            }

            $this->journalEntryService->createJournalEntry([
                'entry_date' => now(),
                'description' => "Stock Adjustment: {$reason}",
                'source_type' => 'inventory_adjustment',
                'source_id' => $adjustmentData->id ?? null,
                'lines' => $lines
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to create journal entry for stock adjustment: ' . $e->getMessage(), [
                'adjustment_data' => $adjustmentData ?? null
            ]);
        }
    }

    /**
     * Get the appropriate adjustment account based on reason
     *
     * @param string $reason
     * @return \App\Domains\Accounting\Models\ChartOfAccount|null
     */
    private function getAdjustmentAccount(string $reason): ?\App\Domains\Accounting\Models\ChartOfAccount
    {
        // Map reasons to account types
        $accountMappings = [
            'damage' => ['type' => 'expense', 'name' => 'inventory_damage'],
            'theft' => ['type' => 'expense', 'name' => 'inventory_theft'],
            'expired' => ['type' => 'expense', 'name' => 'inventory_expired'],
            'correction' => ['type' => 'expense', 'name' => 'inventory_adjustment'],
            'purchase' => ['type' => 'liability', 'name' => 'accounts_payable'],
            'return' => ['type' => 'revenue', 'name' => 'sales_returns'],
        ];

        $mapping = $accountMappings[strtolower($reason)] ?? $accountMappings['correction'];

        return \App\Domains\Accounting\Models\ChartOfAccount::where('account_type', $mapping['type'])
            ->where('system_name', $mapping['name'])
            ->first();
    }
}