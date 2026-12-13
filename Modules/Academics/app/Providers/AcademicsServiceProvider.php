<?php
namespace Modules\Academics\Providers;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
class AcademicsServiceProvider extends ServiceProvider {
 public function boot(): void { $this->loadViewsFrom(module_path('Academics','resources/views'),'academics'); $this->loadMigrationsFrom(module_path('Academics','database/migrations')); Route::middleware('web')->group(module_path('Academics','routes/web.php')); }
}
