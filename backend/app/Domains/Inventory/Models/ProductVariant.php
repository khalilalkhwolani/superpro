<?php

namespace App\Domains\Inventory\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'sku',
        'attributes',
        'is_active',
    ];

    protected $casts = [
        'attributes' => 'json',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function productImages()
    {
        return $this->hasMany(ProductImage::class, 'variant_id');
    }

    public function inventory()
    {
        return $this->hasMany(Inventory::class, 'variant_id');
    }

    public function inventoryMovements()
    {
        return $this->hasMany(InventoryMovement::class, 'variant_id');
    }

    public function stocktakeItems()
    {
        return $this->hasMany(StocktakeItem::class, 'variant_id');
    }

    public function inventoryAdjustmentItems()
    {
        return $this->hasMany(InventoryAdjustmentItem::class, 'variant_id');
    }

    public function stockTransferItems()
    {
        return $this->hasMany(StockTransferItem::class, 'variant_id');
    }

    // Cross-domain relationships
    public function salesInvoiceItems()
    {
        return $this->hasMany(\App\Domains\Sales\Models\SalesInvoiceItem::class, 'variant_id');
    }

    public function purchaseOrderItems()
    {
        return $this->hasMany(\App\Domains\Purchasing\Models\PurchaseOrderItem::class, 'variant_id');
    }

    public function goodsReceiptItems()
    {
        return $this->hasMany(\App\Models\GoodsReceiptItem::class, 'variant_id');
    }

    public function promotionProducts()
    {
        return $this->hasMany(\App\Models\PromotionProduct::class, 'variant_id');
    }
}