<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\FinanceAccounting\Models\Vendor;

class DemoVendorsSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'DEMO-VND-001' => [
                'name' => 'Demo Campus IT & Computer Supplies',
                'phone' => '+92 000 000 0201',
                'email' => 'orders@campus-it.example.test',
                'address' => 'Suite 4, 16 Demo Technology Park, Johar Town, Lahore 54782, Pakistan',
                'ntn_cnic' => 'DEMO-NTN-0201',
                'is_active' => true,
            ],
            'DEMO-VND-002' => [
                'name' => 'Demo Campus Stationery & Books',
                'phone' => '+92 000 000 0202',
                'email' => 'sales@campus-books.example.test',
                'address' => 'Shop 5, 28 Demo Booksellers Lane, Commercial Market, Rawalpindi 46300, Pakistan',
                'ntn_cnic' => 'DEMO-NTN-0202',
                'is_active' => true,
            ],
            'DEMO-VND-003' => [
                'name' => 'Demo Campus Furniture & Maintenance',
                'phone' => '+92 000 000 0203',
                'email' => 'service@campus-facilities.example.test',
                'address' => 'Unit 7, 31 Demo Workshop Avenue, Multan Industrial Estate, Multan 60000, Pakistan',
                'ntn_cnic' => 'DEMO-NTN-0203',
                'is_active' => false,
            ],
        ] as $code => $vendor) {
            Vendor::withTrashed()->firstOrCreate(['code' => $code], $vendor);
        }
    }
}
