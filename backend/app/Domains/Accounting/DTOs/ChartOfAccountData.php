<?php

namespace App\Domains\Accounting\DTOs;

class ChartOfAccountData
{
    public string $account_code;
    public string $account_name;
    public ?string $system_name;
    public ?int $parent_id;
    public string $account_type;
    public string $account_category;
    public bool $is_control_account;
    public bool $is_bank_account;
    public ?string $bank_account_number;
    public ?string $bank_name;
    public ?int $currency_id;
    public bool $is_active;

    public function __construct(array $data)
    {
        $this->account_code = $data['account_code'];
        $this->account_name = $data['account_name'];
        $this->system_name = $data['system_name'] ?? null;
        $this->parent_id = $data['parent_id'] ?? null;
        $this->account_type = $data['account_type'];
        $this->account_category = $data['account_category'];
        $this->is_control_account = $data['is_control_account'] ?? false;
        $this->is_bank_account = $data['is_bank_account'] ?? false;
        $this->bank_account_number = $data['bank_account_number'] ?? null;
        $this->bank_name = $data['bank_name'] ?? null;
        $this->currency_id = $data['currency_id'] ?? 1;
        $this->is_active = $data['is_active'] ?? true;
    }
}