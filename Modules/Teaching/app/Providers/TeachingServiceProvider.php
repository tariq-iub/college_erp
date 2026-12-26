<?php

namespace Modules\Teaching\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\Teaching\Contracts\TeachingRecords;
use Modules\Teaching\Services\TeachingRecordsService;

class TeachingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(TeachingRecords::class, TeachingRecordsService::class);
    }

    public function boot(): void
    {
        $this->loadViewsFrom(module_path('Teaching', 'resources/views'), 'teaching');
        $this->loadMigrationsFrom(module_path('Teaching', 'database/migrations'));
        Route::middleware('web')->group(module_path('Teaching', 'routes/web.php'));
    }
}
