<?php

namespace App\Providers;

use Modules\IdentityAccess\Services\AuthorizationService;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::before(function ($user) {
            return app(AuthorizationService::class)->isSuperAdmin($user) ? true : null;
        });

        Blade::if('role', fn (string $slug) => auth()->check()
            && app(AuthorizationService::class)->hasRole(auth()->user(), $slug));

        Blade::if('menuAccess', fn (string $slug) => auth()->check()
            && app(AuthorizationService::class)->canAccessMenu(auth()->user(), $slug));
    }
}
