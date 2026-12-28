<?php
namespace Modules\Academics\Providers;
use App\Contracts\CurrentSemesters;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\Academics\Contracts\CourseRoster;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Academics\Contracts\StudentProgress;
use Modules\Academics\Services\CourseRosterService;
use Modules\Academics\Services\ProgramCatalogService;
use Modules\Academics\Services\StudentProgressService;
class AcademicsServiceProvider extends ServiceProvider {
 public function register(): void { $this->app->bind(ProgramCatalog::class, ProgramCatalogService::class); $this->app->bind(CourseRoster::class, CourseRosterService::class); $this->app->bind(StudentProgress::class, StudentProgressService::class); $this->app->bind(CurrentSemesters::class, StudentProgressService::class); }
 public function boot(): void {
        $this->app->bind('dashboard.Academics', \Modules\Academics\Services\DashboardData::class);
 $this->loadViewsFrom(module_path('Academics','resources/views'),'academics'); $this->loadMigrationsFrom(module_path('Academics','database/migrations')); Route::middleware('web')->group(module_path('Academics','routes/web.php')); }
}
