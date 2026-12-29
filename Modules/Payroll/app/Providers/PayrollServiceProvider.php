<?php

namespace Modules\Payroll\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class PayrollServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->bind('dashboard.Payroll', \Modules\Payroll\Services\DashboardData::class);

        $this->loadViewsFrom(module_path('Payroll', 'resources/views'), 'payroll');
        $this->loadMigrationsFrom(module_path('Payroll', 'database/migrations'));
        Route::middleware('web')->group(module_path('Payroll', 'routes/web.php'));
    }
}
