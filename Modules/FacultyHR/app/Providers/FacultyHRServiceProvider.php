<?php

namespace Modules\FacultyHR\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\FacultyHR\Contracts\EmployeeDirectory;
use Modules\FacultyHR\Contracts\TeacherDirectory;
use Modules\FacultyHR\Services\EmployeeDirectoryService;
use Modules\FacultyHR\Services\TeacherDirectoryService;

class FacultyHRServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(TeacherDirectory::class, TeacherDirectoryService::class);
        $this->app->bind(EmployeeDirectory::class, EmployeeDirectoryService::class);
    }

    public function boot(): void
    {
        Route::middleware('web')
            ->group(__DIR__ . '/../../routes/web.php');
        $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'facultyhr');
    }
}