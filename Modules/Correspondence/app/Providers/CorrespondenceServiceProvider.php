<?php
namespace Modules\Correspondence\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class CorrespondenceServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->bind('dashboard.Correspondence', \Modules\Correspondence\Services\DashboardData::class);

        $this->loadViewsFrom(module_path('Correspondence', 'resources/views'), 'correspondence');
        Route::middleware('web')->group(module_path('Correspondence', 'routes/web.php'));
    }
}
