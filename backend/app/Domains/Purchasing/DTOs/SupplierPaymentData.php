<?php

namespace App\Domains\Purchasing\DTOs;

class SupplierPaymentData
{
    public string $reference_number;
    public int $supplier_id;
    public int $user_id;
    public int $payment_method_account_id;
    public ?int $journal_entry_id;
    public float $amount;
    public string $payment_date;
    public ?string $notes;

    public function __construct(
        string $reference_number,
        int $supplier_id,
        int $user_id,
        int $payment_method_account_id,
        ?int $journal_entry_id,
        float $amount,
        string $payment_date,
        ?string $notes = null
    ) {
        $this->reference_number = $reference_number;
        $this->supplier_id = $supplier_id;
        $this->user_id = $user_id;
        $this->payment_method_account_id = $payment_method_account_id;
        $this->journal_entry_id = $journal_entry_id;
        $this->amount = $amount;
        $this->payment_date = $payment_date;
        $this->notes = $notes;
    }
}