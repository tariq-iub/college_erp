<?php
namespace Modules\Settings\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class SettingsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->bind('dashboard.Settings', \Modules\Settings\Services\DashboardData::class);

        $this->loadViewsFrom(module_path('Settings', 'resources/views'), 'settings');
        Route::middleware('web')->group(module_path('Settings', 'routes/web.php'));
    }
}
