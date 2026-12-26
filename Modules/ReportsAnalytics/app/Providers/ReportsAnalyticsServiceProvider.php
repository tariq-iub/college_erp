<?php

namespace Modules\ReportsAnalytics\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class ReportsAnalyticsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(module_path('ReportsAnalytics', 'resources/views'), 'reportsanalytics');
        $this->loadMigrationsFrom(module_path('ReportsAnalytics', 'database/migrations'));
        Route::middleware('web')->group(module_path('ReportsAnalytics', 'routes/web.php'));
    }
}
