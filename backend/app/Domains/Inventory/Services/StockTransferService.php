<?php

namespace App\Domains\Inventory\Services;

use App\Domains\Inventory\Models\StockTransfer;
use App\Domains\Inventory\Models\StockTransferItem;
use App\Domains\Inventory\Models\Product;
use Illuminate\Support\Facades\DB;

class StockTransferService
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    public function createTransfer(array $data, int $userId): StockTransfer
    {
        return DB::transaction(function () use ($data, $userId) {
            // Check stock availability in the source warehouse before creating transfer
            foreach ($data['items'] as $item) {
                $inventory = \App\Domains\Inventory\Models\Inventory::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $data['from_warehouse_id'])
                    ->first();

                if (!$inventory || $inventory->quantity < $item['quantity']) {
                    abort(422, 'Insufficient stock for product ID ' . $item['product_id'] . ' in source warehouse. Available: ' . ($inventory ? $inventory->quantity : 0) . ', Requested: ' . $item['quantity']);
                }
            }

            // Create transfer header
            $transfer = StockTransfer::create([
                'transfer_number' => 'TRF-' . date('Y') . '-' . str_pad(StockTransfer::count() + 1, 4, '0', STR_PAD_LEFT),
                'from_warehouse_id' => $data['from_warehouse_id'],
                'to_warehouse_id' => $data['to_warehouse_id'],
                'requested_by' => $userId,
                'status' => 'draft',
                'transfer_date' => $data['transfer_date'] ?? now(),
                'notes' => $data['notes'] ?? null,
            ]);

            // Create transfer items
            foreach ($data['items'] as $item) {
                StockTransferItem::create([
                    'transfer_id' => $transfer->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'notes' => $item['notes'] ?? null,
                ]);

                // Perform stock out from source warehouse
                $product = Product::findOrFail($item['product_id']);
                $fromWarehouse = \App\Models\Warehouse::findOrFail($data['from_warehouse_id']);

                $this->inventoryService->adjustInventory(
                    $item['product_id'],
                    $data['from_warehouse_id'],
                    -$item['quantity'], // Negative for stock out
                    'transfer_out',
                    0, // No cost price for transfers
                    $transfer->id,
                    'stock_transfer',
                    $userId,
                    "Transfer to warehouse {$data['to_warehouse_id']}"
                );
            }

            return $transfer->load(['fromWarehouse', 'toWarehouse', 'requester', 'stockTransferItems.product']);
        });
    }

    public function receiveTransfer(StockTransfer $transfer, int $userId): StockTransfer
    {
        return DB::transaction(function () use ($transfer, $userId) {
            if ($transfer->status !== 'draft') {
                abort(422, 'Transfer is not in draft status');
            }

            // Process stock in to destination warehouse
            foreach ($transfer->stockTransferItems as $item) {
                $this->inventoryService->adjustInventory(
                    $item->product_id,
                    $transfer->to_warehouse_id,
                    $item->quantity, // Positive for stock in
                    'transfer_in',
                    0, // No cost price for transfers
                    $transfer->id,
                    'stock_transfer',
                    $userId,
                    "Transfer from warehouse {$transfer->from_warehouse_id}"
                );
            }

            // Update transfer status
            $transfer->update([
                'status' => 'received',
                'received_by' => $userId,
                'received_at' => now(),
            ]);

            return $transfer->load(['fromWarehouse', 'toWarehouse', 'requester', 'receiver', 'stockTransferItems.product']);
        });
    }
}