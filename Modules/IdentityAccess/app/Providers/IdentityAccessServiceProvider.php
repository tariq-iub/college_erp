<?php

namespace Modules\IdentityAccess\Providers;

use App\Contracts\HomePage;
use Illuminate\Support\ServiceProvider;
use Modules\IdentityAccess\Contracts\LoginAccounts;
use Modules\IdentityAccess\Services\LoginAccountService;
use Modules\IdentityAccess\Services\MenuService;
use Illuminate\Support\Facades\Route;

class IdentityAccessServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(HomePage::class, MenuService::class);
        $this->app->bind(LoginAccounts::class, LoginAccountService::class);
        $this->app->bind(\App\Contracts\DemoRoleAccess::class, \Modules\IdentityAccess\Services\DemoRoleService::class);
    }

    public function boot(): void
    {
        $this->app->bind('dashboard.IdentityAccess', \Modules\IdentityAccess\Services\DashboardData::class);

        // Existing named routes and middleware are preserved for backward compatibility.
        Route::middleware('web')->group(module_path('IdentityAccess', 'routes/web.php'));
    }
}
