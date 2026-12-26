<?php

namespace Modules\IdentityAccess\Providers;

use App\Contracts\HomePage;
use Illuminate\Support\ServiceProvider;
use Modules\IdentityAccess\Services\MenuService;
use Illuminate\Support\Facades\Route;

class IdentityAccessServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(HomePage::class, MenuService::class);
    }

    public function boot(): void
    {
        // Existing named routes and middleware are preserved for backward compatibility.
        Route::middleware('web')->group(module_path('IdentityAccess', 'routes/web.php'));
    }
}
