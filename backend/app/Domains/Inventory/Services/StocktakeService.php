<?php

namespace App\Domains\Inventory\Services;

use App\Domains\Inventory\Models\Stocktake;
use App\Domains\Inventory\Models\StocktakeItem;
use App\Domains\Inventory\Models\Inventory;
use Illuminate\Support\Facades\DB;

class StocktakeService
{
    protected $inventoryAdjustmentService;

    public function __construct(InventoryAdjustmentService $inventoryAdjustmentService)
    {
        $this->inventoryAdjustmentService = $inventoryAdjustmentService;
    }

    public function startStocktake(array $data, int $userId): Stocktake
    {
        return DB::transaction(function () use ($data, $userId) {
            // Create stocktake header
            $stocktake = Stocktake::create([
                'warehouse_id' => $data['warehouse_id'],
                'reference_number' => 'STK-' . date('Y') . '-' . str_pad(Stocktake::count() + 1, 4, '0', STR_PAD_LEFT),
                'start_date' => $data['start_date'] ?? now(),
                'status' => 'draft',
                'notes' => $data['notes'] ?? null,
                'created_by' => $userId,
            ]);

            // Create stocktake items for each product
            foreach ($data['products'] as $productId) {
                // Get current inventory for this product in the warehouse
                $inventory = Inventory::where('product_id', $productId)
                    ->where('warehouse_id', $data['warehouse_id'])
                    ->first();

                $systemQuantity = $inventory ? $inventory->quantity : 0;

                StocktakeItem::create([
                    'stocktake_id' => $stocktake->id,
                    'product_id' => $productId,
                    'system_quantity' => $systemQuantity,
                    'counted_quantity' => 0,
                    'adjustment_status' => 'pending',
                ]);
            }

            // Update status to in_progress
            $stocktake->update(['status' => 'in_progress']);

            return $stocktake->load(['warehouse', 'creator', 'stocktakeItems.product']);
        });
    }

    public function recordCount(int $stocktakeId, array $items): void
    {
        foreach ($items as $item) {
            StocktakeItem::where('stocktake_id', $stocktakeId)
                ->where('product_id', $item['product_id'])
                ->update([
                    'counted_quantity' => $item['counted_quantity'],
                    'adjustment_status' => 'pending', // Reset to pending when count is updated
                ]);
        }
    }

    public function completeStocktake(int $stocktakeId, int $userId): Stocktake
    {
        return DB::transaction(function () use ($stocktakeId, $userId) {
            $stocktake = Stocktake::findOrFail($stocktakeId);

            if ($stocktake->status !== 'in_progress') {
                abort(422, 'Stocktake is not in progress');
            }

            // Process each item and create adjustments for variances
            foreach ($stocktake->stocktakeItems as $item) {
                $variance = $item->counted_quantity - $item->system_quantity;

                if ($variance != 0) {
                    // Create inventory adjustment for the variance
                    $this->inventoryAdjustmentService->createAdjustment([
                        'warehouse_id' => $stocktake->warehouse_id,
                        'reason' => 'Stocktake Reconciliation',
                        'adjustment_type' => $variance > 0 ? 'addition' : 'subtraction',
                        'items' => [
                            [
                                'product_id' => $item->product_id,
                                'current_quantity' => $item->system_quantity,
                                'adjusted_quantity' => $item->counted_quantity,
                                'reason' => 'Stocktake variance adjustment',
                            ]
                        ]
                    ], $userId);

                    // Update item status
                    $item->update([
                        'adjustment_status' => 'adjusted',
                        'adjustment_notes' => "Adjustment created for variance: {$variance}",
                        'adjusted_by' => $userId,
                        'adjusted_at' => now(),
                    ]);
                } else {
                    // No variance, mark as skipped
                    $item->update([
                        'adjustment_status' => 'skipped',
                        'adjustment_notes' => 'No variance detected',
                        'adjusted_by' => $userId,
                        'adjusted_at' => now(),
                    ]);
                }
            }

            // Update stocktake status and end date
            $stocktake->update([
                'status' => 'completed',
                'end_date' => now(),
            ]);

            return $stocktake->load(['warehouse', 'creator', 'stocktakeItems.product']);
        });
    }
}