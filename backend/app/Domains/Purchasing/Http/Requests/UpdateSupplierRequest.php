<?php

namespace App\Domains\Purchasing\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSupplierRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update-suppliers');
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $supplierId = $this->route('supplier')->id;

        return [
            'supplier_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('suppliers', 'supplier_code')->ignore($supplierId)
            ],
            'name' => 'required|string|max:100',
            'contact_person' => 'nullable|string|max:100',
            'email' => [
                'nullable',
                'email',
                'max:100',
                Rule::unique('suppliers', 'email')->ignore($supplierId)
            ],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'tax_number' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('suppliers', 'tax_number')->ignore($supplierId)
            ],
            'payment_terms' => 'nullable|string|max:100',
            'status' => 'boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'supplier_code.unique' => 'Supplier code must be unique.',
            'email.unique' => 'Email address is already in use.',
            'tax_number.unique' => 'Tax number must be unique.',
        ];
    }
}