<?php

namespace Modules\FinanceAccounting\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HistoricalPaymentGuard
{
    public function exists(string $column, int $id): bool
    {
        if (! in_array($column, ['fee_challan_id', 'program_enrollment_id'], true)) throw new \InvalidArgumentException('Invalid history lookup.');
        return Schema::hasTable('fee_payments') && DB::table('fee_payments')->where($column, $id)->whereNull('deleted_at')->exists();
    }
}
