<?php

namespace App\Repositories;

use App\Models\SalesInvoice;
use App\Models\SalesInvoiceItem;
use Illuminate\Support\Facades\DB;

class SalesInvoiceRepository
{
    /**
     * Create a new sales invoice record
     *
     * @param array $data
     * @return SalesInvoice
     */
    public function create(array $data): SalesInvoice
    {
        return SalesInvoice::create($data);
    }

    /**
     * Bulk insert sales invoice items
     *
     * @param SalesInvoice $invoice
     * @param array $items
     * @return bool
     */
    public function addItems(SalesInvoice $invoice, array $items): bool
    {
        $itemsData = array_map(function ($item) use ($invoice) {
            return [
                'invoice_id' => $invoice->id,
                'product_id' => $item['product_id'],
                'variant_id' => $item['variant_id'] ?? null,
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'discount_percent' => $item['discount_percent'] ?? 0,
                'discount_amount' => $item['discount_amount'] ?? 0,
                'tax_percent' => $item['tax_percent'] ?? 0,
                'tax_amount' => $item['tax_amount'] ?? 0,
                'total' => $item['total'],
                'cost_price' => $item['cost_price'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }, $items);

        return DB::table('sales_invoice_items')->insert($itemsData);
    }

    /**
     * Set journal entry ID for an invoice (event-less update)
     *
     * @param int $invoiceId
     * @param int $journalEntryId
     * @return bool
     */
    public function setJournalEntry(int $invoiceId, int $journalEntryId): bool
    {
        return DB::table('sales_invoices')
            ->where('id', $invoiceId)
            ->update(['journal_entry_id' => $journalEntryId]) > 0;
    }

    /**
     * Find an invoice by ID
     *
     * @param int $id
     * @return SalesInvoice|null
     */
    public function find(int $id): ?SalesInvoice
    {
        return SalesInvoice::find($id);
    }

    /**
     * Find invoice with relationships loaded
     *
     * @param int $id
     * @param array $relations
     * @return SalesInvoice|null
     */
    public function findWithRelations(int $id, array $relations = []): ?SalesInvoice
    {
        return SalesInvoice::with($relations)->find($id);
    }
}