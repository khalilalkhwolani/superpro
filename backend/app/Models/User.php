<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, SoftDeletes, HasApiTokens, HasRoles;

    protected $fillable = [
        'username',
        'email', 
        'password_hash',
        'full_name',
        'phone',
        'branch_id',
        'warehouse_id',
        'is_active',
        'last_login',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_login' => 'datetime',
    ];

    protected $hidden = [
        'password_hash',
    ];

    // Relationships
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function userProfile()
    {
        return $this->hasOne(\App\Domains\HumanResources\Models\UserProfile::class);
    }

    // Spatie Permission handles roles relationship automatically via HasRoles trait
    // The custom roles relationship is commented out since we're using Spatie
    // public function roles()
    // {
    //     return $this->belongsToMany(Role::class, 'user_roles', 'user_id', 'role_id')
    //                 ->withPivot('branch_id')
    //                 ->withTimestamps();
    // }

    public function userSessions()
    {
        return $this->hasMany(UserSession::class);
    }

    public function loginAttempts()
    {
        return $this->hasMany(LoginAttempt::class);
    }

    public function products()
    {
        return $this->hasMany(\App\Domains\Inventory\Models\Product::class, 'created_by');
    }

    public function inventoryMovements()
    {
        return $this->hasMany(\App\Domains\Inventory\Models\InventoryMovement::class, 'created_by');
    }

    public function stocktakes()
    {
        return $this->hasMany(\App\Domains\Inventory\Models\Stocktake::class, 'created_by');
    }

    public function inventoryAdjustments()
    {
        return $this->hasMany(\App\Domains\Inventory\Models\InventoryAdjustment::class, 'created_by');
    }

    public function stockTransfers()
    {
        return $this->hasMany(\App\Domains\Inventory\Models\StockTransfer::class, 'created_by');
    }

    public function customers()
    {
        return $this->hasMany(\App\Domains\Sales\Models\Customer::class, 'created_by');
    }

    public function promotions()
    {
        return $this->hasMany(\App\Domains\Sales\Models\Promotion::class, 'created_by');
    }

    public function salesInvoices()
    {
        return $this->hasMany(\App\Domains\Sales\Models\SalesInvoice::class, 'user_id');
    }

    public function purchaseOrders()
    {
        return $this->hasMany(\App\Domains\Purchasing\Models\PurchaseOrder::class, 'user_id');
    }

    public function goodsReceipts()
    {
        return $this->hasMany(\App\Domains\Purchasing\Models\GoodsReceipt::class, 'user_id');
    }

    public function journalEntries()
    {
        return $this->hasMany(\App\Domains\Accounting\Models\JournalEntry::class, 'created_by');
    }

    public function paymentVouchers()
    {
        return $this->hasMany(\App\Domains\Finance\Models\PaymentVoucher::class, 'created_by');
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class, 'created_by');
    }

    public function receivableTransactions()
    {
        return $this->hasMany(\App\Domains\Finance\Models\ReceivableTransaction::class, 'created_by');
    }

    public function marketingCampaigns()
    {
        return $this->hasMany(\App\Domains\Sales\Models\MarketingCampaign::class, 'created_by');
    }

    public function reports()
    {
        return $this->hasMany(Report::class, 'created_by');
    }

    public function reportExecutions()
    {
        return $this->hasMany(ReportExecution::class, 'executed_by');
    }

    public function endOfDayReports()
    {
        return $this->hasMany(\App\Domains\Finance\Models\EndOfDayReport::class, 'created_by');
    }

    public function systemSettings()
    {
        return $this->hasMany(SystemSetting::class, 'updated_by');
    }

    public function cashSessions()
    {
        return $this->hasMany(\App\Domains\Finance\Models\CashSession::class, 'user_id');
    }

    public function cashMovements()
    {
        return $this->hasMany(\App\Domains\Finance\Models\CashMovement::class, 'created_by');
    }

    public function collectionRuns()
    {
        return $this->hasMany(\App\Domains\Finance\Models\CollectionRun::class, 'created_by');
    }

    public function approvedExpenses()
    {
        return $this->hasMany(Expense::class, 'approved_by');
    }

    public function approvedPaymentVouchers()
    {
        return $this->hasMany(\App\Domains\Finance\Models\PaymentVoucher::class, 'approved_by');
    }

    public function approvedInventoryAdjustments()
    {
        return $this->hasMany(\App\Domains\Inventory\Models\InventoryAdjustment::class, 'approved_by');
    }

    public function receivedStockTransfers()
    {
        return $this->hasMany(\App\Domains\Inventory\Models\StockTransfer::class, 'received_by');
    }

    public function adjustedStocktakeItems()
    {
        return $this->hasMany(\App\Domains\Inventory\Models\StocktakeItem::class, 'adjusted_by');
    }
}