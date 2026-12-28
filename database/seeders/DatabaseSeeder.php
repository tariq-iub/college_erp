<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
 public function run():void{$this->call(
    [
        RoleSeeder::class,
        MenuSeeder::class,
        SettingSeeder::class,
        StudentPortalSeeder::class,
        RoleMenuSeeder::class,
        ProgramLevelSeeder::class,
        MisCitiesSeeder::class,
        AdminUserSeeder::class,
        DemoRolesSeeder::class,
        ReligionSeeder::class,
        \Modules\FinanceAccounting\Database\Seeders\LedgerAccountSeeder::class,
        ExpenseHeadSeeder::class,
    ]);
}
}
