<?php

namespace Modules\FacultyHR\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Modules\FacultyHR\Models\Attendance;
use Modules\FacultyHR\Models\Employee;
use Modules\FacultyHR\Contracts\EmployeeDirectory;
use Modules\FacultyHR\Contracts\TeacherDirectory;
use Modules\FacultyHR\Services\EmployeeDirectoryService;
use Modules\FacultyHR\Services\TeacherDirectoryService;
use Modules\Settings\Contracts\AttendanceGeofence;

class FacultyHRServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(TeacherDirectory::class, TeacherDirectoryService::class);
        $this->app->bind(EmployeeDirectory::class, EmployeeDirectoryService::class);
        $this->app->bind(\App\Contracts\DemoEmployeeProfile::class, EmployeeDirectoryService::class);
    }

    public function boot(): void
    {
        $this->app->bind('dashboard.FacultyHR', \Modules\FacultyHR\Services\DashboardData::class);

        Route::middleware('web')
            ->group(__DIR__ . '/../../routes/web.php');
        $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'facultyhr');

        View::composer('components.page-header', function ($view) {
            $user = auth()->user();
            if (! $user || $user->hasRole('student') || ! Route::has('attendance.self')
                || ! Schema::hasColumn('employees', 'user_id')) {
                return;
            }

            $employeeId = Employee::where('user_id', $user->id)->where('status', 'active')->value('id');
            if ($employeeId) {
                $attendance = Attendance::where('employee_id', $employeeId)->whereDate('date', today())->first();
                $view->with('attendanceMenu', 'facultyhr::partials.attendance-menu')->with('attendance', $attendance)
                    ->with('geofenceEnabled', app(AttendanceGeofence::class)->isActive());
            }
        });
    }
}
