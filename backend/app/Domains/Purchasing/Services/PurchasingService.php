<?php

namespace App\Domains\Purchasing\Services;

use App\Domains\Purchasing\DTOs\PurchaseOrderData;
use App\Domains\Purchasing\DTOs\PurchaseInvoiceData;
use App\Domains\Purchasing\DTOs\SupplierData;
use App\Domains\Purchasing\Exceptions\PurchasingException;

class PurchasingService
{
    public function validatePurchaseOrderData(PurchaseOrderData $data): void
    {
        if (empty($data->order_number)) {
            throw new PurchasingException('Order number is required');
        }

        if ($data->grand_total < 0) {
            throw new PurchasingException('Grand total cannot be negative');
        }

        // Additional business rules
        if ($data->expected_date && $data->order_date > $data->expected_date) {
            throw new PurchasingException('Expected date cannot be before order date');
        }
    }

    public function validatePurchaseInvoiceData(PurchaseInvoiceData $data): void
    {
        if (empty($data->invoice_number)) {
            throw new PurchasingException('Invoice number is required');
        }

        if ($data->grand_total < 0) {
            throw new PurchasingException('Grand total cannot be negative');
        }

        if ($data->paid_amount > $data->grand_total) {
            throw new PurchasingException('Paid amount cannot exceed grand total');
        }
    }

    public function validateSupplierData(SupplierData $data): void
    {
        if (empty($data->supplier_code)) {
            throw new PurchasingException('Supplier code is required');
        }

        if (empty($data->name)) {
            throw new PurchasingException('Supplier name is required');
        }

        // Check for duplicate supplier code
        $existing = \App\Domains\Purchasing\Models\Supplier::where('supplier_code', $data->supplier_code)->first();
        if ($existing && $existing->id != $data->id) {
            throw new PurchasingException('Supplier code already exists');
        }
    }

    public function calculatePurchaseOrderTotals(PurchaseOrderData $data): PurchaseOrderData
    {
        $data->subtotal = array_sum(array_column($data->items, 'subtotal'));
        $data->tax_amount = array_sum(array_column($data->items, 'tax_amount'));
        $data->discount_amount = array_sum(array_column($data->items, 'discount_amount'));
        $data->grand_total = $data->subtotal + $data->tax_amount - $data->discount_amount + $data->shipping_amount;

        return $data;
    }

    public function calculatePurchaseInvoiceTotals(PurchaseInvoiceData $data): PurchaseInvoiceData
    {
        $data->subtotal = array_sum(array_column($data->items, 'subtotal'));
        $data->tax_amount = array_sum(array_column($data->items, 'tax_amount'));
        $data->discount_amount = array_sum(array_column($data->items, 'discount_amount'));
        $data->grand_total = $data->subtotal + $data->tax_amount - $data->discount_amount + $data->shipping_amount;

        return $data;
    }

    public function generateOrderNumber(): string
    {
        $date = now()->format('Ymd');
        $lastOrder = \App\Domains\Purchasing\Models\PurchaseOrder::where('order_number', 'like', "PO-{$date}%")
            ->orderBy('order_number', 'desc')
            ->first();

        if ($lastOrder) {
            $lastNumber = (int) substr($lastOrder->order_number, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return "PO-{$date}-{$newNumber}";
    }

    public function generateInvoiceNumber(): string
    {
        $date = now()->format('Ymd');
        $lastInvoice = \App\Domains\Purchasing\Models\PurchaseInvoice::where('invoice_number', 'like', "PI-{$date}%")
            ->orderBy('invoice_number', 'desc')
            ->first();

        if ($lastInvoice) {
            $lastNumber = (int) substr($lastInvoice->invoice_number, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return "PI-{$date}-{$newNumber}";
    }

    public function generateSupplierCode(): string
    {
        $lastSupplier = \App\Domains\Purchasing\Models\Supplier::orderBy('supplier_code', 'desc')->first();

        if ($lastSupplier) {
            $lastNumber = (int) substr($lastSupplier->supplier_code, 3);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return "SUP{$newNumber}";
    }
}