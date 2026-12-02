<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProgramLevelSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            ['Certificate', 'badge bg-secondary'],
            ['Diploma', 'badge bg-info'],
            ['Associate Degree (ADP)', 'badge bg-primary'],
            ["Undergraduate / Bachelor's", 'badge bg-success'],
            ['Postgraduate Diploma', 'badge bg-warning text-dark'],
            ["Master's", 'badge bg-danger'],
            ['MPhil / MS', 'badge bg-dark'],
            ['PhD', 'badge bg-purple'],
            ['Postdoctoral', 'badge bg-light text-dark'],
        ];

        foreach ($levels as [$name, $class]) {
            DB::table('program_levels')->upsert([[
                'name' => $name,
                'bootstrap_class' => $class,
                'created_at' => now(),
                'updated_at' => now(),
            ]], ['name'], ['bootstrap_class', 'updated_at']);
        }
    }
}
