<?php

namespace Modules\BankReconciliation\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\BankReconciliation\Contracts\ReconciledTransactions;
use Modules\BankReconciliation\Services\ReconciledTransactionsService;

class BankReconciliationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ReconciledTransactions::class, ReconciledTransactionsService::class);
    }

    public function boot(): void
    {
        $this->loadViewsFrom(module_path('BankReconciliation', 'resources/views'), 'bankreconciliation');
        $this->loadMigrationsFrom(module_path('BankReconciliation', 'database/migrations'));
        Route::middleware('web')->group(module_path('BankReconciliation', 'routes/web.php'));
    }
}
