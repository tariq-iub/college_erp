<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->call([
                ProgramLevelSeeder::class,
                ExampleFeeTemplateSeeder::class,
                DemoDataLibrarySeeder::class,
                DemoAcademicsSeeder::class,
                DemoCourseSeeder::class,
                DemoStudentsSeeder::class,
                DemoRolesSeeder::class,
                DemoEmployeesSeeder::class,
                DemoBanksSeeder::class,
                DemoVendorsSeeder::class,
            ]);
        });
    }
}
