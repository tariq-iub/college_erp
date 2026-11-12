<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(
            [
                RoleSeeder::class,
                MenuSeeder::class,
                RoleMenuSeeder::class,
                InstitutionMenuSeeder::class,
                AffiliationProgramsMenuSeeder::class,
                AcademicStructureMenuSeeder::class,
                AcademicsMenuSeeder::class,
                ProgramLevelSeeder::class,
                AdminUserSeeder::class
            ]);
    }
}