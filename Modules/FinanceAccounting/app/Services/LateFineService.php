<?php

namespace Modules\FinanceAccounting\Services;

use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Modules\FinanceAccounting\Models\FeeChallan;
use Modules\FinanceAccounting\Models\LateFineRule;

class LateFineService
{
    /** @return Collection<int, LateFineRule> */
    public function rules(): Collection
    {
        return LateFineRule::orderBy('days_late')->get();
    }

    public function fine(FeeChallan $challan, CarbonInterface $depositedOn): int
    {
        $days = (int) $challan->due_date->startOfDay()->diffInDays($depositedOn->copy()->startOfDay(), false);

        return (int) LateFineRule::where('days_late', '<=', $days)->orderByDesc('days_late')->value('amount');
    }
}
