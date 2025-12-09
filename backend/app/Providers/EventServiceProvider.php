<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        // Sales Events
        \App\Domains\Sales\Events\SalesInvoiceCreated::class => [
            \App\Domains\Sales\Listeners\UpdateInventoryOnSalesInvoiceCreation::class,
            \App\Domains\Sales\Listeners\CreateJournalEntryOnSalesInvoiceCreation::class,
            \App\Domains\Inventory\Listeners\UpdateStockOnSalesInvoiceCreation::class,
            \App\Domains\Accounting\Listeners\CreateJournalEntryOnSalesInvoiceCreation::class,
        ],

        // Purchasing Events
        \App\Domains\Purchasing\Events\PurchaseInvoiceCreated::class => [
            \App\Domains\Accounting\Listeners\CreateJournalEntryOnPurchaseInvoiceCreation::class,
        ],

        \App\Domains\Purchasing\Events\GoodsReceiptCreated::class => [
            \App\Domains\Purchasing\Listeners\GoodsReceiptCreatedListener::class,
        ],

        // Inventory Events
        \App\Domains\Inventory\Events\StockAdjusted::class => [
            \App\Domains\Accounting\Listeners\CreateJournalEntryOnStockAdjustment::class,
        ],

        \App\Domains\Inventory\Events\ProductAdded::class => [
            \App\Domains\Inventory\Listeners\LogProductCreation::class,
        ],

        // Human Resources Events
        \App\Domains\HumanResources\Events\UserCreated::class => [
            \App\Domains\HumanResources\Listeners\SendWelcomeEmail::class,
        ],

        \App\Domains\HumanResources\Events\RoleAssigned::class => [
            \App\Domains\HumanResources\Listeners\LogRoleAssignment::class,
        ],

        \App\Domains\HumanResources\Events\PermissionGranted::class => [
            \App\Domains\HumanResources\Listeners\LogPermissionGrant::class,
        ],
    ];

    /**
     * The subscriber classes to register.
     *
     * @var array
     */
    protected $subscribe = [
        \App\Domains\Purchasing\Listeners\CreateAccountingEntriesForPurchasing::class,
        \App\Domains\Purchasing\Listeners\UpdateInventoryOnGoodsReceipt::class,
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();
    }
}