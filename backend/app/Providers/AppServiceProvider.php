<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(\App\Services\InventoryService::class, function ($app) {
            return new \App\Services\InventoryService($app->make(\App\Services\PurchaseOrderService::class));
        });

        $this->app->singleton(\App\Services\PurchaseOrderService::class, function ($app) {
            return new \App\Services\PurchaseOrderService();
        });

        $this->app->singleton(\App\Services\PromotionsAndLoyaltyService::class, function ($app) {
            return new \App\Services\PromotionsAndLoyaltyService();
        });

        $this->app->singleton(\App\Services\JournalEntryService::class, function ($app) {
            return new \App\Services\JournalEntryService();
        });

        $this->app->singleton(\App\Services\SalesInvoiceService::class, function ($app) {
            return new \App\Services\SalesInvoiceService(
                $app->make(\App\Services\InventoryService::class),
                $app->make(\App\Services\PromotionsAndLoyaltyService::class),
                $app->make(\App\Services\JournalEntryService::class)
            );
        });

        $this->app->singleton(\App\Services\InventoryAdjustmentService::class, function ($app) {
            return new \App\Services\InventoryAdjustmentService($app->make(\App\Services\InventoryService::class));
        });

        $this->app->singleton(\App\Services\StockTransferService::class, function ($app) {
            return new \App\Services\StockTransferService($app->make(\App\Services\InventoryService::class));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // \App\Models\ChartOfAccount::observe(\App\Observers\ChartOfAccountObserver::class);
    }
}
