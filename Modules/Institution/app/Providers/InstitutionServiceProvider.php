<?php
namespace Modules\Institution\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class InstitutionServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(module_path('Institution', 'resources/views'), 'institution');
        Route::middleware('web')->group(module_path('Institution', 'routes/web.php'));
    }
}
