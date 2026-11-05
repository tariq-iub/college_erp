<?php
namespace Modules\AffiliationPrograms\Providers;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
class AffiliationProgramsServiceProvider extends ServiceProvider {
 public function boot(): void { $this->loadViewsFrom(module_path('AffiliationPrograms','resources/views'),'affiliation-programs'); Route::middleware('web')->group(module_path('AffiliationPrograms','routes/web.php')); }
}
