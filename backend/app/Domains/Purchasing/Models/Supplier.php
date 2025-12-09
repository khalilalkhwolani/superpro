<?php

namespace App\Domains\Purchasing\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'supplier_code',
        'name',
        'contact_person',
        'email',
        'phone',
        'address',
        'tax_id',
        'payment_terms',
        'chart_of_account_id',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];


    public function supplierPayments()
    {
        return $this->hasMany(SupplierPayment::class);
    }

    public function supplierProducts()
    {
        return $this->hasMany(SupplierProduct::class);
    }

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    public function purchaseInvoices()
    {
        return $this->hasMany(PurchaseInvoice::class);
    }

    public function goodsReceipts()
    {
        return $this->hasMany(GoodsReceipt::class);
    }

    // Domain Methods
    public function activate(): void
    {
        $this->is_active = true;
        $this->save();
    }

    public function deactivate(): void
    {
        // Check if supplier has active transactions
        if ($this->hasActiveTransactions()) {
            throw new \Exception('Cannot deactivate supplier with active transactions');
        }

        $this->is_active = false;
        $this->save();
    }

    public function hasActiveTransactions(): bool
    {
        return $this->purchaseOrders()
            ->whereIn('status', ['pending', 'approved', 'partially_received'])
            ->exists();
    }

    public function getTotalOutstandingAmount(): float
    {
        // Calculate total outstanding amount from unpaid invoices
        return $this->purchaseInvoices()
            ->where('status', '!=', 'paid')
            ->sum('due_amount');
    }

    public function canBeDeleted(): bool
    {
        return !$this->hasActiveTransactions() &&
               $this->purchaseOrders()->count() === 0 &&
               $this->supplierPayments()->count() === 0;
    }

    public function updateContactInfo(string $contactPerson, string $email, string $phone): void
    {
        $this->contact_person = $contactPerson;
        $this->email = $email;
        $this->phone = $phone;
        $this->save();
    }

    public function updatePaymentTerms(string $paymentTerms): void
    {
        $this->payment_terms = $paymentTerms;
        $this->save();
    }

    // Scopes for active suppliers
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope for searching by name or code
    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
                     ->orWhere('supplier_code', 'like', "%{$search}%");
    }

    // Scope for suppliers with outstanding amounts
    public function scopeWithOutstandingAmounts($query)
    {
        return $query->whereHas('purchaseInvoices', function ($q) {
            $q->where('status', '!=', 'paid');
        });
    }
}