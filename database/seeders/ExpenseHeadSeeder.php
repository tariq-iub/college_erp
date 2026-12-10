<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\DataLibrary\Models\ExpenseHead;

class ExpenseHeadSeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            'HR & Payroll' => ['Faculty Salaries & Allowances', 'Administrative Staff Salaries', 'Visiting Faculty Honorarium', 'Exam Invigilation & Paper Checking Remuneration', 'Staff Welfare & Overtime'],
            'Utilities & Communications' => ['Electricity Bills', 'Natural Gas Bills', 'Water & Sanitation Bills', 'Internet & Telephone Charges', 'Generator Fuel & Backup Power'],
            'Infrastructure & Maintenance' => ['Campus / Building Rent', 'Building Repair & Maintenance', 'Electrical & Plumbing Maintenance', 'Furniture & Fixtures Maintenance', 'Security Services', 'Janitorial & Cleaning Supplies'],
            'Academic & Examination' => ['Laboratory Equipment & Chemicals', 'Computer Lab & IT Maintenance', 'Library Books & Journals', 'University Affiliation & Inspection Fees', 'Examination Stationery & Printing', 'Student ID Cards & Certificates'],
            'Administrative & Office' => ['Office Stationery & Consumables', 'Photocopy & Printing Charges', 'Software Licenses & Cloud Hosting', 'Postage & Courier Charges', 'Legal, Audit & Consultancy Fees', 'Bank Charges'],
            'Transport & Outreach' => ['College Bus / Transport Fuel', 'Vehicle Repair & Maintenance', 'Admissions Marketing & Advertising', 'Seminars, Sports & Co-Curricular Events', 'Hospitality & Refreshments', 'Miscellaneous / Petty Cash'],
        ];
        DB::transaction(function () use ($groups) {
            $number = 0;
            foreach ($groups as $category => $names) {
                foreach ($names as $name) {
                    $code = 'EXP-'.str_pad((string) ++$number, 3, '0', STR_PAD_LEFT);
                    $existing = ExpenseHead::withTrashed()->where('code', $code)->first();
                    if ($existing?->trashed()) continue;
                    ExpenseHead::updateOrCreate(['code' => $code], ['name' => $name, 'category' => $category, 'is_active' => true]);
                }
            }
        });
    }
}
