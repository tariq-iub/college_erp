<?php
namespace Modules\AcademicStructure\Providers;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
class AcademicStructureServiceProvider extends ServiceProvider {
 public function boot(): void { $this->loadViewsFrom(module_path('AcademicStructure','resources/views'),'academic-structure'); Route::middleware('web')->group(module_path('AcademicStructure','routes/web.php')); }
}
