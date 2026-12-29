<?php

namespace Modules\Examinations\Providers;

use App\Contracts\StudentResults;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\Examinations\Contracts\ExamRecords;
use Modules\Examinations\Contracts\ResultFigures;
use Modules\Examinations\Services\ExamRecordsService;
use Modules\Examinations\Services\ResultFiguresService;
use Modules\Examinations\Services\StudentResultsPage;

class ExaminationsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ExamRecords::class, ExamRecordsService::class);
        $this->app->bind(ResultFigures::class, ResultFiguresService::class);
        $this->app->bind(StudentResults::class, StudentResultsPage::class);
    }

    public function boot(): void
    {
        $this->app->bind('dashboard.Examinations', \Modules\Examinations\Services\DashboardData::class);

        $this->loadViewsFrom(module_path('Examinations', 'resources/views'), 'examinations');
        $this->loadMigrationsFrom(module_path('Examinations', 'database/migrations'));
        Route::middleware('web')->group(module_path('Examinations', 'routes/web.php'));
    }
}
