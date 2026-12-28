<?php

namespace Modules\FinanceAccounting\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\FinanceAccounting\Contracts\BankTransactions;
use Modules\FinanceAccounting\Contracts\FeeClearance;
use Modules\FinanceAccounting\Contracts\FinanceFigures;
use Modules\FinanceAccounting\Contracts\PayrollLedger;
use Modules\FinanceAccounting\Contracts\ProvisionalRegistrations;
use Modules\FinanceAccounting\Contracts\RegistrationFinance;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;
use Modules\FinanceAccounting\Contracts\StudentCharges;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Observers\StudentLedgerObserver;
use Modules\FinanceAccounting\Services\FeeClearanceService;
use Modules\FinanceAccounting\Services\FinanceFiguresService;
use Modules\FinanceAccounting\Services\LedgerPostingService;
use Modules\FinanceAccounting\Services\ProvisionalRegistrationService;
use Modules\FinanceAccounting\Services\RegistrationFinanceService;
use Modules\FinanceAccounting\Services\RegistrationRosterService;
use Modules\FinanceAccounting\Services\StudentChargesService;

class FinanceAccountingServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->bind('dashboard.FinanceAccounting', \Modules\FinanceAccounting\Services\DashboardData::class);

        $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'financeaccounting');
        ProgramEnrollment::observe(StudentLedgerObserver::class);

        Route::middleware('web')
            ->group(__DIR__ . '/../../routes/web.php');
    }

    public function register(): void
    {
        $this->app->bind(RegistrationFinance::class, RegistrationFinanceService::class);
        $this->app->bind(ProvisionalRegistrations::class, ProvisionalRegistrationService::class);
        $this->app->bind(FeeClearance::class, FeeClearanceService::class);
        $this->app->bind(RegistrationRoster::class, RegistrationRosterService::class);
        $this->app->bind(PayrollLedger::class, LedgerPostingService::class);
        $this->app->bind(BankTransactions::class, LedgerPostingService::class);
        $this->app->bind(FinanceFigures::class, FinanceFiguresService::class);
        $this->app->bind(StudentCharges::class, StudentChargesService::class);
    }
}
