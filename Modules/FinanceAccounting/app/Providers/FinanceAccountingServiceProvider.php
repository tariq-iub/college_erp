<?php

namespace Modules\FinanceAccounting\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class FinanceAccountingServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'financeaccounting');

        Route::middleware('web')
            ->group(__DIR__ . '/../../routes/web.php');
    }

    public function register(): void
    {
        //
    }
}