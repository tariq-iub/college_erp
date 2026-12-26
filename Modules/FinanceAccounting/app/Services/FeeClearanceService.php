<?php

namespace Modules\FinanceAccounting\Services;

use Illuminate\Support\Facades\DB;
use Modules\FinanceAccounting\Contracts\FeeClearance;
use Modules\FinanceAccounting\Models\FeeChallan;
use Modules\FinanceAccounting\Models\FeeClearanceOverride;

class FeeClearanceService implements FeeClearance
{
    public const ACTIONS = ['warn' => 'Warn Only', 'block' => 'Block'];

    public function __construct(private StudentLedgerService $ledger) {}

    public function check(array $registrationIds): array
    {
        if ($registrationIds === []) return [];
        $balances = $this->ledger->balances($registrationIds);
        $notDue = FeeChallan::whereIn('program_enrollment_id', $registrationIds)->whereNotNull('ledger_amount')->where('status', 'unpaid')
            ->whereDate('due_date', '>=', today())->groupBy('program_enrollment_id')->selectRaw('program_enrollment_id, SUM(ledger_amount) AS amount')->pluck('amount', 'program_enrollment_id');
        $overridden = FeeClearanceOverride::valid()->whereIn('registration_id', $registrationIds)->pluck('registration_id')->flip();
        $blocks = $this->policy() === 'block';

        return collect($registrationIds)->mapWithKeys(function (int $id) use ($balances, $notDue, $overridden, $blocks) {
            $balance = $balances[$id] ?? 0;
            $arrears = max(0, $balance - (int) ($notDue[$id] ?? 0));

            return [$id => (object) ['balance' => $balance, 'arrears' => $arrears, 'overridden' => isset($overridden[$id]), 'blocked' => $blocks && $arrears > 0 && ! isset($overridden[$id])]];
        })->all();
    }

    public function policy(): string
    {
        return DB::table('fee_clearance_policies')->latest('id')->value('action') ?? 'warn';
    }
}
