<?php

namespace App\Providers;

use App\Models\User;
use App\Observers\MenuObserver;
use App\Observers\RoleObserver;
use App\Observers\UserObserver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\IdentityAccess\Services\AuditService;
use Modules\IdentityAccess\Services\AuthorizationService;
use Modules\IdentityAccess\Services\MenuService;
use Modules\IdentityAccess\Services\RbacCacheService;
use Modules\IdentityAccess\Services\SuperAdminGuard;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(AuthorizationService::class);
        $this->app->singleton(MenuService::class);
        $this->app->singleton(RbacCacheService::class);
        $this->app->singleton(AuditService::class);
        $this->app->singleton(SuperAdminGuard::class);
        $this->app->scoped(\Modules\Settings\Services\SettingsService::class);
        $this->app->resolving('mail.manager', function () {
            if ($encryptedPassword = setting('mail_password')) {
                config(['mail.mailers.smtp.password' => \Illuminate\Support\Facades\Crypt::decryptString($encryptedPassword)]);
            }
        });
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        User::observe(UserObserver::class);
        Role::observe(RoleObserver::class);
        Menu::observe(MenuObserver::class);
    }
}
