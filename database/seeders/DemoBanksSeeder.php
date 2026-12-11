<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\FinanceAccounting\Models\Bank;

class DemoBanksSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'DEMO-BANK-HBL-001' => [
                'bank_name' => 'Bank Alfalah',
                'branch_code' => '0441',
                'address' => 'Mehran Institute of Health Sciences Near IUB Baghdad Campus Bahawalpur ',
                'account_title' => 'Mehran Institute of Health Sciences ',
                'is_collection_account' => false,
                'is_active' => true,
            ],
            'DEMO-BANK-MEEZAN-001' => [
                'bank_name' => 'Meezan Bank',
                'branch_code' => '0237',
                'address' => '44 Demo Market Avenue, Satellite Town, Rawalpindi 46300, Pakistan',
                'account_title' => 'Demo College Campus Services Account',
                'is_collection_account' => false,
                'is_active' => true,
            ],
            'DEMO-BANK-ABL-001' => [
                'bank_name' => 'Allied Bank',
                'branch_code' => '0351',
                'address' => '8 Demo College Road, Gulgasht Colony, Multan 60000, Pakistan',
                'account_title' => 'Demo College Facilities Account',
                'is_collection_account' => false,
                'is_active' => false,
            ],
        ] as $accountNumber => $bank) {
            Bank::withTrashed()->firstOrCreate(['account_number' => $accountNumber], $bank);
        }
    }
}
