<?php

namespace Modules\Admissions\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class StudentServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(module_path('Admissions', 'resources/views'), 'admissions');
        $this->loadMigrationsFrom(module_path('Admissions', 'database/migrations'));
        Route::middleware('web')->group(module_path('Admissions', 'routes/web.php'));
    }

    public function register(): void
    {
        //
    }
}
