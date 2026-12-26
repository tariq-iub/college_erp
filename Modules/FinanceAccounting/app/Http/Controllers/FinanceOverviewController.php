<?php

namespace Modules\FinanceAccounting\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Modules\FinanceAccounting\Services\FinanceFiguresService;

class FinanceOverviewController extends Controller
{
    public function __invoke(FinanceFiguresService $figures): View
    {
        return view('financeaccounting::overview', ['figures' => (object) $figures->overview()]);
    }
}
