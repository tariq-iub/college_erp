<?php
namespace Modules\Settings\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class SettingsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(\Modules\Settings\Contracts\AttendanceGeofence::class, \Modules\Settings\Services\AttendanceGeofenceService::class);
    }

    public function boot(): void
    {
        $this->app->bind('dashboard.Settings', \Modules\Settings\Services\DashboardData::class);

        $this->loadViewsFrom(module_path('Settings', 'resources/views'), 'settings');
        Route::middleware('web')->group(module_path('Settings', 'routes/web.php'));
    }
}
