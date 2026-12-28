<?php
namespace Modules\DataLibrary\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\DataLibrary\Contracts\EmployeeDocumentTypes;
use Modules\DataLibrary\Contracts\FeeCatalog;
use Modules\DataLibrary\Services\EmployeeDocumentTypeService;
use Modules\DataLibrary\Services\FeeCatalogService;

class DataLibraryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(FeeCatalog::class, FeeCatalogService::class);
        $this->app->bind(EmployeeDocumentTypes::class, EmployeeDocumentTypeService::class);
    }

    public function boot(): void
    {
        $this->app->bind('dashboard.DataLibrary', \Modules\DataLibrary\Services\DashboardData::class);

        $this->loadViewsFrom(module_path('DataLibrary', 'resources/views'), 'data-library');
        $this->loadMigrationsFrom(module_path('DataLibrary', 'database/migrations'));
        Route::middleware('web')->group(module_path('DataLibrary', 'routes/web.php'));
    }
}
