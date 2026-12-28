<?php

namespace Modules\Scholarships\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class ScholarshipsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(module_path('Scholarships', 'resources/views'), 'scholarships');
        $this->loadMigrationsFrom(module_path('Scholarships', 'database/migrations'));
        Route::middleware('web')->group(module_path('Scholarships', 'routes/web.php'));
    }
}
