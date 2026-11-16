<?php
namespace Modules\DataLibrary\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class DataLibraryServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(module_path('DataLibrary', 'resources/views'), 'data-library');
        Route::middleware('web')->group(module_path('DataLibrary', 'routes/web.php'));
    }
}
