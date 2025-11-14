<?php

namespace App\Services;

use App\Models\SalesInvoice;

class InvoiceManagerService
{
    public function suspendInvoice(int $invoiceId): SalesInvoice
    {
        $invoice = SalesInvoice::findOrFail($invoiceId);

        if ($invoice->status !== 'draft') {
            abort(422, 'Only draft invoices can be suspended');
        }

        $invoice->update(['status' => 'suspended']);

        return $invoice;
    }

    public function resumeInvoice(int $invoiceId): SalesInvoice
    {
        $invoice = SalesInvoice::findOrFail($invoiceId);

        if ($invoice->status !== 'suspended') {
            abort(422, 'Only suspended invoices can be resumed');
        }

        $invoice->update(['status' => 'draft']);

        return $invoice;
    }
}