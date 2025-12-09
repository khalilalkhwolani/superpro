<?php

namespace App\Providers\Domains\Accounting\Providers;

use Illuminate\Support\ServiceProvider;
use App\Domains\Accounting\Repositories\ChartOfAccountRepositoryInterface; // 1. استيراد الواجهة
use App\Domains\Accounting\Repositories\ChartOfAccountRepository;      // 2. استيراد التنفيذ

class AccountingServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // هذا هو السطر السحري الذي يحل المشكلة
        $this->app->bind(
            ChartOfAccountRepositoryInterface::class,
            ChartOfAccountRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
