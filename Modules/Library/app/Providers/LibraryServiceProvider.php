<?php

namespace Modules\Library\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\Library\Contracts\LibraryClearance;
use Modules\Library\Services\LibraryClearanceService;

class LibraryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(LibraryClearance::class, LibraryClearanceService::class);
    }

    public function boot(): void
    {
        $this->loadViewsFrom(module_path('Library', 'resources/views'), 'library');
        $this->loadMigrationsFrom(module_path('Library', 'database/migrations'));
        Route::middleware('web')->group(module_path('Library', 'routes/web.php'));
    }
}
