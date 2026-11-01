<?php

namespace App\Providers;

use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use App\Models\User;
use App\Observers\MenuObserver;
use App\Observers\RoleObserver;
use App\Observers\UserObserver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Failed;
use App\Listeners\LogSuccessfulLogin;
use App\Listeners\LogLogout;
use App\Listeners\LogFailedLogin;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(\Modules\IdentityAccess\Services\AuthorizationService::class);
        $this->app->singleton(\Modules\IdentityAccess\Services\MenuService::class);
        $this->app->singleton(\Modules\IdentityAccess\Services\RbacCacheService::class);
        $this->app->singleton(\Modules\IdentityAccess\Services\AuditService::class);
        $this->app->singleton(\Modules\IdentityAccess\Services\SuperAdminGuard::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Event::listen(Login::class, LogSuccessfulLogin::class);
        Event::listen(Logout::class, LogLogout::class);
        Event::listen(Failed::class, LogFailedLogin::class);

        User::observe(UserObserver::class);
        Role::observe(RoleObserver::class);
        Menu::observe(MenuObserver::class);
    }
}
