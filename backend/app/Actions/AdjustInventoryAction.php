<?php

namespace App\Actions;

use App\Domains\Inventory\Models\Inventory;
use App\Domains\Inventory\Models\InventoryMovement;
use Illuminate\Support\Facades\DB;

class AdjustInventoryAction
{
    public function execute(array $items, string $movementType = 'sale', int $referenceId = null, string $referenceType = 'sales_invoice', int $userId = null): void
    {
        if (empty($items)) {
            return;
        }

        $itemsByWarehouse = [];
        foreach ($items as $item) {
            $warehouseId = $item['warehouse_id'];
            if (!isset($itemsByWarehouse[$warehouseId])) {
                $itemsByWarehouse[$warehouseId] = [];
            }
            $itemsByWarehouse[$warehouseId][] = $item;
        }

        foreach ($itemsByWarehouse as $warehouseId => $warehouseItems) {
            $this->adjustWarehouseInventory($warehouseId, $warehouseItems, $movementType, $referenceId, $referenceType, $userId);
        }
    }

    private function adjustWarehouseInventory(int $warehouseId, array $items, string $movementType, ?int $referenceId, string $referenceType, ?int $userId): void
    {
        DB::transaction(function () use ($warehouseId, $items, $movementType, $referenceId, $referenceType, $userId) {
            foreach ($items as $item) {
                $productId = (int) $item['product_id'];
                $quantity = (float) $item['quantity'];
                $adjustment = -$quantity; // Negative for sales

                // Secure parameterized update using Query Builder
                DB::table('inventory')
                    ->where('warehouse_id', $warehouseId)
                    ->where('product_id', $productId)
                    ->update([
                        'quantity' => DB::raw('quantity + ' . $adjustment),
                        'last_updated' => now(),
                    ]);
            }

            $this->createInventoryMovements($warehouseId, $items, $movementType, $referenceId, $referenceType, $userId);
        });
    }

    private function createInventoryMovements(int $warehouseId, array $items, string $movementType, ?int $referenceId, string $referenceType, ?int $userId): void
    {
        $movements = [];
        $timestamp = now();

        foreach ($items as $item) {
            $movements[] = [
                'product_id' => (int) $item['product_id'],
                'warehouse_id' => $warehouseId,
                'movement_type' => $movementType,
                'quantity' => -(float) $item['quantity'],
                'cost_price' => (float) ($item['cost_price'] ?? 0),
                'reference_id' => $referenceId,
                'reference_type' => $referenceType,
                'notes' => null,
                'created_by' => $userId,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }

        InventoryMovement::insert($movements);
    }
}