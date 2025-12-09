<?php

namespace App\Domains\Inventory\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Product extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'sku', 'description', 'is_active', 'category_id'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected $fillable = [
        'sku',
        'barcode',
        'name',
        'description',
        'category_id',
        'is_taxable',
        'is_trackable',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'is_taxable' => 'boolean',
        'is_trackable' => 'boolean',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    public function productUnits()
    {
        return $this->hasMany(ProductUnit::class);
    }

    public function productPrices()
    {
        return $this->hasMany(ProductPrice::class);
    }

    public function productVariants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function productImages()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function inventory()
    {
        return $this->hasMany(Inventory::class);
    }

    public function inventoryMovements()
    {
        return $this->hasMany(InventoryMovement::class);
    }

    public function stocktakeItems()
    {
        return $this->hasMany(StocktakeItem::class);
    }

    public function inventoryAdjustmentItems()
    {
        return $this->hasMany(InventoryAdjustmentItem::class);
    }

    public function stockTransferItems()
    {
        return $this->hasMany(StockTransferItem::class);
    }

    // Cross-domain relationships - using events instead of direct access
    public function salesInvoiceItems()
    {
        return $this->hasMany(\App\Domains\Sales\Models\SalesInvoiceItem::class);
    }

    public function purchaseOrderItems()
    {
        return $this->hasMany(\App\Domains\Purchasing\Models\PurchaseOrderItem::class);
    }

    public function goodsReceiptItems()
    {
        return $this->hasMany(\App\Models\GoodsReceiptItem::class);
    }

    public function promotionProducts()
    {
        return $this->hasMany(\App\Models\PromotionProduct::class);
    }

    public function supplierProducts()
    {
        return $this->hasMany(\App\Models\SupplierProduct::class);
    }

    public function taxRules()
    {
        return $this->hasMany(\App\Models\TaxRule::class);
    }
}