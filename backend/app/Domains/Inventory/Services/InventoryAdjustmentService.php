<?php

namespace App\Domains\Inventory\Services;

use App\Domains\Inventory\Models\InventoryAdjustment;
use App\Domains\Inventory\Models\InventoryAdjustmentItem;
use Illuminate\Support\Facades\DB;

class InventoryAdjustmentService
{
    public function createAdjustment(array $data, int $userId): InventoryAdjustment
    {
        return DB::transaction(function () use ($data, $userId) {
            $adjustment = InventoryAdjustment::create([
                'reference_number' => 'ADJ-' . date('YmdHis'),
                'warehouse_id' => $data['warehouse_id'],
                'adjustment_date' => now(),
                'reason' => $data['reason'],
                'status' => 'applied',
                'created_by' => $userId,
            ]);

            foreach ($data['items'] as $itemData) {
                InventoryAdjustmentItem::create([
                    'adjustment_id' => $adjustment->id,
                    'product_id' => $itemData['product_id'],
                    'current_quantity' => $itemData['current_quantity'],
                    'adjusted_quantity' => $itemData['adjusted_quantity'],
                    'adjustment_quantity' => $itemData['adjusted_quantity'] - $itemData['current_quantity'],
                    'reason' => $itemData['reason'] ?? null,
                ]);
            }
            return $adjustment;
        });
    }
}