<?php

namespace App\Domains\Accounting\Commands;

class CreateChartOfAccountCommand
{
    public string $accountCode;
    public string $accountName;
    public ?string $systemName;
    public ?int $parentId;
    public string $accountType;
    public string $accountCategory;
    public bool $isControlAccount;
    public bool $isBankAccount;
    public ?string $bankAccountNumber;
    public ?string $bankName;
    public ?int $currencyId;
    public bool $isActive;
    public ?int $createdBy;

    public function __construct(array $data)
    {
        $this->accountCode = $data['account_code'];
        $this->accountName = $data['account_name'];
        $this->systemName = $data['system_name'] ?? null;
        $this->parentId = $data['parent_id'] ?? null;
        $this->accountType = $data['account_type'];
        $this->accountCategory = $data['account_category'];
        $this->isControlAccount = $data['is_control_account'] ?? false;
        $this->isBankAccount = $data['is_bank_account'] ?? false;
        $this->bankAccountNumber = $data['bank_account_number'] ?? null;
        $this->bankName = $data['bank_name'] ?? null;
        $this->currencyId = $data['currency_id'] ?? null;
        $this->isActive = $data['is_active'] ?? true;
        $this->createdBy = $data['created_by'] ?? null;
    }
}