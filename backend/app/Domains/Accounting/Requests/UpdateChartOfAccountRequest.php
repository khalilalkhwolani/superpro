<?php

namespace App\Domains\Accounting\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateChartOfAccountRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('manage-chart-of-accounts');
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $accountId = $this->route('chart_of_account')->id;

        return [
            'account_code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('chart_of_accounts', 'account_code')->ignore($accountId)
            ],
            'account_name' => 'required|string|max:100',
            'parent_id' => [
                'nullable',
                'exists:chart_of_accounts,id',
                'different:id' // Cannot be parent of itself
            ],
            'account_type' => 'required|in:asset,liability,equity,revenue,expense',
            'account_category' => 'required|string|max:50',
            'is_control_account' => 'boolean',
            'is_bank_account' => 'boolean',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_name' => 'nullable|string|max:100',
            'currency_id' => 'nullable|exists:currencies,id',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'account_code.unique' => 'Account code must be unique.',
            'parent_id.exists' => 'Selected parent account does not exist.',
            'parent_id.different' => 'Account cannot be its own parent.',
            'currency_id.exists' => 'Selected currency does not exist.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_control_account' => $this->boolean('is_control_account', false),
            'is_bank_account' => $this->boolean('is_bank_account', false),
            'is_active' => $this->boolean('is_active', true),
        ]);
    }
}