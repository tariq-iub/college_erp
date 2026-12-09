<?php

namespace Modules\FinanceAccounting\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ChallanNumberService
{
    /** Call within the transaction that creates the challan. */
    public function next(): string
    {
        $year = now()->format('Y');
        // A dedicated row serializes issuance even when the year has no challans yet.
        $period = 'C'.$year;
        DB::table('ledger_sequences')->insertOrIgnore(['period' => $period, 'next_number' => 1]);
        $next = (int) DB::table('ledger_sequences')->where('period', $period)->lockForUpdate()->value('next_number');
        $existing = DB::table('fee_challans')->whereBetween('challan_no', [$year.'0000', $year.'9999'])
            ->whereRaw('LENGTH(challan_no) = 8')->orderByDesc('challan_no')->lockForUpdate()->pluck('challan_no');
        foreach ($existing as $number) {
            if (ctype_digit($number)) {
                $next = max($next, (int) substr($number, 4) + 1);
                break;
            }
        }
        if ($next > 9999) {
            throw ValidationException::withMessages(['challan' => 'The yearly challan number limit has been reached.']);
        }
        DB::table('ledger_sequences')->where('period', $period)->update(['next_number' => $next + 1]);

        return $year.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
