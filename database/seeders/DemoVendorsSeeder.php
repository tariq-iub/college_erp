<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\FinanceAccounting\Models\Vendor;

class DemoVendorsSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'VND-001' => [
                'name' => 'Al-Noor IT & Computer Supplies',
                'phone' => '+92 42 35781201',
                'email' => 'orders@alnooritsupplies.com.pk',
                'address' => 'Suite 4, 16 Technology Park, Johar Town, Lahore 54782, Pakistan',
                'ntn_cnic' => '9471023-6',
                'is_active' => true,
            ],
            'VND-002' => [
                'name' => 'National Stationery & Books',
                'phone' => '+92 51 5120202',
                'email' => 'sales@nationalstationery.com.pk',
                'address' => 'Shop 5, 28 Booksellers Lane, Commercial Market, Rawalpindi 46300, Pakistan',
                'ntn_cnic' => '3820491-2',
                'is_active' => true,
            ],
            'VND-003' => [
                'name' => 'Pak Furniture & Maintenance Services',
                'phone' => '+92 61 6543203',
                'email' => 'service@pakfurniture.com.pk',
                'address' => 'Unit 7, 31 Workshop Avenue, Multan Industrial Estate, Multan 60000, Pakistan',
                'ntn_cnic' => '6140587-5',
                'is_active' => false,
            ],
        ] as $code => $vendor) {
            Vendor::withTrashed()->firstOrCreate(['code' => $code], $vendor);
        }
    }
}
