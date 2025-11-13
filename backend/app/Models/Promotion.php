<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'promotion_type',
        'discount_value',
        'min_purchase_amount',
        'start_date',
        'end_date',
        'usage_limit',
        'used_count',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'min_purchase_amount' => 'decimal:2',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'usage_limit' => 'integer',
        'used_count' => 'integer',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function promotionProducts()
    {
        return $this->hasMany(PromotionProduct::class);
    }

    public function promotionCustomers()
    {
        return $this->hasMany(PromotionCustomer::class);
    }

    public function salesInvoicePromotions()
    {
        return $this->hasMany(SalesInvoicePromotion::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'promotion_products', 'promotion_id', 'product_id')
                    ->withPivot('variant_id')
                    ->withTimestamps();
    }

    public function customers()
    {
        return $this->belongsToMany(Customer::class, 'promotion_customers', 'promotion_id', 'customer_id')
                    ->withTimestamps();
    }

    // Scopes for promotion types
    public function scopePercentage($query)
    {
        return $query->where('promotion_type', 'percentage');
    }

    public function scopeFixedAmount($query)
    {
        return $query->where('promotion_type', 'fixed_amount');
    }

    public function scopeBuyXGetY($query)
    {
        return $query->where('promotion_type', 'buy_x_get_y');
    }

    public function scopeFreeShipping($query)
    {
        return $query->where('promotion_type', 'free_shipping');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                    ->where('start_date', '<=', now())
                    ->where('end_date', '>=', now());
    }
}