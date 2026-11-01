<?php

namespace Modules\IdentityAccess\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class IdentityAccessServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Existing named routes and middleware are preserved for backward compatibility.
        Route::middleware('web')->group(module_path('IdentityAccess', 'routes/web.php'));
    }
}
