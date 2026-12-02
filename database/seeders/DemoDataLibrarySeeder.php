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
            foreach ([
                ['DEMO-CITY', 'City College of Science', 'Lahore'],
                ['DEMO-TECH', 'College of Technology', 'Islamabad'],
                ['DEMO-COMM', 'College of Commerce', 'Karachi'],
            ] as [$code, $name, $city]) {
                if (Institution::withTrashed()->where('code', $code)->exists()) continue;
                if (Institution::withTrashed()->count() >= max(1, (int) config('institution.max_count', 1))) break;
                Institution::create(['code' => $code, 'name' => $name, 'address' => $city, 'is_active' => true]);
            }
        });

        foreach ([
            ['DEMO-PU', 'University of the Punjab', 'Lahore', 'https://pu.edu.pk'],
            ['DEMO-IUB', 'The Islamia University of Bahawalpur', 'Bahawalpur', 'https://iub.edu.pk'],
            ['DEMO-KU', 'University of Karachi', 'Karachi', 'https://uok.edu.pk'],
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
            ['Demo Computing Fee Template', '45000.00'],
            ['Demo Business Fee Template', '40000.00'],
            ['Demo Science Fee Template', '42000.00'],
        ] as [$title, $tuition]) {
            $template = FeeTemplate::withTrashed()->firstOrCreate(['title' => $title], ['is_active' => true, 'remarks' => 'Illustrative demo amounts.']);
            foreach (['Admission Fee' => '5000.00', 'Tuition Fee' => $tuition, 'Examination Fee' => '2000.00'] as $name => $amount) {
                $template->heads()->firstOrCreate(['fee_head_id' => $heads[$name]->id], [
                    'amount' => $amount, 'sort_order' => array_search($name, array_keys($heads), true),
                    'is_refundable' => false, 'is_optional' => false,
                ]);
            }
        }
    }
}
