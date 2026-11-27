<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
 public function run():void{$this->call(
    [
        RoleSeeder::class,
        MenuSeeder::class,
        InstitutionMenuSeeder::class,
        AcademicsMenuSeeder::class,
        DataLibraryMenuSeeder::class,
        StudentSeeder::class,
        RoleMenuSeeder::class,
        ProgramLevelSeeder::class,
        MisCitiesSeeder::class,
        AdminUserSeeder::class,
        ReligionSeeder::class,
    ]);
}
}