<?php

namespace Modules\Teaching\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\Teaching\Contracts\AttendanceFigures;
use Modules\Teaching\Contracts\CourseworkMarks;
use Modules\Teaching\Contracts\TeachingRecords;
use Modules\Teaching\Services\AttendanceFiguresService;
use Modules\Teaching\Services\CourseworkMarksService;
use Modules\Teaching\Services\TeachingRecordsService;

class TeachingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(TeachingRecords::class, TeachingRecordsService::class);
        $this->app->bind(CourseworkMarks::class, CourseworkMarksService::class);
        $this->app->bind(AttendanceFigures::class, AttendanceFiguresService::class);
    }

    public function boot(): void
    {
        $this->app->bind('dashboard.Teaching', \Modules\Teaching\Services\DashboardData::class);

        $this->loadViewsFrom(module_path('Teaching', 'resources/views'), 'teaching');
        $this->loadMigrationsFrom(module_path('Teaching', 'database/migrations'));
        Route::middleware('web')->group(module_path('Teaching', 'routes/web.php'));
    }
}
