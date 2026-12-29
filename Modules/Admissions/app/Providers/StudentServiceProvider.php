<?php

namespace Modules\Admissions\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\Admissions\Services\StudentDirectoryService;

class StudentServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->bind('dashboard.Admissions', \Modules\Admissions\Services\DashboardData::class);

        $this->loadViewsFrom(module_path('Admissions', 'resources/views'), 'admissions');
        $this->loadMigrationsFrom(module_path('Admissions', 'database/migrations'));
        Route::middleware('web')->group(module_path('Admissions', 'routes/web.php'));
    }

    public function register(): void
    {
        $this->app->bind(StudentDirectory::class, StudentDirectoryService::class);
    }
}
