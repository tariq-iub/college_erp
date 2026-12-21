<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\DataLibrary\Models\Faculty;
use Modules\DataLibrary\Models\FeeHead;
use Modules\DataLibrary\Models\FeeTemplate;
use Modules\DataLibrary\Models\Institution;
use Modules\DataLibrary\Models\University;

class DemoDataLibrarySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            DB::table('institution_creation_lock')->where('id', 1)->lockForUpdate()->first();
            if (! Institution::withTrashed()->exists()) Institution::create(['code' => 'CCS-LHR', 'name' => 'City College of Science', 'address' => 'Lahore', 'is_active' => true]);
        });

        foreach ([
            ['PU', 'University of the Punjab', 'Lahore', 'https://pu.edu.pk'],
            ['IUB', 'The Islamia University of Bahawalpur', 'Bahawalpur', 'https://iub.edu.pk'],
            ['KU', 'University of Karachi', 'Karachi', 'https://uok.edu.pk'],
        ] as [$code, $name, $city, $website]) {
            University::withTrashed()->firstOrCreate(['name' => $name], [
                'code' => $code, 'city' => $city, 'country' => 'Pakistan',
                'website' => $website, 'is_active' => true,
            ]);
        }

        foreach (['Computing', 'Business Administration', 'Natural Sciences'] as $name) {
            Faculty::withTrashed()->firstOrCreate(['name' => $name]);
        }

        $heads = [];
        foreach (['Admission Fee', 'Tuition Fee', 'Examination Fee'] as $title) {
            $heads[$title] = FeeHead::withTrashed()->firstOrCreate(['title' => $title], ['is_active' => true]);
        }

        foreach ([
            ['Computing Fee Template', '45000.00'],
            ['Business Administration Fee Template', '40000.00'],
            ['Natural Sciences Fee Template', '42000.00'],
        ] as [$title, $tuition]) {
            $template = FeeTemplate::withTrashed()->firstOrCreate(['title' => $title], [
                'is_active' => true,
                'remarks' => 'Undergraduate program fee structure for the 2026 intake.',
            ]);
            foreach (['Admission Fee' => '5000.00', 'Tuition Fee' => $tuition, 'Examination Fee' => '2000.00'] as $name => $amount) {
                $template->heads()->firstOrCreate(['fee_head_id' => $heads[$name]->id], [
                    'amount' => $amount, 'sort_order' => array_search($name, array_keys($heads), true),
                    'is_refundable' => false, 'is_optional' => false,
                ]);
            }
        }
    }
}
