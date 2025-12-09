<?php

namespace App\Domains\Purchasing\DTOs;

class SupplierData
{
    public ?int $id;
    public string $supplier_code;
    public string $name;
    public ?string $contact_person;
    public ?string $email;
    public ?string $phone;
    public ?string $address;
    public ?string $tax_id;
    public ?string $payment_terms;
    public ?int $chart_of_account_id;
    public bool $is_active;
    public ?int $created_by;

    public function __construct(array $data)
    {
        $this->id = $data['id'] ?? null;
        $this->supplier_code = $data['supplier_code'];
        $this->name = $data['name'];
        $this->contact_person = $data['contact_person'] ?? null;
        $this->email = $data['email'] ?? null;
        $this->phone = $data['phone'] ?? null;
        $this->address = $data['address'] ?? null;
        $this->tax_id = $data['tax_id'] ?? null;
        $this->payment_terms = $data['payment_terms'] ?? null;
        $this->chart_of_account_id = $data['chart_of_account_id'] ?? null;
        $this->is_active = $data['is_active'] ?? true;
        $this->created_by = $data['created_by'] ?? null;
    }
}