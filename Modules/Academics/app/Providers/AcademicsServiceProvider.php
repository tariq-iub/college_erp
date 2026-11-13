<?php
namespace Modules\Academics\Providers;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
class AcademicsServiceProvider extends ServiceProvider {
 public function boot(): void { $this->loadViewsFrom(module_path('Academics','resources/views'),'academics'); Route::middleware('web')->group(module_path('Academics','routes/web.php')); }
}
