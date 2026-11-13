<?php

namespace Modules\Students\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class StudentServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(module_path('Students', 'resources/views'), 'students');
        Route::middleware('web')->group(module_path('Students', 'routes/web.php'));
    }

    public function register(): void
    {
        //
    }
}
