<?php

namespace Modules\Alerts\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AlertsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(module_path('Alerts', 'resources/views'), 'alerts');
        $this->loadMigrationsFrom(module_path('Alerts', 'database/migrations'));
        Route::middleware('web')->group(module_path('Alerts', 'routes/web.php'));
    }
}
