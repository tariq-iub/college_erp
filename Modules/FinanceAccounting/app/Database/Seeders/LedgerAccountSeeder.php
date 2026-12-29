<?php

namespace Modules\FinanceAccounting\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\FinanceAccounting\Models\LedgerAccount;

class LedgerAccountSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['FEE-REVENUE', 'Fee Revenue', 'income'],
            ['FEE-DISCOUNT', 'Fee Discount / Concession', 'expense'],
            ['BANK-CASH', 'Bank / Cash Collection', 'asset'],
        ] as [$code, $name, $type]) {
            LedgerAccount::firstOrCreate(['code' => $code], ['name' => $name, 'type' => $type, 'is_system' => true, 'is_active' => true]);
        }
    }
}
