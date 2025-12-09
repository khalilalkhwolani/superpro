<?php

namespace App\Domains\Sales\Services;

use App\Domains\Sales\Models\SalesReturn;
use App\Domains\Sales\Models\SalesReturnItem;
use App\Domains\Sales\Models\SalesInvoice;
use App\Domains\Sales\Events\ReturnProcessed;
use App\Domains\Sales\Repositories\SalesReturnRepositoryInterface;
use App\Domains\Inventory\Services\InventoryService;
use App\Domains\Accounting\Services\JournalEntryService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class SalesReturnService
{
    private SalesReturnRepositoryInterface $returnRepository;
    private InventoryService $inventoryService;
    private JournalEntryService $journalEntryService;

    public function __construct(
        SalesReturnRepositoryInterface $returnRepository,
        InventoryService $inventoryService,
        JournalEntryService $journalEntryService
    ) {
        $this->returnRepository = $returnRepository;
        $this->inventoryService = $inventoryService;
        $this->journalEntryService = $journalEntryService;
    }

    /**
     * Get all sales returns with optional filters.
     */
    public function getAllReturns(array $filters = []): Collection
    {
        return $this->returnRepository->getAllWithFilters($filters);
    }

    /**
     * Create a new sales return.
     */
    public function createReturn(array $data): SalesReturn
    {
        return DB::transaction(function () use ($data) {
            // Validate invoice exists and belongs to customer
            $invoice = SalesInvoice::findOrFail($data['sales_invoice_id']);
            if ($invoice->customer_id !== $data['customer_id']) {
                throw new \InvalidArgumentException('Invoice does not belong to the specified customer');
            }

            $return = $this->returnRepository->create($data);

            // Create return items if provided
            if (isset($data['items'])) {
                $this->createReturnItems($return, $data['items']);
            }

            return $return->load(['salesReturnItems', 'salesInvoice', 'customer']);
        });
    }

    /**
     * Update an existing sales return.
     */
    public function updateReturn(SalesReturn $return, array $data): SalesReturn
    {
        return DB::transaction(function () use ($return, $data) {
            $updatedReturn = $this->returnRepository->update($return, $data);

            // Update items if provided
            if (isset($data['items'])) {
                $this->updateReturnItems($return, $data['items']);
            }

            return $updatedReturn->load(['salesReturnItems', 'salesInvoice', 'customer']);
        });
    }

    /**
     * Delete a sales return.
     */
    public function deleteReturn(SalesReturn $return): bool
    {
        // Only allow deletion of pending returns
        if ($return->status !== 'pending') {
            throw new \InvalidArgumentException('Cannot delete a processed return');
        }

        return $this->returnRepository->delete($return);
    }

    /**
     * Approve a sales return.
     */
    public function approveReturn(SalesReturn $return): SalesReturn
    {
        if ($return->status !== 'pending') {
            throw new \InvalidArgumentException('Return is not in pending status');
        }

        return $return->update(['status' => 'approved']);
    }

    /**
     * Reject a sales return.
     */
    public function rejectReturn(SalesReturn $return, string $reason): SalesReturn
    {
        if ($return->status !== 'pending') {
            throw new \InvalidArgumentException('Return is not in pending status');
        }

        return $return->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
        ]);
    }

    /**
     * Process a sales return (update inventory and create journal entries).
     */
    public function processReturn(SalesReturn $return): SalesReturn
    {
        return DB::transaction(function () use ($return) {
            if ($return->status !== 'approved') {
                throw new \InvalidArgumentException('Return must be approved before processing');
            }

            // Update inventory for each return item
            foreach ($return->salesReturnItems as $item) {
                $this->inventoryService->receiveSalesReturnItems(
                    $return->salesInvoice,
                    [['product_id' => $item->product_id, 'quantity' => $item->quantity, 'warehouse_id' => $item->warehouse_id]],
                    $item->warehouse_id,
                    auth()->id(),
                    $return->return_reason
                );
            }

            // Create journal entry for the return
            $this->createReturnJournalEntry($return);

            // Update return status
            $return->update(['status' => 'processed', 'processed_at' => now()]);

            // Fire return processed event
            event(new ReturnProcessed($return));

            return $return->fresh();
        });
    }

    /**
     * Get returns for a specific invoice.
     */
    public function getReturnsByInvoice(SalesInvoice $invoice): Collection
    {
        return $this->returnRepository->getByInvoice($invoice);
    }

    /**
     * Create return items.
     */
    private function createReturnItems(SalesReturn $return, array $items): void
    {
        foreach ($items as $item) {
            SalesReturnItem::create([
                'sales_return_id' => $return->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total_amount' => $item['quantity'] * $item['unit_price'],
                'warehouse_id' => $item['warehouse_id'],
                'condition' => $item['condition'] ?? 'good',
                'return_reason' => $item['return_reason'] ?? $return->return_reason,
            ]);
        }
    }

    /**
     * Update return items.
     */
    private function updateReturnItems(SalesReturn $return, array $items): void
    {
        $return->salesReturnItems()->delete(); // Remove existing
        $this->createReturnItems($return, $items); // Create new
    }

    /**
     * Create journal entry for the return.
     */
    private function createReturnJournalEntry(SalesReturn $return): void
    {
        $totalAmount = $return->salesReturnItems->sum('total_amount');

        // Create journal entry for sales return
        $this->journalEntryService->createJournalEntry([
            'entry_date' => now(),
            'description' => "Sales Return - {$return->return_number}",
            'reference_type' => 'sales_return',
            'reference_id' => $return->id,
            'lines' => [
                [
                    'account_id' => $this->getSalesReturnsAccount(),
                    'debit_amount' => $totalAmount,
                    'description' => 'Sales returns',
                ],
                [
                    'account_id' => $this->getAccountsReceivableAccount(),
                    'credit_amount' => $totalAmount,
                    'description' => 'Reduce accounts receivable',
                ],
            ],
        ]);
    }

    /**
     * Get sales returns account ID.
     */
    private function getSalesReturnsAccount(): int
    {
        // This should be configurable, for now return a default
        return 1; // TODO: Make this configurable
    }

    /**
     * Get accounts receivable account ID.
     */
    private function getAccountsReceivableAccount(): int
    {
        // This should be configurable, for now return a default
        return 2; // TODO: Make this configurable
    }
}