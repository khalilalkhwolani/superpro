<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSalesInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => 'required|exists:customers,id',
            'branch_id' => 'required|exists:branches,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date|after:invoice_date',
            'payment_type' => 'required|in:cash,credit',
            'cash_account_id' => 'required_if:payment_type,cash|exists:chart_of_accounts,id',
            'source' => 'nullable|in:pos,online,mobile,api',
            'notes' => 'nullable|string|max:1000',
            'shipping_amount' => 'nullable|numeric|min:0',
            
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.cost_price' => 'required|numeric|min:0',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
            'items.*.tax_percent' => 'nullable|numeric|min:0|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'cash_account_id.required_if' => 'Cash account is required for cash sales.',
            'cash_account_id.exists' => 'Selected cash account does not exist.',
            'items.*.cost_price.required' => 'Cost price is required for accurate financial reporting.',
            'items.*.cost_price.min' => 'Cost price must be zero or greater.',
            'payment_type.in' => 'Payment type must be either cash or credit.',
        ];
    }
}