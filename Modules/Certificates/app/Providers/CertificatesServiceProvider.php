<?php

namespace Modules\Certificates\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class CertificatesServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(module_path('Certificates', 'resources/views'), 'certificates');
        $this->loadMigrationsFrom(module_path('Certificates', 'database/migrations'));
        Route::middleware('web')->group(module_path('Certificates', 'routes/web.php'));
    }
}
